<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassroomImplementation;
use App\Services\ClassroomImplementationService;
use Illuminate\View\View;

class ClassroomImplementationController extends Controller
{
    public function index(): View
    {
        $implementations = ClassroomImplementation::with([
            'teacher',
            'workshop',
            'classroomPackage',
            'studentResults',
        ])
            ->latest('implementation_date')
            ->paginate(15);

        $totalSubmitted = ClassroomImplementation::count();
        $totalStudentsReached = ClassroomImplementation::sum('students_participated');

        return view('admin.implementations.index', compact(
            'implementations',
            'totalSubmitted',
            'totalStudentsReached',
        ));
    }

    public function show(
        ClassroomImplementation $implementation,
        ClassroomImplementationService $implementationService,
    ): View {
        $implementation->load([
            'teacher',
            'workshop.trainer',
            'classroomPackage',
            'studentResults',
        ]);

        $analytics = $implementationService->getAnalyticsSummary($implementation);

        return view('admin.implementations.show', compact('implementation', 'analytics'));
    }
}
