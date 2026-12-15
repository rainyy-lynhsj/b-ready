<x-dynamic-component component="layouts.teacher">
    <x-slot name="title">{{ $package->title }} — B-READY</x-slot>

    <!-- Header Banner (Full Width) -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-6 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                    <a href="{{ route('teacher.packages.index') }}" class="hover:text-emerald-600 transition font-medium">
                        Classroom Package
                    </a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold truncate max-w-xs">{{ $package->title }}</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Classroom Package</h1>
                <p class="text-xs text-slate-500 mt-1">Workshop: <strong class="text-slate-700">{{ $package->workshop->title }}</strong></p>
            </div>
            <div>
                <a href="{{ route('teacher.packages.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Classroom Package
                </a>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">

        <!-- Repository Overview Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-3xl">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-sky-700 bg-sky-50 border border-sky-100 rounded-md px-2.5 py-1">
                            Classroom Package
                        </span>
                        @if ($isUnlocked)
                            <span class="inline-flex items-center gap-1 text-xs font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-300 px-3 py-1 rounded-full shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                ✓ UNLOCKED
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs font-extrabold text-slate-500 bg-slate-100 border border-slate-200 px-3 py-1 rounded-full">
                                🔒 LOCKED
                            </span>
                        @endif
                    </div>

                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        {{ $package->title }}
                    </h2>

                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        {{ $package->description ?? 'Official classroom package containing comprehensive lesson plans, student manuals, emergency drill sheets, and assessment answer keys.' }}
                    </p>

                    <div class="mt-4 text-xs text-slate-500">
                        Designed by Trainer: <span class="font-bold text-slate-800">{{ $package->trainer->name ?? 'DRR Specialist' }}</span>
                    </div>
                </div>

                <!-- Right Action Block -->
                <div class="lg:w-80 shrink-0 p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Classroom Rollout</span>
                    @if ($isUnlocked)
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Now that you hold accreditation for this workshop, execute your classroom teaching session and log student performance metrics.
                        </p>
                        <a href="{{ route('teacher.implementations.create', ['workshop_id' => $package->workshop_id]) }}"
                           class="block text-center w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors">
                            Log Classroom Implementation &rarr;
                        </a>
                    @else
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pass the workshop final assessment to unlock all materials and enable implementation reporting.
                        </p>
                        <a href="{{ route('teacher.workshops.show', $package->workshop) }}"
                           class="block text-center w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors">
                            Go to Workshop Modules &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if (! $isUnlocked)
            <!-- Locked Gating Banner -->
            <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-6 sm:p-8 text-amber-900 shadow-xs space-y-4">
                <div class="flex items-start gap-4">
                    <div class="p-3 rounded-2xl bg-amber-100 text-amber-800 shrink-0">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Classroom Package Materials are Gated</h3>
                        <p class="text-xs sm:text-sm text-amber-800 mt-1 leading-relaxed">
                            To ensure educational fidelity and disaster safety compliance, classroom package materials and student manuals are unlocked only after you successfully complete all required modules and achieve a passing score on the final assessment.
                        </p>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="{{ route('teacher.workshops.show', $package->workshop) }}" 
                       class="inline-flex items-center gap-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-4 py-2.5 shadow-2xs transition-colors">
                        Go to Workshop Modules
                    </a>
                </div>
            </div>
        @endif

        <!-- Materials List -->
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5 sm:px-8">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Included Classroom Package Assets</h3>
                    <p class="text-xs text-slate-500">Student manuals, facilitator outlines, emergency drills, and grading keys.</p>
                </div>
                <span class="shrink-0 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                    {{ $package->materials->count() }} Assets
                </span>
            </div>

            @if ($package->materials->isEmpty())
                <div class="m-6 rounded-xl border border-dashed border-slate-200 p-8 text-center text-xs text-slate-400">
                    No classroom package materials currently registered.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($package->materials as $mat)
                        @php
                            $label = str_replace('_', ' ', $mat->material_type);
                        @endphp

                        <details class="group px-4 py-2 sm:px-6 {{ ! $isUnlocked ? 'opacity-60' : '' }}">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-xl px-2 py-3 hover:bg-slate-50">
                                <div class="min-w-0">
                                    <span class="inline-block rounded border border-emerald-100 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700">
                                        {{ $label }}
                                    </span>
                                    <h4 class="mt-1 text-sm font-bold text-slate-900">{{ $mat->title }}</h4>
                                    <p class="mt-0.5 truncate text-[11px] text-slate-400">
                                        {{ $mat->original_filename ?? 'Downloadable classroom resource' }}
                                    </p>
                                </div>
                                <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </summary>

                            <div class="pb-4 pl-2 pr-2 sm:pl-12">
                                @if ($mat->description)
                                    <p class="mb-3 text-xs leading-5 text-slate-600">{{ $mat->description }}</p>
                                @endif
                                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                                    <span class="text-[11px] text-slate-400">
                                    {{ $mat->original_filename ?? 'Downloadable PDF / Guide' }}
                                    </span>
                                    @if ($isUnlocked)
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('teacher.packages.material.preview', [$package, $mat]) }}" target="_blank"
                                               class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-50 hover:text-emerald-600">
                                                Preview
                                            </a>
                                            <a href="{{ route('teacher.packages.material.download', [$package, $mat]) }}"
                                               class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white shadow-2xs transition-colors hover:bg-emerald-700">
                                                Download
                                            </a>
                                        </div>
                                    @else
                                        <span class="flex items-center gap-1 text-xs font-bold text-slate-400">Locked</span>
                                    @endif
                                </div>
                            </div>
                        </details>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-dynamic-component>
