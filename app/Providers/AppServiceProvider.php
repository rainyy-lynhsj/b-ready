<?php

namespace App\Providers;

use App\Models\Workshop;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Workshop::class, \App\Policies\WorkshopPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Module::class, \App\Policies\ModulePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Assessment::class, \App\Policies\AssessmentPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\ClassroomPackage::class, \App\Policies\ClassroomPackagePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\ClassroomImplementation::class, \App\Policies\ClassroomImplementationPolicy::class);

        View::composer('layouts.trainer', function ($view): void {
            $user = auth()->user();
            if (! $user) {
                $view->with('trainerSidebarWorkshops', collect());

                return;
            }

            $trainerIds = array_map('intval', $user->accessibleTrainerIds());
            $workshops = Workshop::forTrainer($user)->scheduled()
                ->with([
                    'course.modules.course',
                    'course.modules.materials',
                    'workshopModules.module.course',
                    'workshopModules.module.materials',
                ])
                ->orderBy('title')
                ->get()
                ->map(function (Workshop $workshop) use ($trainerIds): array {
                    $course = $workshop->course;
                    if (! $course || ! in_array((int) $course->trainer_id, $trainerIds, true)) {
                        $course = null;
                    }

                    $modules = $workshop->workshopModules->isNotEmpty()
                        ? $workshop->workshopModules->map(fn ($assignment) => $assignment->module)->filter()
                        : ($course?->modules ?? collect());

                    $modules = $modules
                        ->filter(fn ($module) => $module->course
                            && in_array((int) $module->course->trainer_id, $trainerIds, true))
                        ->unique('id')
                        ->values();

                    return compact('workshop', 'course', 'modules');
                });

            $view->with('trainerSidebarWorkshops', $workshops);
        });
    }
}
