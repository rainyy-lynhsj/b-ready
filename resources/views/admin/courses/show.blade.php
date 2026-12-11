<x-layouts.admin>
    <x-slot name="title">Course Oversight — {{ $course->title }}</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.courses.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-700 mb-2">
                    &larr; Back to Courses Oversight
                </a>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $course->title }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $course->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                        {{ $course->status }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">Author Trainer: <strong class="text-slate-800">{{ $course->trainer?->name ?? 'Unassigned' }}</strong> &bull; Created: <strong>{{ $course->created_at ? $course->created_at->format('M d, Y') : 'N/A' }}</strong></p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        <!-- 1. Course Curriculum Overview Card (Full Width) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Course Curriculum Overview</h2>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $course->description ?? 'No detailed description provided.' }}</p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-xs uppercase font-bold text-slate-400">Total Modules</span>
                    <p class="text-lg font-extrabold text-slate-900 mt-0.5">{{ $course->modules->count() }} Learning Units</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-xs uppercase font-bold text-slate-400">Total Materials</span>
                    <p class="text-lg font-extrabold text-slate-900 mt-0.5">{{ $course->modules->sum(fn($m) => $m->materials->count()) }} Files &amp; Resources</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-xs uppercase font-bold text-slate-400">Linked Workshops</span>
                    <p class="text-lg font-extrabold text-slate-900 mt-0.5">{{ $course->workshops->count() }} Cohorts</p>
                </div>
            </div>
        </div>

        <!-- 2. Curriculum Modules & Materials (Full Width) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Curriculum Modules &amp; Materials</h2>
                    <p class="text-xs text-slate-500">Step-by-step learning units, downloadable presentations, and knowledge checks.</p>
                </div>
                <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-200">
                    {{ $course->modules->count() }} Modules
                </span>
            </div>

            @forelse ($course->modules as $module)
                <div class="p-5 rounded-xl border border-slate-200/80 bg-slate-50/50 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded-md text-xs font-extrabold bg-slate-200 text-slate-800">
                                Module {{ $module->sequence }}
                            </span>
                            <h3 class="text-sm sm:text-base font-bold text-slate-900">{{ $module->title }}</h3>
                        </div>
                        <span class="text-xs text-slate-500 font-medium">
                            {{ $module->materials->count() }} Materials &bull; {{ $module->quiz ? 'Quiz Attached' : 'No Quiz' }}
                        </span>
                    </div>

                    @if ($module->description)
                        <p class="text-xs text-slate-600 pl-1">{{ $module->description }}</p>
                    @endif

                    <!-- Materials List -->
                    <div class="space-y-2 pt-2">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Uploaded Learning Materials:</h4>
                        @forelse ($module->materials as $mat)
                            <div class="flex items-center justify-between p-3 rounded-lg bg-white border border-slate-200 text-xs">
                                <div class="flex items-center gap-2.5 min-w-0 pr-2">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase shrink-0 {{ $mat->type === 'video' ? 'bg-sky-100 text-sky-800' : ($mat->type === 'pptx' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $mat->type }}
                                    </span>
                                    <span class="font-semibold text-slate-900 truncate">{{ $mat->title }}</span>
                                </div>
                                @include('admin.courses.material-link', ['material' => $mat, 'courseId' => $course->id])
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic pl-1">No learning materials uploaded for this module.</p>
                        @endforelse
                    </div>

                    <!-- Quiz Section if Available -->
                    @if ($module->quiz)
                        <div class="mt-2 pt-3 border-t border-slate-200/70">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-indigo-700 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $module->quiz->title ?? 'Module Knowledge Check' }}
                                </span>
                                <span class="text-slate-500 text-xs">
                                    Passing Score: <strong>{{ $module->quiz->passing_score ?? 80 }}%</strong> &bull; {{ $module->quiz->questions?->count() ?? 0 }} Questions
                                </span>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-slate-400 text-xs">
                    No modules created for this course curriculum yet.
                </div>
            @endforelse
        </div>

        <!-- 3. Active Workshops Linked (Moved to BOTTOM, Full Width) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Active Workshops Linked</h3>
                    <p class="text-xs text-slate-500">Workshops delivering this curriculum to school teachers.</p>
                </div>
                <span class="text-xs font-bold text-slate-700 bg-slate-100 px-3 py-1 rounded-lg">
                    {{ $course->workshops->count() }} Cohorts
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-1">
                @forelse ($course->workshops as $ws)
                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 space-y-2">
                        <a href="{{ route('admin.workshops.show', $ws) }}" class="font-bold text-sm text-slate-900 hover:text-emerald-700 hover:underline block truncate">
                            {{ $ws->title }}
                        </a>
                        <div class="flex items-center justify-between text-xs text-slate-500 pt-1 border-t border-slate-200/60">
                            <span>{{ $ws->teachers->count() }} registered</span>
                            <span class="capitalize font-bold {{ $ws->status === 'published' ? 'text-emerald-700' : 'text-slate-500' }}">{{ $ws->status }}</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-4 text-center text-slate-400 text-xs italic">
                        No workshop cohorts currently linked to this course.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>
