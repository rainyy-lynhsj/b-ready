<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ModuleController extends Controller
{
    public function index()
    {
        return redirect()->route('trainer.courses.index');
    }

    public function create(Request $request, $courseId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);
        $workshop = $this->resolveCourseWorkshopContext($request, $course);

        return view('trainer.modules.create', compact('course', 'workshop'));
    }

    public function store(Request $request, $courseId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);
        $workshop = $this->resolveCourseWorkshopContext($request, $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'learning_objectives' => ['required', 'string'],
            'estimated_duration' => ['required', 'integer', 'min:1'],
            'sequence' => ['required', 'integer', 'min:1'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        $validated['course_id'] = $course->id;
        $validated['is_required'] = $request->has('is_required');

        DB::transaction(function () use ($validated, $course, $workshop) {
            $this->shiftModuleSequence($course, (int) $validated['sequence']);
            $module = Module::create($validated);

            if ($workshop && $workshop->workshopModules()->exists()) {
                $workshop->workshopModules()->create([
                    'module_id' => $module->id,
                    'sequence' => ($workshop->workshopModules()->max('sequence') ?? 0) + 1,
                ]);
            }

            $module->assessments()->create([
                'workshop_id' => null,
                'trainer_id' => $course->trainer_id,
                'title' => 'Module Quiz: '.$module->title,
                'description' => 'Complete this quiz to pass the module and unlock the next one.',
                'passing_score' => 75,
                'time_limit' => 30,
                'max_attempts' => 3,
                'is_published' => false,
            ]);

        });

        return $this->courseDestination($course, $workshop)
            ->with('success', 'Module created successfully.');
    }

    public function edit(Request $request, $courseId, $moduleId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::with(['materials', 'quiz.questions.choices'])
            ->where('course_id', $course->id)
            ->findOrFail($moduleId);
        $workshop = $this->resolveModuleWorkshopContext($request, $module);

        return view(
            'trainer.modules.edit',
            compact('course', 'module', 'workshop')
        );
    }

    public function update(Request $request, $courseId, $moduleId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);
        $workshop = $this->resolveModuleWorkshopContext($request, $module);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'learning_objectives' => ['required', 'string'],
            'estimated_duration' => ['required', 'integer', 'min:1'],
            'sequence' => ['required', 'integer', 'min:1'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        $validated['is_required'] = $request->has('is_required');

        DB::transaction(function () use ($validated, $course, $module) {
            $module->update($validated);
            $this->normalizeModuleSequences($course);
        });

        return $this->courseDestination($course, $workshop)
            ->with('success', 'Module updated successfully.');
    }

    public function destroy(Request $request, $courseId, $moduleId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);
        $workshop = $this->resolveModuleWorkshopContext($request, $module);

        $hasWorkshopReferences = $module->workshopModules()->exists()
            || $module->progress()->exists()
            || $module->assessments()->whereHas('attempts')->exists();

        if ($hasWorkshopReferences) {
            return back()->withErrors([
                'module' => 'This module is assigned to a workshop or has learner records and cannot be deleted.',
            ]);
        }

        $module->delete();

        return $this->courseDestination($course, $workshop)
            ->with('success', 'Module deleted successfully.');
    }

    private function resolveCourseWorkshopContext(Request $request, Course $course): ?Workshop
    {
        $workshopId = $request->input('workshop_id');
        if (! $workshopId) {
            return null;
        }

        $workshop = Workshop::forTrainer($request->user())->findOrFail($workshopId);
        abort_unless((int) $workshop->course_id === (int) $course->id, 404);

        return $workshop;
    }

    private function resolveModuleWorkshopContext(Request $request, Module $module): ?Workshop
    {
        $workshopId = $request->input('workshop_id');
        if (! $workshopId) {
            return null;
        }

        $workshop = Workshop::forTrainer($request->user())->findOrFail($workshopId);
        abort_unless(
            $workshop->ordered_modules->contains(fn (Module $assignedModule) => (int) $assignedModule->id === (int) $module->id),
            404
        );

        return $workshop;
    }

    private function courseDestination(Course $course, ?Workshop $workshop)
    {
        if ($workshop && (int) $workshop->course_id !== (int) $course->id) {
            return redirect()->route('trainer.workshops.show', $workshop);
        }

        $courseUrl = route('trainer.courses.show', array_filter([
            'id' => $course->id,
            'workshop_id' => $workshop?->id,
        ], fn ($value) => $value !== null));

        return redirect()->to($courseUrl);
    }

    private function shiftModuleSequence(Course $course, int $sequence, ?int $excludingModuleId = null): void
    {
        $modules = $course->modules()
            ->when($excludingModuleId, fn ($query) => $query->whereKeyNot($excludingModuleId))
            ->where('sequence', '>=', $sequence)
            ->orderBy('sequence')
            ->get();

        foreach ($modules as $module) {
            $module->increment('sequence');
        }
    }

    private function normalizeModuleSequences(Course $course): void
    {
        $modules = $course->modules()
            ->orderBy('sequence')
            ->orderBy('id')
            ->get();

        foreach ($modules->values() as $index => $module) {
            $module->update(['sequence' => $index + 1]);
        }
    }
}
