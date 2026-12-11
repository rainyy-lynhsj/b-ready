<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopTeacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkshopOversightController extends Controller
{
    /**
     * Display all workshops with administrative metrics.
     */
    public function index(Request $request): View
    {
        $workshops = Workshop::scheduled()->with(['trainer', 'course', 'teachers', 'classroomPackage'])
            ->withCount(['teachers', 'workshopModules'])
            ->latest()
            ->paginate(12);

        return view('admin.workshops.index', compact('workshops'));
    }

    /**
     * Display a specific workshop details and roster.
     */
    public function show(Workshop $workshop): View
    {
        $workshop->load(['trainer', 'course.modules.materials', 'modules.materials', 'teachers', 'classroomPackage.materials']);

        $enrolledTeacherIds = $workshop->teachers->pluck('id')->toArray();
        $availableTeachers = User::where('role', 'teacher')
            ->where('is_active', true)
            ->whereNotIn('id', $enrolledTeacherIds)
            ->orderBy('name')
            ->get();

        return view('admin.workshops.show', compact('workshop', 'availableTeachers'));
    }

    /**
     * Administratively register a teacher to this workshop.
     */
    public function registerTeacher(Request $request, Workshop $workshop): RedirectResponse
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:users,id'],
        ]);

        WorkshopTeacher::firstOrCreate([
            'workshop_id' => $workshop->id,
            'teacher_id' => $validated['teacher_id'],
        ], [
            'status' => 'registered',
            'joined_at' => now(),
        ]);

        return back()->with('success', 'Teacher successfully registered to this workshop.');
    }
}
