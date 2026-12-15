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
        $query = Workshop::scheduled()->with(['trainer', 'course', 'teachers', 'classroomPackage'])
            ->withCount(['teachers', 'workshopModules'])
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->where('title', 'like', "%{$search}%");
                    })
                    ->orWhereHas('trainer', function ($trainerQuery) use ($search) {
                        $trainerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['draft', 'published', 'ongoing', 'unpublished', 'completed', 'cancelled'], true)) {
            $query->where('status', $request->input('status'));
        }

        $workshops = $query->paginate(12)->withQueryString();
        $workshopStats = [
            'total' => Workshop::count(),
            'published' => Workshop::where('status', 'published')->count(),
            'ongoing' => Workshop::where('status', 'ongoing')->count(),
            'draft' => Workshop::where('status', 'draft')->count(),
            'registered' => WorkshopTeacher::count(),
        ];

        return view('admin.workshops.index', compact('workshops', 'workshopStats'));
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
