<x-layouts.trainer>
    <x-slot name="title">Create a Course — B-READY</x-slot>

    <x-slot name="header">
        <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
            <div class="min-w-0">
                <nav class="mb-2 flex items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('trainer.courses.index') }}" class="font-medium transition hover:text-emerald-600">
                        Courses
                    </a>
                    <svg class="h-3.5 w-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="font-semibold text-slate-800">Create course</span>
                </nav>

                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Create a course</h2>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Step 1 of 5
                    </span>
                </div>

                <p class="mt-2 max-w-2xl text-sm text-slate-500">
                    Set up the course information first. Learning modules, materials, and quizzes come right after.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('trainer.courses.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit" form="createCourseForm" name="publication_action" value="save"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">
                    Save draft
                </button>

                <button type="submit" form="createCourseForm" name="publication_action" value="publish"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    Publish course
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>
        </div>
    </x-slot>

    @php
        $inputClasses = 'block w-full rounded-xl border-slate-300 py-2.5 px-3.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500/20';
        $labelClasses = 'mb-1.5 block text-sm font-semibold text-slate-800';
        $hintClasses = 'mt-1.5 text-xs leading-relaxed text-slate-500';
    @endphp

    <div class="w-full px-4 pb-12 sm:px-6 lg:px-8">
        <div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-12 xl:gap-8">

            <!-- Main column: form -->
            <div class="lg:col-span-8">
                <form method="POST" action="{{ route('trainer.courses.store') }}" id="createCourseForm"
                      x-data="{
                          mode: '{{ old('parent_id') ? 'sub' : 'new' }}',
                          selectedParentId: '{{ old('parent_id', '') }}',
                          parents: {{ Js::from($mainCourses ?? []) }},
                          selectParent(id) {
                              this.selectedParentId = id;
                              if (!id) return;
                              const p = this.parents.find(item => item.id == id);
                              if (p) {
                                  const nextVer = (parseFloat(p.version || 1.0) + 1.0).toFixed(1);
                                  const cleanTitle = p.title.replace(/\s*\(v[0-9.]+\)$/i, '');
                                  document.getElementById('title').value = cleanTitle + ' (v' + nextVer + ')';
                                  document.getElementById('version').value = nextVer;
                                  document.getElementById('description').value = p.description || '';
                                  document.getElementById('learning_objectives').value = p.learning_objectives || '';
                                  document.getElementById('target_participants').value = p.target_participants || '';
                                  document.getElementById('estimated_duration').value = p.estimated_duration || '';
                                  document.getElementById('estimated_duration_unit').value = 'minutes';
                              }
                          }
                      }">
                    @csrf

                    {{-- Validation errors --}}
                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4">
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-rose-900">Please fix the following before saving:</h3>
                                    <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-rose-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Optional: version from an existing course --}}
                    <details class="group mb-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" {{ old('parent_id') ? 'open' : '' }}>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 transition hover:bg-slate-50/70 [&::-webkit-details-marker]:hidden">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-inset ring-indigo-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900">Start from an existing course</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Optional — branch a new version without changing the original course.</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center gap-2.5">
                                <span class="hidden rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600 sm:inline">Optional</span>
                                <svg class="h-5 w-5 text-slate-400 transition-transform duration-200 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </summary>

                        <div class="space-y-5 border-t border-slate-100 bg-slate-50/50 px-6 py-5">
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="relative flex cursor-pointer flex-col rounded-xl border-2 p-4 transition"
                                       :class="mode === 'new' ? 'border-emerald-500 bg-emerald-50/50 shadow-sm' : 'border-slate-200 bg-white hover:border-slate-300'">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="flex items-center gap-2.5">
                                            <input type="radio" name="course_mode" value="new" x-model="mode"
                                                   @change="selectedParentId = ''; document.getElementById('parent_id').value = '';"
                                                   class="text-emerald-600 focus:ring-emerald-500">
                                            <span class="text-sm font-bold text-slate-900">Brand new course</span>
                                        </span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-600">v1.0</span>
                                    </div>
                                    <p class="mt-2 pl-6 text-xs leading-relaxed text-slate-500">
                                        Start with a blank curriculum for a completely new disaster preparedness subject.
                                    </p>
                                </label>

                                <label class="relative flex cursor-pointer flex-col rounded-xl border-2 p-4 transition"
                                       :class="mode === 'sub' ? 'border-indigo-500 bg-indigo-50/50 shadow-sm' : 'border-slate-200 bg-white hover:border-slate-300'">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="flex items-center gap-2.5">
                                            <input type="radio" name="course_mode" value="sub" x-model="mode"
                                                   class="text-indigo-600 focus:ring-indigo-500">
                                            <span class="text-sm font-bold text-slate-900">New version / revision</span>
                                        </span>
                                        <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-[11px] font-bold text-indigo-700">v2.0+</span>
                                    </div>
                                    <p class="mt-2 pl-6 text-xs leading-relaxed text-slate-500">
                                        Branch from an existing course so the current version stays safe and untouched.
                                    </p>
                                </label>
                            </div>

                            <div x-show="mode === 'sub'" x-transition class="space-y-4 border-t border-slate-200/70 pt-4">
                                <div>
                                    <label for="parent_id" class="{{ $labelClasses }}">
                                        Main course to update <span class="text-rose-500">*</span>
                                    </label>
                                    <select id="parent_id" name="parent_id" x-model="selectedParentId" @change="selectParent($event.target.value)"
                                            class="{{ $inputClasses }}">
                                        <option value="">Choose a main course (e.g. Fire, Earthquake, Typhoon)</option>
                                        @foreach ($mainCourses ?? [] as $parent)
                                            <option value="{{ $parent->id }}">
                                                {{ $parent->title }} (currently v{{ $parent->version ?? '1.0' }} · {{ $parent->modules->count() }} modules)
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="{{ $hintClasses }}">Selecting a main course auto-fills its information so you can release a new version without touching the previous one.</p>
                                </div>

                                <label class="flex items-start gap-2.5 rounded-xl border border-indigo-200/80 bg-indigo-50/70 p-3">
                                    <input type="checkbox" id="copy_modules" name="copy_modules" value="1" checked
                                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-xs font-semibold leading-relaxed text-indigo-950">
                                        Pre-populate all modules, presentation materials, and quizzes from the main course into this new version
                                    </span>
                                </label>
                            </div>
                        </div>
                    </details>

                    <div class="space-y-6">
                        <!-- Section 1: Course essentials -->
                        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                            <div class="flex items-start gap-3 border-b border-slate-100 px-6 py-5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-slate-900">Course essentials</h3>
                                    <p class="mt-0.5 text-xs text-slate-500">The title and summary teachers will see first.</p>
                                </div>
                            </div>

                            <div class="space-y-5 px-6 py-6">
                                <div>
                                    <label for="title" class="{{ $labelClasses }}">
                                        Course title <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="title" name="title" value="{{ old('title') }}"
                                           placeholder="e.g. Disaster Preparedness for Teachers" required
                                           class="{{ $inputClasses }}">
                                    <p class="{{ $hintClasses }}">Keep it clear and specific so teachers know exactly what the course covers.</p>
                                </div>

                                <div>
                                    <label for="description" class="{{ $labelClasses }}">
                                        Course description <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="description" name="description" rows="4" required
                                              placeholder="A structured disaster preparedness training program that helps teachers understand risks and prepare classroom response strategies."
                                              class="{{ $inputClasses }} resize-y">{{ old('description') }}</textarea>
                                    <p class="{{ $hintClasses }}">Summarize the course scope and the key takeaways.</p>
                                </div>
                            </div>
                        </section>

                        <!-- Section 2: Objectives & audience -->
                        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                            <div class="flex items-start gap-3 border-b border-slate-100 px-6 py-5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 ring-1 ring-inset ring-blue-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-slate-900">Objectives &amp; audience</h3>
                                    <p class="mt-0.5 text-xs text-slate-500">Clarify the expected outcomes and who should enroll.</p>
                                </div>
                            </div>

                            <div class="space-y-5 px-6 py-6">
                                <div>
                                    <label for="learning_objectives" class="{{ $labelClasses }}">
                                        Learning objectives <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="learning_objectives" name="learning_objectives" rows="4" required
                                              placeholder="• Understand common disaster risks.
