<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AssessmentAttempt;
use App\Models\Certification;
use App\Models\Course;
use App\Models\ModuleProgress;
use App\Models\Workshop;
use App\Models\WorkshopTeacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    /**
     * Display published workshops and the modules assigned to each workshop.
     */
    public function index(Request $request): View
    {
        $teacher = $request->user();
        $search = trim((string) $request->input('search', ''));

        $query = Workshop::scheduled()->whereIn('status', ['published', 'ongoing'])
            ->with(['trainer', 'course.modules', 'modules', 'assessment']);

        // Search across workshop title/description, course title, and module titles/descriptions
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('course', function ($cq) use ($search) {
                        $cq->where('title', 'like', "%{$search}%");
                    })
                    ->orWhere(function ($moduleQuery) use ($search) {
                        $moduleQuery->whereHas('modules', function ($mq) use ($search) {
                                $mq->where('title', 'like', "%{$search}%")
                                    ->orWhere('description', 'like', "%{$search}%");
                            });
                    })
                    ->orWhere(function ($moduleQuery) use ($search) {
                        $moduleQuery->whereDoesntHave('workshopModules')
                            ->whereHas('course.modules', function ($mq) use ($search) {
                                $mq->where('title', 'like', "%{$search}%")
                                    ->orWhere('description', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $workshops = $query->latest('start_date')->paginate(9)->withQueryString();
        $publishedCourses = Course::published()->with('trainer')->withCount('modules')
            ->withExists(['selfPacedWorkshop as is_registered' => fn ($workshops) => $workshops
                ->whereHas('workshopTeachers', fn ($enrollment) => $enrollment
                    ->where('teacher_id', $teacher->id)->whereIn('status', ['registered', 'enrolled', 'completed']))]);
        if ($search !== '') {
            $publishedCourses->where(fn ($courses) => $courses
                ->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhereHas('modules', fn ($modules) => $modules
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")));
        }
        $publishedCourses = $publishedCourses->latest()->paginate(9, ['*'], 'courses_page')->withQueryString();

        // Fetch enrolled workshop IDs for current teacher (check workshop_teachers)
        $enrolledWorkshopIds = WorkshopTeacher::where(function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
        })
            ->whereIn('status', ['registered', 'enrolled', 'completed'])
            ->pluck('workshop_id')
            ->toArray();

        return view('teacher.workshops.index', compact('workshops', 'enrolledWorkshopIds', 'publishedCourses'));
    }

    /**
     * Display the workshops the authenticated teacher has enrolled in.
     */
    public function myWorkshops(Request $request): View
    {
        $teacher = $request->user();

        $enrollments = WorkshopTeacher::where(function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
        })
            ->whereIn('status', ['registered', 'enrolled', 'completed'])
            ->with([
                'workshop.trainer',
                'workshop.course.modules',
                'workshop.modules',
                'workshop.assessment',
                'workshop.classroomPackage',
            ])
            ->latest('joined_at')
            ->get();

        $activeWorkshops = [];
        $completedWorkshops = [];

        foreach ($enrollments as $enrollment) {
            $workshop = $enrollment->workshop;
            if (! $workshop) {
                continue;
            }

            $modules = $workshop->ordered_modules;
            $totalModules = $modules->count();

            $completedModuleIds = ModuleProgress::where('workshop_id', $workshop->id)
                ->where(function ($q) use ($teacher) {
                    $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
                })
                ->where('status', 'completed')
                ->pluck('module_id')
                ->toArray();

            $completedCount = $modules->whereIn('id', $completedModuleIds)->count();
            $percentage = $totalModules > 0 ? round(($completedCount / $totalModules) * 100) : 0;

            $nextModule = $modules->first(function ($mod) use ($completedModuleIds) {
                return ! in_array($mod->id, $completedModuleIds);
            });

            $certification = Certification::where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
            })
                ->where('workshop_id', $workshop->id)
                ->first();

            $isCompleted = $enrollment->status === 'completed' || $certification !== null;

            $item = (object) [
                'workshop' => $workshop,
                'enrollment' => $enrollment,
                'total_modules' => $totalModules,
                'completed_modules' => $completedCount,
                'progress_percentage' => $percentage,
                'next_module' => $nextModule,
                'next_module_sequence' => $nextModule
                    ? (data_get($nextModule, 'pivot.sequence') ?? $nextModule->sequence)
                    : null,
                'certification' => $certification,
                'is_completed' => $isCompleted,
            ];

            if ($isCompleted) {
                $completedWorkshops[] = $item;
            } else {
                $activeWorkshops[] = $item;
            }
        }

        $availableWorkshops = empty($activeWorkshops)
            ? Workshop::scheduled()->whereIn('status', ['published', 'ongoing'])
                ->whereNotIn('id', $enrollments->pluck('workshop_id'))
                ->where(fn ($query) => $query->whereNull('registration_deadline')
                    ->orWhere('registration_deadline', '>=', now()))
                ->orderBy('start_date')
                ->limit(3)
                ->get(['id', 'title', 'start_date'])
            : collect();

        return view('teacher.workshops.my-workshops', compact('activeWorkshops', 'completedWorkshops', 'availableWorkshops'));
    }

    /**
     * Display detailed syllabus, sequential module status, and gating for a workshop.
     * Enforces strict sequencing using each workshop's assigned module order.
     */
    public function show(Request $request, Workshop $workshop): View|RedirectResponse
    {
        $teacher = $request->user();
        Gate::authorize('view', $workshop);

        if ($workshop->isSelfPaced()) {
            return redirect()->route('teacher.courses.show', $workshop->course_id);
        }

        $workshop->load([
            'trainer',
            'course.modules.materials',
            'modules.materials',
            'assessment',
            'classroomPackage',
        ]);

        // Check enrollment
        $enrollment = WorkshopTeacher::where('workshop_id', $workshop->id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
            })
            ->first();

        $isEnrolled = $enrollment && in_array($enrollment->status, ['registered', 'enrolled', 'completed']);

        // Progress breakdown follows the workshop-specific module order.
        $modules = $workshop->ordered_modules->values();
        $completedModuleIds = [];
        $inProgressModuleIds = [];
        $progressMap = collect();

        if ($isEnrolled) {
            $progressRecords = ModuleProgress::where('workshop_id', $workshop->id)
                ->where(function ($q) use ($teacher) {
                    $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
                })
                ->get();

            $completedModuleIds = $progressRecords->where('status', 'completed')->pluck('module_id')->toArray();
            $inProgressModuleIds = $progressRecords->where('status', 'in_progress')->pluck('module_id')->toArray();
            $progressMap = $progressRecords->keyBy('module_id');
        }

        // A module is unlocked only after the previous assigned module is completed.
        $modulesWithAccess = $modules->map(function ($mod, $index) use ($modules, $completedModuleIds, $inProgressModuleIds, $progressMap, $isEnrolled) {
            $isCompleted = in_array($mod->id, $completedModuleIds);
            $isInProgress = in_array($mod->id, $inProgressModuleIds);
            $modProgress = $progressMap->get($mod->id);
            $progressPercentage = $modProgress ? (int) $modProgress->progress : ($isCompleted ? 100 : 0);

            $isUnlocked = $isEnrolled && (
                $index === 0
                || in_array($modules->get($index - 1)?->id, $completedModuleIds)
            );

            return (object) [
                'module' => $mod,
                'sequence' => data_get($mod, 'pivot.sequence') ?? $mod->sequence,
                'is_unlocked' => $isUnlocked,
                'is_completed' => $isCompleted,
                'is_in_progress' => $isInProgress,
                'progress_percentage' => $progressPercentage,
            ];
        });

        // Assessment status: evaluate if all required modules have module_progress.status == 'completed' (100% completion)
        $allRequiredCompleted = false;
        if ($isEnrolled && $modules->isNotEmpty()) {
            $requiredModules = $modules->where('is_required', true);
            $requiredModuleIds = $requiredModules->pluck('id')->toArray();
            $diff = array_diff($requiredModuleIds, $completedModuleIds);
            $allRequiredCompleted = empty($diff);
        }

        $assessment = $workshop->assessment;
        $assessmentPublished = (bool) ($assessment?->is_published ?? false);

        $attemptCount = 0;
        $latestAttempt = null;
        $certification = null;

        if ($isEnrolled) {
            if ($assessment) {
                $attemptCount = AssessmentAttempt::where('assessment_id', $assessment->id)
                    ->where('workshop_id', $workshop->id)
                    ->where(function ($q) use ($teacher) {
                        $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
                    })
                    ->count();

                $latestAttempt = AssessmentAttempt::where('assessment_id', $assessment->id)
                    ->where('workshop_id', $workshop->id)
                    ->where(function ($q) use ($teacher) {
                        $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
                    })
                    ->latest('id')
                    ->first();
            }

            $certification = Certification::where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
            })
                ->where('workshop_id', $workshop->id)
                ->first();
        }

        $package = $workshop->classroomPackage;
        $isPackageUnlocked = $certification !== null;

        $firstUnlockedItem = $modulesWithAccess->first(fn ($item) => $item->is_unlocked && ! $item->is_completed)
            ?? $modulesWithAccess->firstWhere('is_unlocked', true);
        $firstUnlockedModule = $firstUnlockedItem ? $firstUnlockedItem->module : null;
        $firstUnlockedSequence = $firstUnlockedItem?->sequence;

        return view('teacher.workshops.show', compact(
            'workshop',
            'isEnrolled',
            'enrollment',
            'modulesWithAccess',
            'allRequiredCompleted',
            'assessment',
            'assessmentPublished',
            'attemptCount',
            'latestAttempt',
            'certification',
            'package',
            'isPackageUnlocked',
            'firstUnlockedModule',
            'firstUnlockedSequence'
        ));
    }

    /**
     * Enroll the authenticated teacher in a workshop.
     * Inserts a record into workshop_teachers (user_id, workshop_id). Prevents duplicate entries.
     * Automatically redirects the teacher to the first module in sequence.
     */
    public function join(Request $request, Workshop $workshop): RedirectResponse
    {
        $teacher = $request->user();
        Gate::authorize('join', $workshop);

        // Prevent duplicate entries
        $existing = WorkshopTeacher::where('workshop_id', $workshop->id)
            ->where(function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->orWhere('user_id', $teacher->id);
            })
            ->first();

        if ($existing && in_array($existing->status, ['registered', 'enrolled', 'completed'])) {
            return redirect()->route('teacher.workshops.show', $workshop)
                ->with('info', "You are already registered for {$workshop->title}.");
        }

        // Insert record into workshop_teachers (user_id, workshop_id)
        WorkshopTeacher::updateOrCreate(
            ['workshop_id' => $workshop->id, 'teacher_id' => $teacher->id],
            [
                'user_id' => $teacher->id,
                'status' => 'registered',
                'joined_at' => now(),
            ]
        );

        // Pre-initialize ModuleProgress for first module
        $modules = $workshop->ordered_modules;
        $firstModule = null;
        if ($modules->isNotEmpty()) {
            $firstModule = $modules->first();
            if ($firstModule) {
                ModuleProgress::firstOrCreate(
                    [
                        'workshop_id' => $workshop->id,
                        'module_id' => $firstModule->id,
                        'teacher_id' => $teacher->id,
                    ],
                    [
                        'user_id' => $teacher->id,
                        'progress' => 0,
                        'status' => 'not_started',
                    ]
                );
            }
        }

        // Start registered teachers at the first module in this workshop's sequence.
        if ($firstModule && ! $request->boolean('stay_on_overview')) {
            return redirect()->route('teacher.learning.module', [$workshop, $firstModule])
                ->with('success', "You have successfully registered for {$workshop->title}! Your training course begins with Module " . (data_get($firstModule, 'pivot.sequence') ?? $firstModule->sequence) . ": {$firstModule->title}.");
        }

        return redirect()->route('teacher.workshops.show', $workshop)
            ->with('success', "You have successfully registered for {$workshop->title}! Your training modules are ready.");
    }
}
