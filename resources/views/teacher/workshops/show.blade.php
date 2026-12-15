<x-dynamic-component component="layouts.teacher">
    <x-slot name="title">{{ $workshop->title }} — B-READY</x-slot>

    <!-- Header Banner (Full Width) -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-6 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                    <a href="{{ route('teacher.workshops.index') }}" class="hover:text-emerald-600 transition font-medium">
                        Workshops
                    </a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold truncate max-w-md">{{ $workshop->title }}</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Workshop Overview</h1>
            </div>
            <div>
                <a href="{{ route('teacher.workshops.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Workshops
                </a>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        @php
            $totalModules = $modulesWithAccess->count();
            $completedModules = $modulesWithAccess->where('is_completed', true)->count();
            $progressPercent = $totalModules > 0 ? round(($completedModules / $totalModules) * 100) : 0;
        @endphp

        <!-- Top Workshop Header Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-block text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-md px-2.5 py-1">
                            Workshop
                        </span>
                        <span class="inline-block text-xs font-semibold text-slate-500">
                            {{ $workshop->course->estimated_duration ?? '4' }} Hours Total
                        </span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="inline-block text-xs font-semibold text-slate-500">
                            {{ $totalModules }} {{ Str::plural('Module', $totalModules) }}
                        </span>
                    </div>

                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        {{ $workshop->title }}
                    </h2>

                    <p class="mt-2 text-sm text-slate-600 leading-relaxed max-w-3xl">
                        {{ $workshop->description ?? 'Disaster Preparedness and Risk Reduction Training.' }}
                    </p>
                </div>

                <!-- Right Metadata & Progress -->
                <div class="w-full lg:w-80 shrink-0 space-y-3">
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 flex items-center gap-3">
                        <div class="h-10 w-10 shrink-0 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-sm border border-emerald-200">
                            {{ substr($workshop->trainer->name ?? 'T', 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Lead Trainer</div>
                            <div class="text-xs font-bold text-slate-800 truncate">{{ $workshop->trainer->name ?? 'DRR Expert' }}</div>
                            @if (! empty($workshop->trainer->email))
                                <div class="text-[11px] text-slate-500 truncate">{{ $workshop->trainer->email }}</div>
                            @endif
                        </div>
                    </div>

                    @if ($isEnrolled && $totalModules > 0)
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5">
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-600 mb-2">
                                <span>Module Progress</span>
                                <span class="font-bold text-slate-900">{{ $completedModules }}/{{ $totalModules }} ({{ $progressPercent }}%)</span>
                            </div>
                            <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-600 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                            </div>
                        </div>
                    @elseif (! $isEnrolled)
                        <form method="POST" action="{{ route('teacher.workshops.register', $workshop) }}">
                            @csrf
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white shadow-xs transition-colors flex items-center justify-center gap-2">
                                Register for Workshop Now &rarr;
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- 2 Column Layout: Modules List (Left) vs Assessment & Classroom Package Gating (Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- Left 2 Cols: Sequential Learning Modules -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Workshop Modules &amp; Sequential Learning</h3>
                        <p class="text-xs text-slate-500">Modules must be completed sequentially to unlock the final assessment.</p>
                    </div>
                    @if ($totalModules > 0)
                        <span class="inline-flex items-center rounded-full bg-slate-100 border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ $completedModules }} / {{ $totalModules }} Completed
                        </span>
                    @endif
                </div>

                @if (! $isEnrolled)
                    <div class="p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="p-2 rounded-xl bg-emerald-600 text-white shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </span>
                            <div>
                                <div class="text-xs font-bold text-emerald-950">Registration Required to Begin</div>
                                <div class="text-[11px] text-emerald-800">Register for this workshop to begin the modules. You will start with Module 1.</div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('teacher.workshops.register', $workshop) }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-colors flex items-center justify-center gap-1.5">
                                <span>Register Now &rarr;</span>
                            </button>
                        </form>
                    </div>
                @endif

                @if ($modulesWithAccess->isEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-xs">
                        No modules currently published for this workshop.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($modulesWithAccess as $item)
                            @php
                                $mod = $item->module;
                            @endphp

                            <div class="rounded-2xl border p-5 transition-all {{ $item->is_unlocked ? 'bg-white border-slate-200/90 shadow-2xs hover:border-emerald-300' : 'bg-slate-50 border-slate-200 opacity-60 cursor-not-allowed' }}">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-start gap-4">
                                        <!-- Sequence Icon Badge -->
                                        <div class="h-10 w-10 shrink-0 rounded-xl flex items-center justify-center font-bold text-sm {{ $item->is_completed ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($item->is_unlocked ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-slate-200 text-slate-500') }}">
                                            @if ($item->is_completed)
                                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            @elseif (! $item->is_unlocked)
                                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                </svg>
                                            @else
                                                {{ $mod->sequence }}
                                            @endif
                                        </div>

                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-slate-400">Module {{ $mod->sequence }}</span>
                                                <span class="text-slate-300">&bull;</span>
                                                <span class="text-xs text-slate-500 font-medium">{{ $mod->estimated_duration ?? '30' }} mins</span>
                                                @if ($mod->is_required)
                                                    <span class="text-[10px] font-semibold text-slate-500 uppercase bg-slate-100 px-1.5 py-0.5 rounded">Required</span>
                                                @endif
                                            </div>

                                            <h4 class="text-base font-bold text-slate-900 mt-1">
                                                {{ $mod->title }}
                                            </h4>

                                            <p class="text-xs text-slate-600 mt-1 line-clamp-2">
                                                {{ $mod->description }}
                                            </p>

                                            <!-- Materials counter -->
                                            <div class="mt-2 flex items-center gap-3 text-xs text-slate-500">
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                    {{ $mod->materials->count() }} Training Resources
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="shrink-0 flex items-center">
                                        @if (! $isEnrolled)
                                            <form method="POST" action="{{ route('teacher.workshops.register', $workshop) }}">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition-colors">
                                                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                    </svg>
                                                    Register to Unlock
                                                </button>
                                            </form>
                                        @elseif ($item->is_completed)
                                            <a href="{{ route('teacher.learning.module', [$workshop, $mod]) }}"
                                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs">
                                                Review Module
                                            </a>
                                        @elseif ($item->is_unlocked)
                                            <a href="{{ route('teacher.learning.module', [$workshop, $mod]) }}"
                                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white transition-colors shadow-xs">
                                                {{ $item->is_in_progress ? 'Continue' : 'Start Module' }} &rarr;
                                            </a>
                                        @else
                                            <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200">
                                                <span>🔒 Locked</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Col: Gating Blocks (Assessment & Classroom Packages) -->
            <div class="space-y-4">
                <!-- 1. Final Examination Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Final Examination</span>
                        @if ($certification)
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                Passed
                            </span>
                        @elseif (! $assessmentPublished)
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-amber-800 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full">
                                Not Published
                            </span>
                        @elseif ($allRequiredCompleted)
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                Unlocked
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-slate-500 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded-full">
                                Locked
                            </span>
                        @endif
                    </div>

                    <h4 class="mt-2 text-base font-bold text-slate-900">
                        {{ $assessment->title ?? 'Workshop Final Examination' }}
                    </h4>
                    <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                        Complete all sequential modules and their quizzes to unlock the Final Examination. Pass the Final Examination ({{ $assessment->passing_score ?? 75 }}% required) to unlock the Classroom Package.
                    </p>

                    <div class="mt-4">
                        @if ($certification)
                            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                                <div class="font-bold">Final Exam Passed &bull; Certified!</div>
                            </div>
                            <a href="{{ route('teacher.assessments.certificate', $workshop) }}" target="_blank"
                               class="mt-3 block w-full text-center py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-2xs transition-colors">
                                View / Print Official Certificate
                            </a>
                        @elseif (! $assessmentPublished)
                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 mb-3">
                                The Final Assessment is not available until the Trainer publishes it.
                            </div>
                        @elseif ($allRequiredCompleted)
                            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 mb-3">
                                <strong>Ready for Final Exam!</strong> All required modules are completed.
                                @if ($latestAttempt)
                                    <div class="mt-1 text-[11px]">Latest Score: {{ number_format($latestAttempt->percentage, 2) }}% ({{ ucfirst($latestAttempt->result) }})</div>
                                @endif
                            </div>
                            <a href="{{ route('teacher.assessments.final', $workshop) }}"
                               class="block w-full text-center py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors">
                                {{ $latestAttempt ? 'Retake Final Examination' : 'Take Final Examination' }} &rarr;
                            </a>
                        @else
                            <div class="p-3 rounded-xl bg-slate-100 border border-slate-200 text-xs text-slate-600 mb-3">
                                Complete all sequential modules on the left to unlock the Final Examination.
                            </div>
                            <button type="button" disabled
                                    class="w-full py-2.5 rounded-xl bg-slate-100 text-slate-400 font-bold text-xs cursor-not-allowed border border-slate-200">
                                🔒 Complete All Modules First
                            </button>
                        @endif
                    </div>
                </div>

                <!-- 2. Classroom Package Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-sky-700 uppercase tracking-wider">Classroom Package</span>
                        @if ($isPackageUnlocked)
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                Unlocked
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs font-bold text-slate-500 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded-full">
                                Locked
                            </span>
                        @endif
                    </div>

                    <h4 class="mt-2 text-base font-bold text-slate-900">Classroom Package</h4>
                    <p class="mt-1 text-xs text-slate-500 leading-relaxed">
                        Physical worksheets, teacher guides, student drills, and assessment rubrics for your classroom.
                    </p>

                    <div class="mt-4">
                        @if ($isPackageUnlocked)
                            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 mb-3">
                                <strong>Classroom Package Unlocked!</strong> You can now download classroom package materials and submit implementation reports.
                            </div>
                            @if ($package)
                                <a href="{{ route('teacher.packages.show', $package) }}"
                                   class="block w-full text-center py-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-2xs transition-colors">
                                    Open Classroom Package
                                </a>
                            @endif
                        @else
                            <div class="p-3 rounded-xl bg-slate-100 border border-slate-200 text-xs text-slate-600 mb-3">
                                Complete and pass the final assessment to unlock all classroom teaching guides and student manuals.
                            </div>
                            <button type="button" disabled 
                                    class="w-full py-2.5 rounded-xl bg-slate-100 text-slate-400 font-bold text-xs cursor-not-allowed border border-slate-200">
                                🔒 Locked Until Certified
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>