• Identify appropriate preparedness measures.
• Develop classroom preparedness activities.
• Apply disaster preparedness concepts."
                                              class="{{ $inputClasses }} resize-y">{{ old('learning_objectives') }}</textarea>
                                    <p class="{{ $hintClasses }}">List the specific, measurable skills teachers will gain.</p>
                                </div>

                                <div>
                                    <label for="target_participants" class="{{ $labelClasses }}">
                                        Target participants <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="target_participants" name="target_participants" rows="3" required
                                              placeholder="e.g. Elementary and high school teachers, DRRM coordinators"
                                              class="{{ $inputClasses }} resize-y">{{ old('target_participants') }}</textarea>
                                    <p class="{{ $hintClasses }}">Specify which grade levels, positions, or roles will benefit most.</p>
                                </div>
                            </div>
                        </section>

                        <!-- Section 3: Duration -->
                        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                            <div class="flex items-start gap-3 border-b border-slate-100 px-6 py-5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-slate-900">Estimated duration</h3>
                                    <p class="mt-0.5 text-xs text-slate-500">How long an average teacher needs to complete the course.</p>
                                </div>
                            </div>

                            <div class="px-6 py-6">
                                <label for="estimated_duration" class="{{ $labelClasses }}">
                                    Course duration <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex max-w-xs overflow-hidden rounded-xl border border-slate-300 shadow-sm focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20">
                                    <input type="number" id="estimated_duration" name="estimated_duration"
                                           value="{{ old('estimated_duration', 😎 }}" min="1" placeholder="8" required
                                           class="block w-full border-0 py-2.5 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-0">
                                    <select id="estimated_duration_unit" name="estimated_duration_unit" required
                                            class="border-0 border-l border-slate-200 bg-slate-50 px-3 text-sm font-semibold text-slate-700 focus:ring-0">
                                        <option value="hours" {{ old('estimated_duration_unit', 'hours') === 'hours' ? 'selected' : '' }}>Hours</option>
                                        <option value="minutes" {{ old('estimated_duration_unit') === 'minutes' ? 'selected' : '' }}>Minutes</option>
                                    </select>
                                </div>
                                <p class="{{ $hintClasses }}">Courses are stored in minutes; entering hours converts automatically when saved.</p>
                            </div>
                        </section>

                        <!-- Save / publish -->
                        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200/80 bg-white px-6 py-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">Save as draft or publish now</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Drafts stay private. Publishing makes the course available for teacher workshops.</p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-2.5">
                                <button type="submit" name="publication_action" value="save"
                                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-50">
                                    Save draft
                                </button>
                                <button type="submit" name="publication_action" value="publish"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                    Publish course
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" id="version" name="version" value="{{ old('version', '1.0') }}">
                </form>
            </div>

            <!-- Sidebar: progress + tips -->
            <aside class="space-y-6 lg:sticky lg:top-24 lg:col-span-4">
                @include('trainer.courses._creation-steps', ['activeStep' => 1])

                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </span>
                        <h4 class="text-sm font-bold text-slate-900">Trainer tips</h4>
                    </div>

                    <ul class="mt-4 space-y-3 text-xs leading-relaxed text-slate-600">
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Draft courses stay private until you explicitly hit <strong class="font-semibold text-slate-800">Publish</strong>.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Break large disaster topics into bite-sized modules of about 15 minutes each.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Real-world drills and simulation exercises reinforce classroom safety.</span>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.trainer>