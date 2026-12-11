<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\StoreAssessmentAttemptRequest;
use App\Models\AssessmentAttempt;
use App\Models\Certification;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\Workshop;
use App\Models\WorkshopTeacher;
use App\Services\AssessmentEvaluationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function __construct(
        protected AssessmentEvaluationService $evaluationService
    ) {}

    public function submitCheckpoint(StoreAssessmentAttemptRequest $request, Workshop $workshop, Module $module): RedirectResponse
    {
        abort_unless($workshop->isSelfPaced(), 404);
        Gate::authorize('view', [$module, $workshop]);
        $assessment = $module->quiz()->with('questions.choices')->firstOrFail();
        Gate::authorize('attempt', [$assessment, $workshop]);
        $questions = $assessment->checkpointQuestions();
        abort_if($questions->isEmpty(), 404);

        $progress = $this->moduleProgress($workshop, $module, $request->user()->id);
        $video = $module->checkpointVideo($assessment);
        if ($video && $progress->video_checkpoint_material_id !== $video->id) {
            throw ValidationException::withMessages(['answers' => 'Play the video to its halfway point before taking this quiz.']);
        }
        if (! $video && ! $progress->hasReviewed($module->checkpointMaterials())) {
            throw ValidationException::withMessages(['answers' => 'Review the materials above the checkpoint first.']);
        }

        $answers = array_intersect_key($request->validated('answers'), array_fill_keys($questions->pluck('id')->all(), true));
        if (count($answers) !== $questions->count()) {
            throw ValidationException::withMessages(['answers' => 'Answer every checkpoint question before submitting.']);
        }
        $progress->checkpoint_answers = $answers;
        $progress->progress = max(50, (int) $progress->progress);
        $progress->status = 'in_progress';
        $progress->save();

        return redirect()->route('teacher.learning.module', [$workshop, $module])->withFragment('module-checkpoint');
    }

    public function submitModule(
        StoreAssessmentAttemptRequest $request,
        Workshop $workshop,
        Module $module
    ): RedirectResponse {
        $teacher = $request->user();
        Gate::authorize('view', [$module, $workshop]);

        $assessment = $module->quiz
            ?? $workshop->assessments()
                ->where('module_id', $module->id)
                ->first();
        if (! $assessment) {
            abort(404, 'No quiz is assigned to this module.');
        }

        Gate::authorize('attempt', [$assessment, $workshop]);
        $assessment->load('questions.choices');
        $answers = $request->validated('answers');
        $progress = $this->moduleProgress($workshop, $module, $teacher->id);
        $selfPaced = $workshop->isSelfPaced();
        if ($selfPaced) {
            $checkpoint = $assessment->checkpointQuestions();
            $video = $module->checkpointVideo($assessment);
            $requiredMaterials = $video ? collect([$video]) : $module->materials;
            if (! $progress->hasCheckpoint($checkpoint) || ! $progress->hasReviewed($requiredMaterials)) {
                throw ValidationException::withMessages(['answers' => $video
                    ? 'Complete the checkpoint and finish the video before submitting the end quiz.'
                    : 'Complete the checkpoint and review all materials before submitting the end quiz.']);
            }
            $answers = array_intersect_key($progress->checkpoint_answers ?? [], array_fill_keys($checkpoint->pluck('id')->all(), true)) + $answers;
            if ($assessment->questions->isEmpty() || $assessment->questions->pluck('id')->diff(array_keys($answers))->isNotEmpty()) {
                throw ValidationException::withMessages(['answers' => 'Answer every question before submitting.']);
            }
        }

        $result = DB::transaction(function () use ($teacher, $assessment, $answers, $workshop, $progress, $selfPaced) {
            $result = $this->evaluationService->evaluateAttempt($teacher, $assessment, $answers, $workshop);
            $passed = $result['passed'];
            $progress->progress = $passed ? 100 : max(75, (int) $progress->progress);
            $progress->status = $passed ? 'completed' : 'in_progress';
            $progress->completed_at = $passed ? now() : null;
            $progress->save();

            if ($selfPaced && $passed) {
                $completed = $workshop->moduleProgress()->where('teacher_id', $teacher->id)
                    ->where('status', 'completed')->pluck('module_id');
                if ($workshop->ordered_modules->pluck('id')->diff($completed)->isEmpty()) {
                    $result['certification'] = $this->evaluationService->issueCertificate($teacher, $workshop, $result['attempt']);
                }
            }

            return $result;
        });
        $passed = $result['passed'];

        $resultForView = [
            'module_id' => $module->id,
            'passed' => $passed,
            'percentage' => $result['percentage'],
            'score' => $result['score'],
            'total_points' => $result['total_points'],
            'passing_score' => $assessment->passing_score,
            'attempt_number' => $result['attempt']->attempt_number,
            'attempts_left' => $result['remaining_attempts'],
        ];

        if ($passed) {
            if ($result['certification']) {
                return redirect()->route('teacher.learning.module', [$workshop, $module])
                    ->withFragment('module-quiz')->with('module_quiz_result', $resultForView);
            }
            $modules = $workshop->ordered_modules->values();
            $moduleIndex = $modules->search(fn ($item) => (int) $item->id === (int) $module->id);
            $nextModule = $moduleIndex !== false ? $modules->get($moduleIndex + 1) : null;

            if ($nextModule) {
                $resultForView['next_module_title'] = $nextModule->title;

                ModuleProgress::firstOrCreate(
                    [
                        'workshop_id' => $workshop->id,
                        'module_id' => $nextModule->id,
                        'teacher_id' => $teacher->id,
                    ],
                    [
                        'user_id' => $teacher->id,
                        'progress' => 0,
                        'status' => 'not_started',
                    ]
                );

                return redirect()
                    ->route('teacher.learning.module', [$workshop, $nextModule])
                    ->with('module_quiz_result', $resultForView);
            }

            // Last module passed -> redirect to Final Exam or Workshop Overview
            return redirect()
                ->route('teacher.workshops.show', $workshop)
                ->with('success', 'All sequential modules completed! You have unlocked the Final Examination. Pass the Final Exam below to unlock the Workshop Repository.');
        }

        if ($selfPaced) {
            return redirect()->route('teacher.learning.module', [$workshop, $module])
                ->withFragment('module-quiz')->with('module_quiz_result', $resultForView);
        }

        return redirect()
            ->route('teacher.learning.module', [$workshop, $module])
            ->with('module_quiz_result', $resultForView);
    }

    private function moduleProgress(Workshop $workshop, Module $module, int $teacherId): ModuleProgress
    {
        return ModuleProgress::firstOrNew([
            'workshop_id' => $workshop->id,
            'module_id' => $module->id,
            'teacher_id' => $teacherId,
        ]);
    }

    /**
     * Show the Workshop Final Examination page (unlocked once all required modules are completed).
     */
    public function showFinalExam(Request $request, Workshop $workshop): View|RedirectResponse
    {
        $teacher = $request->user();

        $isEnrolled = WorkshopTeacher::where('workshop_id', $workshop->id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
            })
            ->whereIn('status', ['registered', 'enrolled', 'completed'])
            ->exists();

        if (! $isEnrolled) {
            return redirect()->route('teacher.workshops.show', $workshop)
                ->with('warning', 'You must register for this workshop first.');
        }

        $modules = $workshop->ordered_modules->values();
        $requiredModuleIds = $modules->where('is_required', true)->pluck('id')->toArray();

        $completedModuleIds = ModuleProgress::where('workshop_id', $workshop->id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
            })
            ->where('status', 'completed')
            ->pluck('module_id')
            ->toArray();

        $allRequiredCompleted = empty(array_diff($requiredModuleIds, $completedModuleIds));

        if (! $allRequiredCompleted) {
            return redirect()->route('teacher.workshops.show', $workshop)
                ->with('warning', 'Complete all required sequential modules first to unlock the Final Examination.');
        }

        if ($modules->isEmpty()) {
            return redirect()->route('teacher.workshops.show', $workshop)
                ->with('warning', 'This workshop has no assigned modules yet.');
        }

        $assessment = $workshop->assessments()
            ->whereNull('module_id')
            ->latest('id')
            ->first();

        if (! $assessment || ! $assessment->is_published) {
            return redirect()->route('teacher.workshops.show', $workshop)
                ->with('warning', 'The Final Examination is not available until the Trainer publishes it.');
        }

        $assessment->load('questions.choices');

        $attempts = AssessmentAttempt::where('assessment_id', $assessment->id)
            ->where('workshop_id', $workshop->id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
            })
            ->orderByDesc('attempt_number')
            ->get();

        $latestAttempt = $attempts->first();
        $attemptsLeft = max(0, $assessment->max_attempts - $attempts->count());

        $certification = Certification::where(function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
        })
            ->where('workshop_id', $workshop->id)
            ->first();

        return view('teacher.assessments.final-exam', compact(
            'workshop',
            'assessment',
            'latestAttempt',
            'attemptsLeft',
            'certification'
        ));
    }

    /**
     * Submit and evaluate the Workshop Final Examination.
     * Passing the Final Exam issues an approved certification and unlocks the Workshop Repository.
     */
    public function submitFinalExam(
        StoreAssessmentAttemptRequest $request,
        Workshop $workshop
    ): RedirectResponse {
        $teacher = $request->user();
        $assessment = $workshop->assessments()
            ->whereNull('module_id')
            ->latest('id')
            ->firstOrFail();

        Gate::authorize('attempt', [$assessment, $workshop]);
        $assessment->load('questions.choices');

        $result = $this->evaluationService->evaluateAttempt(
            $teacher,
            $assessment,
            $request->validated('answers'),
            $workshop
        );

        return redirect()
            ->route('teacher.assessments.result', [$workshop, $result['attempt']])
            ->with(
                $result['passed'] ? 'success' : 'warning',
                $result['passed']
                    ? 'Congratulations! You passed the Final Examination. Your Certificate and Workshop Repository are now unlocked!'
                    : 'You did not reach the passing score on the Final Examination. Please review your result and try again.'
            );
    }

    /**
     * Display instant assessment results with score feedback.
     */
    public function result(Request $request, Workshop $workshop, AssessmentAttempt $attempt): View
    {
        $teacher = $request->user();

        $attemptTeacherId = $attempt->teacher_id ?? $attempt->user_id;
        if ((int) $attemptTeacherId !== (int) $teacher->id || (int) $attempt->workshop_id !== (int) $workshop->id) {
            abort(403, 'Unauthorized attempt record.');
        }

        $attempt->load('assessment');
        $certification = Certification::where(function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
        })
            ->where('workshop_id', $workshop->id)
            ->first();

        $attemptsLeft = max(0, $attempt->assessment->max_attempts - $attempt->attempt_number);

        return view('teacher.assessments.result', compact(
            'workshop',
            'attempt',
            'certification',
            'attemptsLeft'
        ));
    }

    /**
     * Render the printable, high-resolution digital certificate view.
     */
    public function certificate(Request $request, Workshop $workshop): View
    {
        $teacher = $request->user();

        $certification = Certification::where(function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
        })
            ->where('workshop_id', $workshop->id)
            ->with(['workshop.trainer', 'assessmentAttempt', 'approver'])
            ->firstOrFail();

        return view('teacher.assessments.certificate', compact('workshop', 'certification', 'teacher'));
    }
}
