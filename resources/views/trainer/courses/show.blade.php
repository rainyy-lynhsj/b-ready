<x-layouts.trainer>
    <x-slot name="title">{{ $course->title }} — B-READY</x-slot>
    @php
        $courseRoute = ['id' => $course->id];
        $moduleCreateRoute = ['courseId' => $course->id];
        if ($workshop) {
            $courseRoute['workshop_id'] = $workshop->id;
            $moduleCreateRoute['workshop_id'] = $workshop->id;
        }
        $canPublishCourse = $course->isPublicationReady();
        $publicationMissingItems = $course->publicationMissingItems();
        if ($course->status === 'published' || $canPublishCourse) {
            $activeCreationStep = 5;
        } elseif ($modules->isEmpty()) {
            $activeCreationStep = 2;
        } elseif ($modules->contains(fn ($m) => $m->materials->isEmpty())) {
            $activeCreationStep = 3;
        } else {
            $activeCreationStep = 4;
        }
    @endphp

    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="min-w-0">
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                    @if ($workshop)
                        <a href="{{ route('trainer.workshops.index') }}" class="hover:text-emerald-600 transition font-medium">Workshops</a>
                        <span>/</span>
                        <a href="{{ route('trainer.workshops.show', $workshop) }}" class="hover:text-emerald-600 transition font-medium">{{ $workshop->title }}</a>
                        <span>/</span>
                        <span class="font-medium">Courses</span>
                    @else
                        <a href="{{ route('trainer.courses.index') }}" class="hover:text-emerald-600 transition font-medium">My Courses</a>
                    @endif
                    <span>/</span>
                    <span class="text-slate-800 font-semibold truncate max-w-md">{{ $course->title }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight truncate">
                        {{ $course->title }}
                    </h1>

                    @if ($course->status === 'published')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                            Published
                        </span>
                    @elseif ($course->status === 'unpublished')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                            Unpublished
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                            Draft
                        </span>
                    @endif

                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                        v{{ $course->version ?? '1.0' }}
                    </span>
                </div>

                <p class="text-sm text-slate-500 mt-1 max-w-3xl">
                    {{ $course->description }}
                </p>
            </div>

            <!-- Course Actions -->
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ $workshop ? route('trainer.workshops.show', $workshop) : route('trainer.courses.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition shadow-sm">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    {{ $workshop ? 'Back to Workshop' : 'Back to Courses' }}
                </a>

                <a href="{{ route('trainer.courses.edit', $courseRoute) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:border-emerald-300 transition shadow-sm">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Course Details
                </a>

                @if (! $workshop && $course->status === 'published')
                    <form method="POST" action="{{ route('trainer.courses.unpublish', $courseRoute) }}"
                          onsubmit="return confirm('Unpublish this course? Teachers will no longer be able to access it.');">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-amber-300 bg-amber-50 text-xs font-semibold text-amber-800 hover:bg-amber-100 transition shadow-sm">
                            Unpublish Course
                        </button>
                    </form>
                @endif

                @if (! $workshop && $course->status !== 'published')
                    <form method="POST" action="{{ route('trainer.courses.destroy', $courseRoute) }}"
                          onsubmit="return confirm('Are you sure you want to delete this course?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center px-3.5 py-2 rounded-xl border border-red-200 bg-white text-xs font-semibold text-red-600 hover:bg-red-50 transition">
                            Delete Course
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-6 mt-6 space-y-6">

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-900 shadow-sm">
                    <p class="font-bold">Please resolve the following:</p>
                    <ul class="mt-1.5 list-disc list-inside text-xs text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-900 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (! $workshop && $course->status === 'published' && $course->workshops->whereIn('status', ['published', 'ongoing'])->isEmpty())
                @php
                    $draftWorkshop = $course->workshops->firstWhere('status', 'draft');
                @endphp
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/90 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-emerald-950">Published course materials are visible to teachers</h3>
                            <p class="text-xs text-emerald-800 mt-0.5">
                                Teachers can register for <strong>{{ $course->title }}</strong> under <strong>Published Courses</strong>. Create a workshop if you need a scheduled cohort.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if ($draftWorkshop)
                            <a href="{{ route('trainer.workshops.show', $draftWorkshop) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 text-xs font-semibold text-white hover:bg-emerald-700 shadow-sm transition">
                                Open Draft Workshop &amp; Publish →
                            </a>
                        @else
                            <a href="{{ route('trainer.workshops.create', ['course_id' => $course->id]) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 text-xs font-semibold text-white hover:bg-emerald-700 shadow-sm transition">
                                Create Workshop for {{ $course->title }} →
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 items-start xl:grid-cols-[minmax(0,1fr)_20rem]">
                <div class="min-w-0 space-y-6">
                    <!-- Course Metadata Summary Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Learning Objectives</p>
                        <p class="mt-1.5 text-sm text-slate-700 whitespace-pre-line leading-relaxed">{{ $course->learning_objectives }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Target Participants</p>
                        <p class="mt-1.5 text-sm text-slate-700 leading-relaxed">{{ $course->target_participants }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Estimated Duration</p>
                        <p class="mt-1 text-2xl font-extrabold text-slate-900">
                            @if ($course->estimated_duration >= 60 && $course->estimated_duration % 60 === 0)
                                {{ intdiv($course->estimated_duration, 60) }} <span class="text-sm font-semibold text-slate-500">hours</span>
                            @else
                                {{ $course->estimated_duration }} <span class="text-sm font-semibold text-slate-500">minutes</span>
                            @endif
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $modules->count() }} {{ Str::plural('module', $modules->count()) }} configured
                        </p>
                    </div>
                </div>
            </div>

            <!-- Modules Section -->
            <div class="space-y-5">
                @if ($course->status === 'published')
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 text-xs text-emerald-950 flex items-start gap-3 shadow-xs">
                        <div class="h-8 w-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-emerald-950">Curriculum is Published &amp; Live for Teachers (Version {{ $course->version ?? '1.0' }})</p>
                            <p class="text-emerald-800 mt-0.5 leading-relaxed">
                                You can update course details, edit modules, attach new materials, or revise module quizzes anytime without unpublishing. Changes are saved immediately.
                            </p>
                        </div>
                    </div>
                @endif

                <div class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-xs sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Course Modules</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Sequential learning units, training materials, and module quizzes.</p>
                    </div>
                    @if ($modules->isNotEmpty())
                        <a href="{{ route('trainer.modules.create', $moduleCreateRoute) }}"
                           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-800 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-100 hover:shadow-md">
                            <span aria-hidden="true" class="text-base">+</span> Add module
                        </a>
                    @endif
                </div>

                @if ($modules->count() > 0)
                    <div class="space-y-6">
                        @foreach ($modules as $module)
                            @php
                                $quizReady = $course->isModuleQuizReady($module);
                                $moduleRoute = ['courseId' => $module->course_id, 'moduleId' => $module->id];
                                if ($workshop) {
                                    $moduleRoute['workshop_id'] = $workshop->id;
                                }
                            @endphp
                            <div id="module-{{ $module->id }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition-all duration-200 hover:border-emerald-200 hover:shadow-md">
                                <!-- Module Card Header -->
                                <div class="p-6 border-b border-slate-100 bg-slate-50/40 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                    <div class="space-y-2">
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            <span class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                Module {{ data_get($module, 'pivot.sequence') ?? $module->sequence }}
                                            </span>
                                            <h3 class="text-xl font-extrabold text-slate-950">
                                                <a href="{{ route('trainer.modules.edit', $moduleRoute) }}" class="hover:text-emerald-700 hover:underline">
                                                {{ $module->title }}
                                                </a>
                                            </h3>
                                            @if ($module->is_required)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                    Required
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                                    Optional
                                                </span>
                                            @endif
                                            <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                                                &bull; {{ $module->estimated_duration }} min
                                            </span>
                                        </div>

                                        <p class="text-sm text-slate-600 leading-relaxed">{{ $module->description }}</p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <a href="{{ route('trainer.modules.edit', $moduleRoute) }}"
                                           class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 transition-all duration-200 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">
                                            Edit
                                        </a>
                                        <form method="POST"
                                              action="{{ route('trainer.modules.destroy', $moduleRoute) }}"
                                              onsubmit="return confirm('Delete this module?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-red-200 bg-white text-xs font-semibold text-red-600 hover:bg-red-50 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="p-6 space-y-6">
                                    <!-- Learning Objectives -->
                                    <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4">
                                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Learning Objectives</p>
                                        <p class="mt-1.5 text-sm text-slate-700 whitespace-pre-line">{{ $module->learning_objectives }}</p>
                                    </div>

                                    <!-- Module Quiz Banner -->
                                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border p-4 {{ $quizReady ? 'border-emerald-200 bg-emerald-50/70' : 'border-amber-200 bg-amber-50/70' }}">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $quizReady ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-bold text-slate-900">Module Quiz</h4>
                                                @if ($quizReady)
                                                    <p class="text-xs font-medium text-emerald-700">
                                                        Published &bull; {{ $module->quiz->questions->count() }} {{ Str::plural('question', $module->quiz->questions->count()) }}
                                                    </p>
                                                @else
                                                    <p class="text-xs font-medium text-amber-800">
                                                        {{ $module->quiz?->questions->isEmpty() ?? true ? 'No quiz questions added yet' : 'Questions need review' }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        <a href="{{ route('trainer.modules.quiz.edit', $moduleRoute) }}"
                                           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold text-white shadow-sm transition {{ $quizReady ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-amber-600 hover:bg-amber-700' }}">
                                            {{ $quizReady ? 'Manage Quiz Questions' : 'Add Quiz Questions' }}
                                        </a>
                                    </div>

                                    <!-- Training Materials -->
                                    <div x-data="{ addMaterial: {{ $module->materials->count() > 0 ? 'false' : 'true' }}, materialType: '' }">
                                        <div class="flex items-center justify-between gap-4 mb-3">
                                            <div>
                                                <h4 class="text-sm font-bold text-slate-900">Training Materials</h4>
                                                <p class="text-xs text-slate-500">Guides, handouts, slides, videos, or reference links for this module.</p>
                                            </div>
                                            @if ($module->materials->count() > 0)
                                                <button type="button"
                                                        @click="addMaterial = !addMaterial"
                                                        class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 transition hover:border-emerald-300 hover:bg-emerald-100">
                                                    <span x-text="addMaterial ? 'Cancel' : '+ Add material'"></span>
                                                </button>
                                            @endif
                                        </div>

                                        @if ($module->materials->count() > 0)
                                            <div x-show="addMaterial" x-cloak
                                                 class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50/30 p-4">
                                                <form method="POST"
                                                      action="{{ route('trainer.materials.store', ['courseId' => $module->course_id, 'moduleId' => $module->id]) }}"
                                                      enctype="multipart/form-data"
                                                      class="grid gap-4 md:grid-cols-2">
                                                    @csrf
                                                    @if ($workshop)
                                                        <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">
                                                    @endif

                                                    <div>
                                                        <label for="material-title-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Material title <span class="text-red-500">*</span></label>
                                                        <input id="material-title-{{ $module->id }}" name="title" type="text" required
                                                               value="{{ old('title') }}"
                                                               placeholder="e.g. Earthquake Preparedness Guide"
                                                               class="w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                    </div>

                                                    <div>
                                                        <label for="material-type-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Material type <span class="text-red-500">*</span></label>
                                                        <select id="material-type-{{ $module->id }}" name="type" x-model="materialType" required
                                                                class="w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                            <option value="">Choose a type</option>
                                                            <option value="pdf">PDF document</option>
                                                            <option value="presentation">Presentation / slides</option>
                                                            <option value="video">Video lesson</option>
                                                            <option value="image">Image / infographic</option>
                                                            <option value="external_resource">External resource link</option>
                                                        </select>
                                                    </div>

                                                    <div class="md:col-span-2">
                                                        <label for="material-description-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Description <span class="font-normal text-slate-400">(optional)</span></label>
                                                        <textarea id="material-description-{{ $module->id }}" name="description" rows="2"
                                                                  placeholder="Briefly describe what learners should review."
                                                                  class="w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
                                                    </div>

                                                    <div x-show="materialType === 'external_resource'" x-cloak class="md:col-span-2">
                                                        <label for="material-url-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">External URL <span class="text-red-500">*</span></label>
                                                        <input id="material-url-{{ $module->id }}" name="external_url" type="url"
                                                               value="{{ old('external_url') }}"
                                                               placeholder="https://..."
                                                               class="w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                    </div>

                                                    <div x-show="materialType !== 'external_resource'" x-cloak class="md:col-span-2">
                                                        <label for="material-file-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Upload file <span class="text-red-500">*</span></label>
                                                        <input id="material-file-{{ $module->id }}" name="file" type="file"
                                                               accept=".pdf,.ppt,.pptx,.mp4,.png,.jpg,.jpeg"
                                                               class="block w-full rounded-lg border border-dashed border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-emerald-100 file:px-3 file:py-2 file:text-xs file:font-bold file:text-emerald-800 hover:border-emerald-400">
                                                        <p class="mt-1.5 text-xs text-slate-500">PDF, PPT/PPTX, MP4, PNG, or JPG. Maximum 50 MB.</p>
                                                    </div>

                                                    <div class="flex justify-end gap-2 md:col-span-2">
                                                        <button type="button" @click="addMaterial = false"
                                                                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Cancel</button>
                                                        <button type="submit"
                                                                class="rounded-lg bg-emerald-700 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-800">Save material</button>
                                                    </div>
                                                </form>
                                            </div>
                                        @endif

                                        @if ($module->materials->count() > 0)
                                            <div class="divide-y divide-slate-100 rounded-xl border border-slate-200 bg-white">
                                                @foreach ($module->materials as $material)
                                                    @php
                                                        $materialRoute = $moduleRoute;
                                                        $materialRoute['materialId'] = $material->id;
                                                    @endphp
                                                    <div class="flex flex-col gap-4 p-5 text-sm transition-colors hover:bg-slate-50/70 lg:flex-row lg:items-start lg:justify-between">
                                                        <div class="min-w-0 flex-1">
                                                            <div class="flex flex-wrap items-start gap-2">
                                                                <p class="text-base font-bold leading-6 text-slate-900">{{ $material->title }}</p>
                                                                <span class="inline-flex shrink-0 items-center rounded-md border border-slate-200 bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600">
                                                                    {{ ucfirst(str_replace('_', ' ', $material->type)) }}
                                                                </span>
                                                            </div>
                                                            @if ($material->description)
                                                                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $material->description }}</p>
                                                            @else
                                                                <p class="mt-2 text-sm italic text-slate-400">No description provided.</p>
                                                            @endif

                                                            <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                                                                @if ($material->external_url)
                                                                    <div class="min-w-0 sm:col-span-2">
                                                                        <dt class="font-semibold text-slate-500">External URL</dt>
                                                                        <dd class="mt-0.5 break-all text-slate-700">{{ $material->external_url }}</dd>
                                                                    </div>
                                                                @elseif ($material->file_path)
                                                                    <div class="min-w-0 sm:col-span-2">
                                                                        <dt class="font-semibold text-slate-500">Uploaded file</dt>
                                                                        <dd class="mt-0.5 break-all text-slate-700">{{ basename($material->file_path) }}</dd>
                                                                    </div>
                                                                @else
                                                                    <div class="sm:col-span-2">
                                                                        <dt class="font-semibold text-slate-500">Source</dt>
                                                                        <dd class="mt-0.5 text-slate-700">No file or external link was added.</dd>
                                                                    </div>
                                                                @endif
                                                                @if ($material->created_at)
                                                                    <div>
                                                                        <dt class="font-semibold text-slate-500">Added</dt>
                                                                        <dd class="mt-0.5 text-slate-700">{{ $material->created_at->format('M d, Y') }}</dd>
                                                                    </div>
                                                                @endif
                                                            </dl>

                                                                @if ($material->file_path && in_array($material->type, ['pdf', 'presentation'], true))
                                                                    <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                                                        <div class="flex items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-2.5">
                                                                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">
                                                                                {{ $material->type === 'presentation' ? 'Presentation Preview' : 'PDF Preview' }}
                                                                            </span>
                                                                            <a href="{{ route('trainer.materials.view', $materialRoute) }}"
                                                                               target="_blank"
                                                                               rel="noopener noreferrer"
                                                                               class="text-xs font-bold text-emerald-700 hover:text-emerald-900">
                                                                                Open full screen
                                                                            </a>
                                                                        </div>
                                                                        <iframe
                                                                            src="{{ route('trainer.materials.view', $materialRoute) }}"
                                                                            title="{{ $material->title }}"
                                                                            loading="lazy"
                                                                            class="h-[32rem] w-full border-0 bg-white"
                                                                        ></iframe>
                                                                    </div>
                                                                @endif
                                                        </div>

                                                        <div class="flex flex-wrap items-center gap-3 shrink-0 lg:justify-end">
                                                            @if ($material->external_url)
                                                                <a href="{{ $material->external_url }}" target="_blank"
                                                                   class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                                                                    Open Link
                                                                </a>
                                                            @elseif ($material->file_path)
                                                                <a href="{{ route('trainer.materials.view', $materialRoute) }}" target="_blank" rel="noopener noreferrer"
                                                                   class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                                                                    View File
                                                                </a>
                                                                <a href="{{ route('trainer.materials.download', $materialRoute) }}"
                                                                   class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                                                                    Download
                                                                </a>
                                                            @endif

                                                            <a href="{{ route('trainer.materials.edit', $materialRoute) }}"
                                                               class="text-sm font-semibold text-slate-700 hover:text-slate-900">
                                                                Edit
                                                            </a>

                                                            <form method="POST"
                                                                  action="{{ route('trainer.materials.destroy', $materialRoute) }}"
                                                                  onsubmit="return confirm('Delete this training material?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-sm font-semibold text-red-700 hover:text-red-900">
                                                                    Delete
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="overflow-hidden rounded-2xl border border-emerald-200 bg-white">
                                                <form method="POST"
                                                      action="{{ route('trainer.materials.store', ['courseId' => $module->course_id, 'moduleId' => $module->id]) }}"
                                                      enctype="multipart/form-data"
                                                      class="divide-y divide-slate-100">
                                                    @csrf
                                                    @if ($workshop)
                                                        <input type="hidden" name="workshop_id" value="{{ $workshop->id }}">
                                                    @endif

                                                    <div class="bg-slate-50/70 px-5 py-4">
                                                        <div class="flex items-center gap-3">
                                                            <span class="grid h-7 w-7 place-items-center rounded-full bg-emerald-700 text-xs font-bold text-white">1</span>
                                                            <div>
                                                                <h5 class="text-sm font-bold text-slate-900">Material details</h5>
                                                                <p class="text-xs text-slate-500">Give the resource a name and choose its format.</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="grid gap-4 p-5 md:grid-cols-2">
                                                        <div>
                                                            <label for="first-material-title-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Material title <span class="text-red-500">*</span></label>
                                                            <input id="first-material-title-{{ $module->id }}" name="title" type="text" required
                                                                   value="{{ old('title') }}"
                                                                   placeholder="e.g. Earthquake Preparedness Guide"
                                                                   class="w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                        </div>

                                                        <div>
                                                            <label for="first-material-type-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Material type <span class="text-red-500">*</span></label>
                                                            <select id="first-material-type-{{ $module->id }}" name="type" x-model="materialType" required
                                                                    class="w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                                <option value="">Choose a format</option>
                                                                <option value="pdf">PDF document</option>
                                                                <option value="presentation">Presentation / slides</option>
                                                                <option value="video">Video lesson</option>
                                                                <option value="image">Image / infographic</option>
                                                                <option value="external_resource">External resource link</option>
                                                            </select>
                                                        </div>

                                                        <div class="md:col-span-2">
                                                            <label for="first-material-description-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Description <span class="font-normal text-slate-400">(optional)</span></label>
                                                            <textarea id="first-material-description-{{ $module->id }}" name="description" rows="2"
                                                                      placeholder="Briefly describe what learners should review."
                                                                      class="w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description') }}</textarea>
                                                        </div>
                                                    </div>

                                                    <div class="bg-slate-50/70 px-5 py-4">
                                                        <div class="flex items-center gap-3">
                                                            <span class="grid h-7 w-7 place-items-center rounded-full bg-emerald-700 text-xs font-bold text-white">2</span>
                                                            <div>
                                                                <h5 class="text-sm font-bold text-slate-900">Add the content source</h5>
                                                                <p class="text-xs text-slate-500">Upload a file or paste an external link below.</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="p-5">
                                                        <div x-show="materialType === 'external_resource'" x-cloak>
                                                            <label for="first-material-url-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">External URL <span class="text-red-500">*</span></label>
                                                            <input id="first-material-url-{{ $module->id }}" name="external_url" type="url"
                                                                   value="{{ old('external_url') }}"
                                                                   placeholder="https://example.com/resource"
                                                                   class="w-full rounded-lg border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                            <p class="mt-1.5 text-xs text-slate-500">YouTube videos, Google Drive files, and other public resource links are supported.</p>
                                                        </div>

                                                        <div x-show="materialType !== 'external_resource'" x-cloak>
                                                            <label for="first-material-file-{{ $module->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Upload file <span class="text-red-500">*</span></label>
                                                            <div class="flex items-center gap-3 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-5">
                                                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-700">
                                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                                </span>
                                                                <div class="min-w-0 flex-1">
                                                                    <input id="first-material-file-{{ $module->id }}" name="file" type="file"
                                                                           accept=".pdf,.ppt,.pptx,.mp4,.png,.jpg,.jpeg"
                                                                           class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-700 file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-emerald-800">
                                                                    <p class="mt-2 text-xs text-slate-500">PDF, PPT/PPTX, MP4, PNG, or JPG · Maximum 50 MB</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="flex items-center justify-between gap-4 bg-slate-50/70 px-5 py-4">
                                                        <p class="text-xs text-slate-500"><span class="font-bold text-slate-700">*</span> Required information</p>
                                                        <button type="submit"
                                                                class="inline-flex items-center rounded-lg bg-emerald-700 px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-800">
                                                            Save material
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="min-h-72 rounded-2xl border-2 border-dashed border-emerald-200 bg-white px-6 py-16 text-center shadow-xs sm:px-10">
                        <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl border border-emerald-100 bg-emerald-50 text-emerald-600 shadow-sm">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">No modules yet</h3>
                        <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-500">
                            Start building this course by adding your first module, uploading materials, and publishing its module quiz.
                        </p>
                        <a href="{{ route('trainer.modules.create', $moduleCreateRoute) }}"
                           class="mt-6 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-md">
                            + Add Your First Module
                        </a>
                    </div>
                @endif
                @if (! $workshop && $course->status !== 'published' && $modules->isNotEmpty())
                    <div class="border-t border-slate-200 pt-5">
                        @if ($canPublishCourse)
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Course is complete</p>
                                    <p class="mt-1 text-sm text-slate-600">All modules, training materials, and quiz questions are ready.</p>
                                </div>
                                <form method="POST" action="{{ route('trainer.courses.publish', $courseRoute) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                        Publish course
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                                <div class="flex items-start gap-3">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-800">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-amber-950">Complete the remaining items before publishing</p>
                                        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-amber-900">
                                            @foreach ($publicationMissingItems as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" disabled
                                                class="mt-4 inline-flex cursor-not-allowed items-center gap-2 rounded-xl bg-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600">
                                            Publish course
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
                </div>

                <!-- Right Sidebar: Course Creation Steps -->
                <div class="space-y-6 lg:sticky lg:top-24">
                    @include('trainer.courses._creation-steps', ['activeStep' => $activeCreationStep, 'course' => $course])
                </div>
            </div>

    </div>
</x-layouts.trainer>
