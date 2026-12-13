<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    /**
     * Display the Trainer's courses.
     */
    public function index()
    {
        $courses = Course::forTrainer()
            ->with(['modules', 'parentCourse', 'subVersions'])
            ->latest()
            ->get();

        return view('trainer.courses.index', compact('courses'));
    }

    /**
     * Show the Create Course form.
     */
    public function create()
    {
        $mainCourses = Course::forTrainer()
            ->whereNull('parent_id')
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('trainer.courses.create', compact('mainCourses'));
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request)
    {
        $durationUnit = $request->input('estimated_duration_unit', 'minutes');

        $validated = $request->validate([
            'parent_id' => ['nullable', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'learning_objectives' => ['required', 'string'],
            'target_participants' => ['required', 'string'],
            'estimated_duration' => [
                'required',
                'integer',
                'min:1',
                $durationUnit === 'hours' ? 'max:71582788' : 'max:4294967295',
            ],
            'estimated_duration_unit' => ['sometimes', 'required', 'in:minutes,hours'],
            'version' => ['nullable', 'string', 'max:50'],
            'copy_modules' => ['nullable', 'boolean'],
            'publication_action' => ['sometimes', 'required', 'in:save,publish'],
        ]);

        $publicationAction = $validated['publication_action'] ?? 'save';
        unset($validated['publication_action']);
        $validated['status'] = 'draft';

        if ($durationUnit === 'hours') {
            $validated['estimated_duration'] *= 60;
        }
        unset($validated['estimated_duration_unit']);

        $copyModules = $request->boolean('copy_modules');
        $parentId = $validated['parent_id'] ?? null;
        unset($validated['copy_modules']);

        $parent = $parentId
            ? Course::forTrainer()
                ->with(['modules.materials', 'modules.quiz.questions.choices'])
                ->findOrFail($parentId)
            : null;

        $course = DB::transaction(function () use ($validated, $parent, $copyModules) {
            $validated['trainer_id'] = auth()->id();
            $validated['version'] = $validated['version'] ?? ($parent ? '2.0' : '1.0');
            $course = Course::create($validated);

            if ($parent && $copyModules) {
                foreach ($parent->modules as $mod) {
                    $newMod = $mod->replicate(['course_id']);
                    $newMod->course_id = $course->id;
                    $newMod->save();

                    foreach ($mod->materials as $mat) {
                        $newMat = $mat->replicate(['module_id']);
                        $newMat->module_id = $newMod->id;
                        $newMat->save();
                    }

                    if ($mod->quiz) {
                        $newQuiz = $mod->quiz->replicate(['module_id', 'workshop_id']);
                        $newQuiz->module_id = $newMod->id;
                        $newQuiz->workshop_id = null;
                        $newQuiz->save();

                        foreach ($mod->quiz->questions as $q) {
                            $newQ = $q->replicate(['assessment_id']);
                            $newQ->assessment_id = $newQuiz->id;
                            $newQ->save();

                            foreach ($q->choices as $c) {
                                $newC = $c->replicate(['question_id']);
                                $newC->question_id = $newQ->id;
                                $newC->save();
                            }
                        }
                    }
                }
            }

            return $course;
        });

        return redirect()
            ->route('trainer.courses.show', $course->id)
            ->with('success', $publicationAction === 'publish'
                ? 'Course created as a draft. Complete all modules, materials, and quizzes before publishing.'
                : ($parent && $copyModules
                    ? "Course saved from {$parent->title}; its modules and quizzes are ready to review."
                    : 'Course saved as a draft. You can continue editing it or publish it when ready.'));
    }

    /**
     * Display a specific course.
     */
    public function show(Request $request, $id)
    {
        $course = Course::forTrainer()
            ->with(['workshops' => fn ($query) => $query->scheduled(), 'modules.materials', 'modules.quiz.questions.choices'])
            ->findOrFail($id);
        $workshop = $this->resolveWorkshopContext($request, $course);
        $modules = $course->modules;

        if ($workshop) {
            $workshop->setRelation('course', $course);
            $workshop->load([
                'workshopModules.module.course',
                'workshopModules.module.materials',
                'workshopModules.module.quiz.questions.choices',
                'modules.course',
                'modules.materials',
                'modules.quiz.questions.choices',
            ]);
            $trainerIds = array_map('intval', $request->user()->accessibleTrainerIds());
            $modules = $workshop->ordered_modules
                ->filter(fn ($module) => $module->course
                    && in_array((int) $module->course->trainer_id, $trainerIds, true))
                ->unique('id')
                ->values();
        }

        return view('trainer.courses.show', compact('course', 'workshop', 'modules'));
    }

    /**
     * Show the Edit Course form.
     */
    public function edit(Request $request, $id)
    {
        $course = Course::forTrainer()
            ->findOrFail($id);
        $workshop = $this->resolveWorkshopContext($request, $course);

        return view('trainer.courses.edit', compact('course', 'workshop'));
    }

    /**
     * Update an existing course.
     */
    public function update(Request $request, $id)
    {
        $course = Course::forTrainer()
            ->findOrFail($id);
        $workshop = $this->resolveWorkshopContext($request, $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'learning_objectives' => ['required', 'string'],
            'target_participants' => ['required', 'string'],
            'estimated_duration' => ['required', 'integer', 'min:1'],
            'version' => ['nullable', 'string', 'max:50'],
        ]);

        if (empty($validated['version'])) {
            unset($validated['version']);
        }

        $course->update($validated);

        return $this->courseDestination($course, $workshop)
            ->with('success', 'Course updated successfully.');
    }

    public function saveContent(Request $request, $id)
    {
        $course = Course::forTrainer()->findOrFail($id);
        $workshop = $this->resolveWorkshopContext($request, $course);

        if ($course->status !== 'published') {
            $course->update(['status' => 'draft']);
        }

        return $this->courseDestination($course, $workshop)
            ->with('success', $course->status === 'published'
                ? 'Course changes saved.'
                : 'Course content saved as a draft. Publish it when you are ready.');
    }

    public function publish(Request $request, $id)
    {
        $course = Course::forTrainer()
            ->with(['modules.materials', 'modules.quiz.questions.choices'])
            ->findOrFail($id);
        $workshop = $this->resolveWorkshopContext($request, $course);

        if (! $course->isPublicationReady()) {
            $missing = $course->publicationMissingItems();

            return $this->courseDestination($course, $workshop)
                ->withErrors([
                    'publication' => 'This course cannot be published yet. ' . implode(' ', $missing),
                ]);
        }

        $course->update(['status' => 'published']);

        return $this->courseDestination($course, $workshop)
            ->with('success', 'Course published successfully.');
    }

    public function unpublish(Request $request, $id)
    {
        $course = Course::forTrainer()
            ->findOrFail($id);
        $workshop = $this->resolveWorkshopContext($request, $course);

        if ($course->status !== 'published') {
            return $this->courseDestination($course, $workshop)
                ->withErrors(['publication' => 'Only a published course can be unpublished.']);
        }

        $course->update(['status' => 'unpublished']);

        return $this->courseDestination($course, $workshop)
            ->with('success', 'Course unpublished successfully.');
    }

    /**
     * Delete a course.
     */
    public function destroy($id)
    {
        $course = Course::forTrainer()
            ->findOrFail($id);

        $hasWorkshopReferences = $course->workshops()->exists()
            || $course->modules()
                ->where(function ($query) {
                    $query->whereHas('workshopModules')
                        ->orWhereHas('progress')
                        ->orWhereHas('assessments.attempts');
                })
                ->exists();

        if ($hasWorkshopReferences) {
            return back()->withErrors([
                'course' => 'This course is linked to workshop content or learner records and cannot be deleted.',
            ]);
        }

        $course->delete();

        return redirect()
            ->route('trainer.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Duplicate a course into a new version draft without modifying the original version.
     */
    public function duplicateVersion($id)
    {
        $course = Course::forTrainer()
            ->with(['modules.materials', 'modules.quiz.questions.choices'])
            ->findOrFail($id);

        $currentVersion = (float) filter_var($course->version ?? '1.0', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $nextVersion = $currentVersion > 0 ? number_format($currentVersion + 1.0, 1) : '2.0';

        $cleanTitle = preg_replace('/\s*\(v[0-9.]+\)$/i', '', $course->title);

        $newCourse = $course->replicate([
            'status',
        ]);
        $newCourse->title = $cleanTitle." (v{$nextVersion})";
        $newCourse->version = $nextVersion;
        $newCourse->status = 'draft';
        $newCourse->save();

        foreach ($course->modules as $mod) {
            $newMod = $mod->replicate(['course_id']);
            $newMod->course_id = $newCourse->id;
            $newMod->save();

            foreach ($mod->materials as $mat) {
                $newMat = $mat->replicate(['module_id']);
                $newMat->module_id = $newMod->id;
                $newMat->save();
            }

            if ($mod->quiz) {
                $newQuiz = $mod->quiz->replicate(['module_id', 'workshop_id']);
                $newQuiz->module_id = $newMod->id;
                $newQuiz->workshop_id = null;
                $newQuiz->save();

                foreach ($mod->quiz->questions as $q) {
                    $newQ = $q->replicate(['assessment_id']);
                    $newQ->assessment_id = $newQuiz->id;
                    $newQ->save();

                    foreach ($q->choices as $c) {
                        $newC = $c->replicate(['question_id']);
                        $newC->question_id = $newQ->id;
                        $newC->save();
                    }
                }
            }
        }

        return redirect()->route('trainer.courses.show', $newCourse->id)
            ->with('success', "Created {$newCourse->title} draft! The original Version {$course->version} remains safe, intact, and untouched.");
    }

    private function resolveWorkshopContext(Request $request, Course $course): ?Workshop
    {
        $workshopId = $request->input('workshop_id');
        if (! $workshopId) {
            return null;
        }

        $workshop = Workshop::forTrainer($request->user())->findOrFail($workshopId);
        abort_unless((int) $workshop->course_id === (int) $course->id, 404);

        return $workshop;
    }

    private function courseDestination(Course $course, ?Workshop $workshop)
    {
        return redirect()->route('trainer.courses.show', array_filter([
            'id' => $course->id,
            'workshop_id' => $workshop?->id,
        ], fn ($value) => $value !== null));
    }
}
