<?php

namespace App\Http\Controllers\Trainer;

use App\Models\AssessmentAttempt;
use App\Models\Module;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingMonitorController
{
    public function progress(Request $request, Workshop $workshop): View
    {
        $accessibleIds = $request->user()->accessibleTrainerIds();
        abort_unless(in_array((int) $workshop->trainer_id, $accessibleIds, true), 404);

        $workshop->load([
            'workshopTeachers.teacher',
            'course.modules',
            'modules',
            'certifications.teacher',
            'assessments.attempts.teacher',
        ]);

        $modules = $workshop->ordered_modules;
        $requiredModules = $modules
            ->where('is_required', true)
            ->values();
        $participants = $workshop->workshopTeachers->map(function ($enrollment) use ($workshop, $modules, $requiredModules) {
            $teacher = $enrollment->teacher;
            if (! $teacher) {
                return null;
            }

            $progressRecords = $workshop->moduleProgress()
                ->where(function ($query) use ($teacher) {
                    $query->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
                })
                ->get()
                ->keyBy('module_id');

            $completedRequired = $progressRecords
                ->where('status', 'completed')
                ->filter(fn ($record) => $requiredModules->contains('id', $record->module_id))
                ->count();

            $requiredCount = $requiredModules->count();
            $modulePercentage = $requiredCount > 0
                ? round(($completedRequired / $requiredCount) * 100, 1)
                : ($modules->isNotEmpty() ? 100 : 0);

            $finalAssessment = $workshop->assessment;
            $assessmentPublished = (bool) ($finalAssessment?->is_published ?? false);
            $attempts = $finalAssessment
                ? AssessmentAttempt::where('assessment_id', $finalAssessment->id)
                    ->where('workshop_id', $workshop->id)
                    ->where(function ($query) use ($teacher) {
                        $query->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
                    })
                    ->latest('attempt_number')
                    ->get()
                : collect();

            $latestAttempt = $attempts->first();
            $certification = $workshop->certifications
                ->first(fn ($item) => (int) $item->teacher_id === (int) $teacher->id);

            $moduleAttempts = $modules->map(function ($module) use ($workshop, $teacher) {
                $assessment = $module->quiz()->first();
                if (! $assessment) {
                    return null;
                }

                $attempts = AssessmentAttempt::where('assessment_id', $assessment->id)
                    ->where('workshop_id', $workshop->id)
                    ->where(function ($query) use ($teacher) {
                        $query->where('teacher_id', $teacher->id)
                            ->orWhere('user_id', $teacher->id);
                    })
                    ->latest('attempt_number')
                    ->get();

                return (object) [
                    'module' => $module,
                    'assessment' => $assessment,
                    'attempt_count' => $attempts->count(),
                    'latest_attempt' => $attempts->first(),
                    'exhausted' => $attempts->count() >= (int) $assessment->max_attempts
                        && $attempts->first()?->result !== 'passed',
                ];
            })->filter()->values();

            return (object) [
                'teacher' => $teacher,
                'enrollment' => $enrollment,
                'completed_required' => $completedRequired,
                'required_count' => $requiredCount,
                'module_percentage' => $modulePercentage,
                'assessment_published' => $assessmentPublished,
                'eligible_for_final' => $modules->isNotEmpty()
                    && $completedRequired >= $requiredCount
                    && $assessmentPublished,
                'latest_attempt' => $latestAttempt,
                'attempt_count' => $attempts->count(),
                'module_attempts' => $moduleAttempts,
                'certification' => $certification,
                'training_status' => $certification
                    ? 'Completed'
                    : ($modulePercentage >= 100
                        ? ($assessmentPublished ? 'Assessment Pending' : 'Assessment Unpublished')
                        : 'In Progress'),
            ];
        })->filter()->values();

        return view('trainer.progress.index', compact('workshop', 'participants'));
    }

    public function resetModuleQuizAttempts(
        Request $request,
        Workshop $workshop,
        Module $module,
        User $teacher
    ): RedirectResponse {
        $accessibleIds = $request->user()->accessibleTrainerIds();
        abort_unless(in_array((int) $workshop->trainer_id, $accessibleIds, true), 404);
        abort_unless((int) $module->course_id === (int) $workshop->course_id, 404);

        $assessment = $module->quiz()->first();
        abort_unless($assessment, 404);

        $passed = AssessmentAttempt::where('assessment_id', $assessment->id)
            ->where('workshop_id', $workshop->id)
            ->where(function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id)
                    ->orWhere('user_id', $teacher->id);
            })
            ->where('result', 'passed')
            ->exists();

        if ($passed) {
            return back()->withErrors([
                'quiz_reset' => 'This quiz was already passed and cannot be reset.',
            ]);
        }

        AssessmentAttempt::where('assessment_id', $assessment->id)
            ->where('workshop_id', $workshop->id)
            ->where(function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id)
                    ->orWhere('user_id', $teacher->id);
            })
            ->delete();

        $progress = $workshop->moduleProgress()
            ->where(function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id)
                    ->orWhere('user_id', $teacher->id);
            })
            ->where('module_id', $module->id)
            ->first();

        if ($progress) {
            $progress->status = 'in_progress';
            $progress->completed_at = null;
            $progress->save();
        }

        return back()->with('success', "Quiz attempts for {$teacher->name} were reset for {$module->title}. They can retake the quiz.");
    }
}
