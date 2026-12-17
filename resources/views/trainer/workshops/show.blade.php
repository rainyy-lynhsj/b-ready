<x-layouts.trainer>
    <x-slot name="title">{{ $workshop->title }} — B-READY</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="min-w-0 flex-1">
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                    <a href="{{ route('trainer.workshops.index') }}" class="hover:text-emerald-600 transition font-medium">
                        Workshops
                    </a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold truncate max-w-xs">{{ $workshop->title }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                        {{ $workshop->title }}
                    </h1>
                    @php
                        [$statusBadgeClass, $statusDotClass] = match ($workshop->status) {
                            'published' => ['bg-emerald-100 text-emerald-800 border-emerald-200', 'bg-emerald-600'],
                            'ongoing' => ['bg-blue-100 text-blue-800 border-blue-200', 'bg-blue-600'],
                            'unpublished' => ['bg-slate-100 text-slate-700 border-slate-200', 'bg-slate-500'],
                            'completed' => ['bg-indigo-100 text-indigo-800 border-indigo-200', 'bg-indigo-600'],
                            'cancelled' => ['bg-rose-100 text-rose-800 border-rose-200', 'bg-rose-600'],
                            default => ['bg-amber-100 text-amber-800 border-amber-200', 'bg-amber-500'],
                        };
                        $statusLabel = $workshop->status === 'draft' ? 'Draft Mode' : ucfirst($workshop->status);
                    @endphp
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusBadgeClass }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $statusDotClass }}"></span>
                        {{ $statusLabel }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1 max-w-2xl">
                    {{ $workshop->description ?: 'No workshop description provided yet.' }}
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center justify-end gap-2.5 xl:flex-nowrap">
                <a
                    href="{{ route('trainer.workshops.index') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition shadow-sm"
                >
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Workshops
                </a>

                @if (! in_array($workshop->status, ['published', 'ongoing'], true) && $canPublish)
                    <form method="POST" action="{{ route('trainer.workshops.publish', $workshop) }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Publish Workshop
                        </button>
                    </form>
                @endif

                @if (in_array($workshop->status, ['published', 'ongoing'], true))
                    <form method="POST" action="{{ route('trainer.workshops.unpublish', $workshop) }}"
                          onsubmit="return confirm('Unpublish this workshop? Existing participant and training records will be preserved.');">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 shadow-sm transition">
                            Unpublish Workshop
                        </button>
                    </form>
                @endif

                <a
                    href="{{ route('trainer.workshops.edit', $workshop) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 shadow-sm transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Settings
                </a>
            </div>
        </div>
    </div>

    @include('trainer.workshops._navigation', [
        'workshop' => $workshop,
        'activeTab' => request()->query('section', 'overview'),
    ])

    <!-- Main Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">


        @php
            $activeSection = request()->query('section', 'overview');
            if (! in_array($activeSection, ['overview', 'course', 'package', 'participants'], true)) {
                $activeSection = 'overview';
            }

            $pkg = $workshop->classroomPackage;
            $assessment = $workshop->assessment;
            $now = now();
            $registrationOpen = in_array($workshop->status, ['published', 'ongoing'], true)
                && (! $workshop->registration_deadline || $workshop->registration_deadline->greaterThanOrEqualTo($now));
            $registrationStatus = $registrationOpen ? 'Registration Open' : 'Registration Closed';
            $scheduleStatus = 'Schedule not set';
            if ($workshop->start_date && $workshop->end_date) {
                $scheduleStatus = $now->lt($workshop->start_date)
                    ? 'Upcoming'
                    : ($now->lte($workshop->end_date) ? 'Ongoing' : 'Completed');
            }

            $enrolledTeacherCount = $workshop->workshopTeachers
                ->whereIn('status', ['registered', 'enrolled', 'completed'])
                ->count();
            $assessmentHasQuestions = $assessment && $assessment->questions->isNotEmpty();
            $assessmentReady = $assessment && $assessment->is_published && $assessmentHasQuestions;
            $workshopInfoComplete = filled($workshop->title)
                && $workshop->start_date
                && $workshop->end_date
                && $workshop->registration_deadline;
            $quizReadyCount = $modules->filter(
                fn ($module) => $workshop->course && $workshop->course->isModuleQuizReady($module)
            )->count();
            $courseReady = $workshop->course && $workshop->course->isPublicationReady();
            $courseMissingItems = $workshop->course?->publicationMissingItems() ?? [];

            $readinessItems = [
                [
                    'label' => 'Workshop information',
                    'status' => $workshopInfoComplete ? 'Complete' : 'Incomplete',
                    'detail' => $workshopInfoComplete ? 'Title and required schedule details are set.' : 'Add the required workshop and schedule details.',
                    'href' => route('trainer.workshops.edit', $workshop),
                    'action' => 'Edit settings',
                ],
                [
                    'label' => 'Course attachment',
                    'status' => $workshop->course ? 'Complete' : 'Incomplete',
                    'detail' => $workshop->course?->title ?? 'No course is attached.',
                    'href' => route('trainer.workshops.edit', $workshop),
                    'action' => 'Edit settings',
                ],
                [
                    'label' => 'Course content and quizzes',
                    'status' => $courseReady ? 'Complete' : 'Incomplete',
                    'detail' => $courseReady
                        ? $modules->count().' module(s) and all course requirements are ready.'
                        : ($courseMissingItems[0] ?? ($modules->count().' module(s); '.$quizReadyCount.' quiz-ready.')),
                    'href' => $workshop->course_id
                        ? route('trainer.courses.show', ['id' => $workshop->course_id, 'workshop_id' => $workshop->id])
                        : route('trainer.workshops.edit', $workshop),
                    'action' => 'Continue course setup',
                ],
                [
                    'label' => 'Classroom package',
                    'status' => ! $pkg || ! filled($pkg->title)
                        ? 'Incomplete'
                        : ($pkg->is_published ? 'Complete' : 'Needs attention'),
                    'detail' => $pkg
                        ? $pkg->materials->count().' material(s); '.($pkg->is_published ? 'available' : 'not available').' to certified teachers.'
                        : 'No classroom package is configured.',
                    'href' => route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package']),
                    'action' => 'Manage package',
                ],
                [
                    'label' => 'Final assessment',
                    'status' => $assessmentReady ? 'Complete' : ($assessmentHasQuestions ? 'Needs attention' : 'Incomplete'),
                    'detail' => $assessmentReady
                        ? $assessment->questions->count().' published question(s).'
                        : ($assessmentHasQuestions ? 'Questions are saved, but the assessment is not published.' : 'No final assessment questions are configured.'),
                    'href' => route('trainer.workshops.assessment.edit', $workshop),
                    'action' => 'Manage assessment',
                ],
            ];
        @endphp

        @if ($activeSection === 'overview')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Workshop Schedule</span>
                            <div class="mt-2 text-base font-bold text-slate-900">
                                {{ $workshop->start_date?->format('M d, Y') ?? 'Date not set' }}
                                <span class="font-medium text-slate-400">to</span>
                                {{ $workshop->end_date?->format('M d, Y') ?? 'Date not set' }}
                            </div>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $scheduleStatus }}</span>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">
                        Registration deadline:
                        {{ $workshop->registration_deadline?->format('M d, Y g:i A') ?? 'Not set' }}
                    </p>
                    <span class="mt-3 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $registrationOpen ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                        {{ $registrationStatus }}
                    </span>
                </div>

                <a href="{{ route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'participants']) }}#participants"
                   class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-emerald-300 hover:bg-emerald-50/30 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Enrolled Teachers</span>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-slate-900">{{ $enrolledTeacherCount }}</span>
                        <span class="text-xs font-medium text-slate-500">confirmed participants</span>
                    </div>
                    <span class="mt-2 inline-flex text-xs font-semibold text-emerald-700">Manage participants →</span>
                </a>

                <a href="{{ route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'course']) }}#course-content"
                   class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-emerald-300 hover:bg-emerald-50/30 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Course Curriculum</span>
                    <div class="mt-2 text-base font-bold text-slate-900">{{ $workshop->course?->title ?? 'No course attached' }}</div>
                    <p class="mt-1 text-xs text-slate-500">{{ $modules->count() }} included module(s)</p>
                    <span class="mt-2 inline-flex text-xs font-semibold text-emerald-700">Manage course modules →</span>
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 {{ $activeSection === 'overview' ? 'lg:grid-cols-3' : 'lg:grid-cols-1' }} gap-8 items-start">

            <div class="{{ $activeSection === 'overview' ? 'lg:col-span-2' : '' }} space-y-6">

                <!-- Course & Modules Section -->
                @if (in_array($activeSection, ['overview', 'course'], true))
                <div id="course-content" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                    <div class="px-6 py-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Attached Course &amp; Modules</h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Curriculum: <span class="font-semibold text-slate-700">{{ $workshop->course?->title ?? 'Unassigned' }}</span>
                                @if ($workshop->course)
                                    <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                        Course {{ ucfirst($workshop->course->status ?? 'draft') }}
                                    </span>
                                @endif
                            </p>
                        </div>
                        @if ($workshop->course)
                            <a href="{{ route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'course']) }}#course-content" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                                Manage Course Modules →
                            </a>
                        @endif
                        @if ($activeSection === 'course' && $workshop->course)
                            <a href="{{ route('trainer.courses.show', ['id' => $workshop->course->id, 'workshop_id' => $workshop->id]) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-800">
                                Open Course Manager
                            </a>
                        @endif
                    </div>

                    @if ($modules->isNotEmpty())
                        <div class="divide-y divide-slate-100">
                            @foreach ($modules as $module)
                                <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/60 transition">
                                    <div class="flex items-center gap-3.5">
                                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ data_get($module, 'pivot.sequence') ?? $module->sequence }}
                                        </span>
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900">{{ $module->title }}</div>
                                            <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($module->description, 80) }}</div>
                                        </div>
                                    </div>
                                    <div>
                                        @if ($workshop->course && $workshop->course->isModuleQuizReady($module))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                                Quiz Ready
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                                Quiz Needs Attention
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-8 text-center text-sm text-slate-500">
                            No modules are assigned to this workshop yet.
                        </div>
                    @endif
                </div>
                @endif

                <!-- Classroom Package -->
                @if ($activeSection === 'overview')
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Classroom Package</h2>
                                <p class="mt-1 text-sm font-semibold text-slate-700">{{ filled($pkg?->title) ? $pkg->title : 'Not configured yet' }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $pkg?->materials->count() ?? 0 }} package material(s) ·
                                    {{ $pkg?->is_published ? 'Available' : 'Not available' }} to certified teachers
                                </p>
                            </div>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $pkg && filled($pkg->title) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $pkg && filled($pkg->title) ? 'Configured' : 'Not configured' }}
                            </span>
                        </div>
                        <a href="{{ route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package']) }}#classroom-package"
                           class="mt-4 inline-flex rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                            Manage Package
                        </a>
                    </div>

                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Participants</h2>
                                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $enrolledTeacherCount }}</p>
                                <p class="text-xs text-slate-500">{{ $registrationStatus }}</p>
                            </div>
                            <a href="{{ route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'participants']) }}#participants"
                               class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                Manage Participants
                            </a>
                        </div>
                        @if ($enrolledTeacherCount === 0)
                            <p class="mt-4 rounded-xl bg-slate-50 px-3.5 py-3 text-xs text-slate-600">
                                No teachers are enrolled yet. Invitations and teacher registration details are managed in Participants.
                            </p>
                        @else
                            <p class="mt-3 text-xs text-slate-500">Teachers who are registered, enrolled, or have completed training.</p>
                        @endif
                    </div>
                @endif

                @if ($activeSection === 'package')
                <div id="classroom-package" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-base font-bold text-slate-900">Classroom Package</h2>
                                @if ($pkg)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        Configured
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                                        Not set up yet
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Teaching toolkit and downloadable guides that certified teachers unlock in <strong>Classroom Package</strong> after completing this workshop.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <form id="classroom-package-form" method="POST" action="{{ route('trainer.workshops.package.save', $workshop) }}" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="package_title" class="block text-xs font-semibold text-slate-700 mb-1">Package Title <span class="text-red-500">*</span></label>
                                    <input id="package_title" type="text" name="title" required maxlength="255"
                                        value="{{ old('title', $pkg?->title ?? $workshop->title . ' — Classroom Package') }}"
                                        class="block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500/20">
                                </div>
                                <div class="flex items-end">
                                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 pb-2.5 cursor-pointer">
                                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $pkg?->is_published ?? true) ? 'checked' : '' }}
                                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                        Available to certified teachers
                                    </label>
                                </div>
                            </div>
                            <div>
                                <label for="package_description" class="block text-xs font-semibold text-slate-700 mb-1">Package Description</label>
                                <textarea id="package_description" name="description" rows="2"
                                    placeholder="Describe the student manuals, activity worksheets, or rubrics included in this package."
                                    class="block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500/20">{{ old('description', $pkg?->description) }}</textarea>
                            </div>
                        </form>

                        <div class="pt-5 border-t border-slate-100 space-y-4">
                            <h3 class="text-sm font-bold text-slate-900">Package Materials ({{ $pkg?->materials->count() ?? 0 }})</h3>

                            @if ($pkg && $pkg->materials->isNotEmpty())
                                <div class="divide-y divide-slate-100 rounded-xl border border-slate-200 bg-slate-50/40">
                                    @foreach ($pkg->materials as $material)
                                        <div class="p-3.5 flex items-center justify-between gap-3">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ $material->title }}</p>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-white border border-slate-200 text-slate-600">
                                                        {{ ucfirst(str_replace('_', ' ', $material->material_type)) }}
                                                    </span>
                                                </div>
                                                @if ($material->original_filename)
                                                    <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ $material->original_filename }}</p>
                                                @endif
                                            </div>
                                            <form method="POST" action="{{ route('trainer.workshops.package.materials.destroy', [$workshop, $material]) }}"
                                                  onsubmit="return confirm('Remove this classroom material?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 shrink-0">Remove</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST" action="{{ route('trainer.workshops.package.materials.store', $workshop) }}" enctype="multipart/form-data"
                                  id="add-classroom-material"
                                  class="rounded-xl border border-dashed border-slate-300 bg-slate-50/60 p-4 space-y-3">
                                @csrf
                                <p class="text-xs font-bold text-slate-700">+ Add Classroom Material to Package</p>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <input type="text" name="title" required maxlength="255" placeholder="Material title (e.g. Drill Worksheet)"
                                            class="block w-full rounded-xl border-slate-300 bg-white text-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                                    </div>
                                    <div>
                                        <select name="material_type" required class="block w-full rounded-xl border-slate-300 bg-white text-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                                            <option value="teacher_guide">Teacher Guide</option>
                                            <option value="student_manual">Student Manual</option>
                                            <option value="classroom_activity">Classroom Activity</option>
                                            <option value="worksheet">Worksheet</option>
                                            <option value="student_assessment">Student Assessment</option>
                                            <option value="answer_key">Answer Key</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div>
                                        <input type="file" name="file" required
                                            class="block w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border file:border-slate-300 file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-700">
                                    </div>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <input type="text" name="description" maxlength="2000" placeholder="Short description (optional)"
                                        class="flex-1 rounded-xl border-slate-300 bg-white text-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                                    <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 transition shrink-0">
                                        Upload Material
                                    </button>
                                </div>
                            </form>
                            <div class="flex justify-end">
                                <button type="submit" form="classroom-package-form" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                                    Save Classroom Package
                                </button>
                            </div>
                            @if (session('success') === 'Classroom material added to package.')
                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        const form = document.getElementById('add-classroom-material');
                                        if (form) {
                                            form.reset();
                                            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                        }
                                    });
                                </script>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Enrolled Teachers Roster -->
                @if ($activeSection === 'participants')
                <div id="participants" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Registered Teachers</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Teachers who registered for this workshop session.</p>
                        </div>
                    </div>

                    <div class="border-b border-slate-100 px-6 py-4">
                        <form method="POST" action="{{ route('trainer.workshops.participants.store', $workshop) }}"
                              class="flex flex-col gap-3 sm:flex-row sm:items-end">
                            @csrf
                            <div class="flex-1">
                                <label for="participant_teacher_id" class="mb-1 block text-xs font-semibold text-slate-700">
                                    Invite an existing teacher
                                </label>
                                <select id="participant_teacher_id" name="teacher_id" required
                                        class="block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500/20"
                                        {{ $availableTeachers->isEmpty() ? 'disabled' : '' }}>
                                    <option value="">
                                        {{ $activeTeacherCount === 0
                                            ? 'No active teacher accounts available'
                                            : ($availableTeachers->isEmpty()
                                                ? 'All active teachers are already invited or enrolled'
                                                : 'Select a teacher') }}
                                    </option>
                                    @foreach ($availableTeachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->name }} — {{ $teacher->email }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit"
                                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-50"
                                    {{ $availableTeachers->isEmpty() ? 'disabled' : '' }}>
                                Invite Teacher
                            </button>
                        </form>
                    </div>

                    @if ($workshop->workshopTeachers->isEmpty())
                        <div class="p-8 text-center">
                            <p class="text-sm font-semibold text-slate-700">No teachers enrolled yet</p>
                            <p class="text-xs text-slate-500 mt-1">
                                @if ($workshop->status === 'draft')
                                    This workshop is currently a Draft. Publish it in Edit Settings so teachers can enroll.
                                @elseif ($activeTeacherCount === 0)
                                    No active teacher accounts are available. Create or activate a teacher account before inviting participants.
                                @elseif ($registrationOpen)
                                    Teachers can register until {{ $workshop->registration_deadline?->format('M d, Y g:i A') ?? 'no deadline has been set' }}.
                                @else
                                    Registration is closed. Existing participant and training records are preserved.
                                @endif
                            </p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                                <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-6 py-3">Teacher</th>
                                        <th class="px-6 py-3">Status</th>
                                        <th class="px-6 py-3">Enrolled Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($workshop->workshopTeachers as $enrollment)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="px-6 py-3.5">
                                                <div class="font-semibold text-slate-900">{{ $enrollment->teacher?->name ?? 'Teacher' }}</div>
                                                <div class="text-xs text-slate-500">{{ $enrollment->teacher?->email }}</div>
                                            </td>
                                            <td class="px-6 py-3.5">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 capitalize">
                                                    {{ $enrollment->status ?? 'enrolled' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-3.5 text-xs text-slate-600">
                                                {{ $enrollment->joined_at?->format('M d, Y') ?? $enrollment->created_at?->format('M d, Y') ?? '—' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                @endif

            </div>

            <!-- Workshop readiness -->
            @if ($activeSection === 'overview')
            <div class="space-y-6">
                <div id="workshop-readiness" class="scroll-mt-24 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                    @php
                        $completedReadinessCount = collect($readinessItems)->where('status', 'Complete')->count();
                        $nextReadinessItem = collect($readinessItems)->first(fn ($item) => $item['status'] !== 'Complete');
                    @endphp
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Continue setup and publish</h3>
                            <p class="mt-1 text-xs leading-5 text-slate-500">
                                Complete each step below. Your next required step is highlighted.
                            </p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ in_array($workshop->status, ['published', 'ongoing'], true) ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ in_array($workshop->status, ['published', 'ongoing'], true) ? 'Published' : ucfirst($workshop->status) }}
                        </span>
                    </div>

                    @if ($nextReadinessItem && ! in_array($workshop->status, ['published', 'ongoing'], true))
                        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-800">Next step · {{ $completedReadinessCount + 1 }} of {{ count($readinessItems) }}</p>
                            <p class="mt-1 text-sm font-bold text-slate-900">{{ $nextReadinessItem['label'] }}</p>
                            <p class="mt-1 text-xs leading-5 text-slate-600">{{ $nextReadinessItem['detail'] }}</p>
                            <a href="{{ $nextReadinessItem['href'] }}" class="mt-3 inline-flex items-center rounded-lg bg-emerald-700 px-3.5 py-2 text-xs font-bold text-white hover:bg-emerald-800">
                                {{ $nextReadinessItem['action'] }} <span class="ml-2" aria-hidden="true">→</span>
                            </a>
                        </div>
                    @elseif (! $nextReadinessItem)
                        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-900">
                            All setup steps are complete. This workshop is ready to publish.
                        </div>
                    @endif

                    <ul class="mt-4 divide-y divide-slate-100">
                        @foreach ($readinessItems as $item)
                            @php
                                $readinessClass = match ($item['status']) {
                                    'Complete' => 'bg-emerald-100 text-emerald-800',
                                    'Needs attention' => 'bg-amber-100 text-amber-800',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <li class="py-3 first:pt-0 last:pb-0">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-800">{{ $item['label'] }}</p>
                                        <p class="mt-0.5 text-xs leading-5 text-slate-500">{{ $item['detail'] }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $readinessClass }}">
                                        {{ $item['status'] }}
                                    </span>
                                </div>
                                @if ($item['status'] !== 'Complete')
                                    <a href="{{ $item['href'] }}" class="mt-1.5 inline-flex text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                                        {{ $item['action'] }} →
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    @if (! in_array($workshop->status, ['published', 'ongoing'], true))
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            @if ($canPublish)
                                <form method="POST" action="{{ route('trainer.workshops.publish', $workshop) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                                        Publish Workshop
                                    </button>
                                </form>
                            @else
                                <button type="button" disabled
                                        class="inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-200 px-4 py-2.5 text-sm font-bold text-slate-500">
                                    Publish Workshop
                                </button>
                                <p class="mt-2 text-center text-xs text-slate-500">
                                    Complete every checklist item above to enable publishing.
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>
</x-layouts.trainer>

