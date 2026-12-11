<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use App\Models\Workshop;
use App\Models\WorkshopTeacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublishedCourseController extends Controller
{
    public function show(Request $request, Course $course): View
    {
        abort_unless($course->status === 'published', 404);
        $course->load(['trainer', 'modules.materials', 'modules.quiz', 'selfPacedWorkshop']);
        $enrolled = $course->selfPacedWorkshop?->workshopTeachers()
            ->where('teacher_id', $request->user()->id)
            ->whereIn('status', ['registered', 'enrolled', 'completed'])
            ->exists() ?? false;

        return view('teacher.courses.show', compact('course', 'enrolled'));
    }

    public function register(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->status === 'published', 404);
        $modules = $course->modules()->get();
        if ($modules->isEmpty()) {
            return back()->with('warning', 'The trainer has not added any modules yet.');
        }

        $workshop = Workshop::firstOrCreate(['self_paced_course_id' => $course->id], [
            'course_id' => $course->id,
            'trainer_id' => $course->trainer_id,
            'title' => $course->title,
            'status' => 'published',
            'start_date' => now(),
            'end_date' => now(),
            'registration_deadline' => now(),
        ]);
        $teacherId = $request->user()->id;
        WorkshopTeacher::firstOrCreate(
            ['workshop_id' => $workshop->id, 'teacher_id' => $teacherId],
            ['status' => 'registered', 'joined_at' => now()]
        );

        if ($workshop->certifications()->where('teacher_id', $teacherId)->where('status', 'approved')->exists()) {
            return redirect()->route('teacher.assessments.certificate', $workshop);
        }

        $completed = $workshop->moduleProgress()->where('teacher_id', $teacherId)
            ->where('status', 'completed')->pluck('module_id');
        $module = $modules->first(fn ($item) => ! $completed->contains($item->id)) ?? $modules->last();

        return redirect()->route('teacher.learning.module', [$workshop, $module]);
    }

    public function material(Course $course, Material $material)
    {
        abort_unless($course->status === 'published' && $course->modules()->whereKey($material->module_id)->exists(), 404);

        $workshop = $course->selfPacedWorkshop;
        abort_unless($workshop, 403);
        $inline = ! $material->external_url && (in_array($material->type, ['video', 'pdf', 'image'], true)
            || $material->presentationPreviewPath());

        return redirect()->route($inline ? 'teacher.learning.material.preview' : 'teacher.learning.material.download', [$workshop, $material->module_id, $material]);
    }
}
