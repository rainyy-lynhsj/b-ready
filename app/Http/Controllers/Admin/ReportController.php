<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentAttempt;
use App\Models\Certification;
use App\Models\ClassroomImplementation;
use App\Models\TeacherAssessmentResult;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function classroomImplementations(): View
    {
        $implementations = ClassroomImplementation::with(['teacher', 'workshop'])
            ->latest('implementation_date')->latest('id')->paginate(15);

        return view('admin.implementations.index', compact('implementations'));
    }

    /**
     * Display the Platform-wide Executive Analytics & Reports.
     */
    public function index(Request $request): View
    {
        $results = TeacherAssessmentResult::all();
        $totalTakers = $results->count();
        $passedCount = $results->where('is_passed', true)->count();
        $passingRate = $totalTakers > 0 ? round(($passedCount / $totalTakers) * 100, 1) : 0;

        $certifications = Certification::with(['teacher', 'workshop', 'approver'])->latest('certified_at')->get();
        $implementations = ClassroomImplementation::with(['teacher', 'workshop'])->latest('implementation_date')->get();
        $totalStudentsImpacted = $implementations->sum('students_participated');

        $recentAttempts = AssessmentAttempt::with(['teacher', 'assessment.module'])
            ->latest('submitted_at')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'totalTakers',
            'passedCount',
            'passingRate',
            'certifications',
            'implementations',
            'totalStudentsImpacted',
            'recentAttempts'
        ));
    }
}
