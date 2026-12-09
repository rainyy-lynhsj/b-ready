<x-layouts.trainer>
    <x-slot name="title">Workshops — B-READY</x-slot>

    <div class="bready-page-header">
        <div class="flex w-full flex-col justify-between gap-5 px-4 py-7 sm:flex-row sm:items-end sm:px-6 lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Training management</p>
                <h1 class="mt-1.5 text-3xl font-extrabold tracking-tight text-slate-950">Workshops</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Create training sessions, manage participants, and monitor progress.</p>
            </div>
            <a href="{{ route('trainer.workshops.create') }}" class="bready-primary-button shrink-0">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"/>
                </svg>
                Create workshop
            </a>
        </div>
    </div>

    <div class="mt-6 w-full space-y-6 px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800" role="alert">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('workshop'))
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-medium text-rose-800" role="alert">{{ $errors->first('workshop') }}</div>
        @endif

        @if ($workshops->isEmpty())
            <section class="bready-card border-dashed px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/></svg>
                </div>
                <h2 class="mt-5 text-lg font-extrabold text-slate-950">No workshops yet</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">Create a workshop and attach a course to begin participant registration and progress monitoring.</p>
                <a href="{{ route('trainer.workshops.create') }}" class="bready-primary-button mt-5">Create workshop</a>
            </section>
        @else
            @php
                $publishedCount = $workshops->where('status', 'published')->count();
                $draftCount = $workshops->where('status', 'draft')->count();
                $teacherCount = $workshops->sum('workshop_teachers_count');
            @endphp

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-3" aria-label="Workshop summary">
                <div class="bready-stat-card">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-950">{{ $workshops->count() }}</p>
                    <p class="mt-1 text-xs text-slate-500">Workshops created</p>
                </div>
                <div class="bready-stat-card">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Published</p>
                    <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ $publishedCount }}</p>
                    <p class="mt-1 text-xs text-slate-500">Open or ongoing sessions</p>
                </div>
                <div class="bready-stat-card">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Participants</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-950">{{ $teacherCount }}</p>
                    <p class="mt-1 text-xs text-slate-500">Registered teachers</p>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-5 xl:grid-cols-2" aria-label="Workshop list">
                @foreach ($workshops as $workshop)
                    @php
                        [$badgeClass, $dotClass] = match ($workshop->status) {
                            'published' => ['border-emerald-200 bg-emerald-50 text-emerald-800', 'bg-emerald-500'],
                            'ongoing' => ['border-blue-200 bg-blue-50 text-blue-800', 'bg-blue-500'],
                            'completed' => ['border-indigo-200 bg-indigo-50 text-indigo-800', 'bg-indigo-500'],
                            'cancelled' => ['border-rose-200 bg-rose-50 text-rose-800', 'bg-rose-500'],
                            'unpublished' => ['border-slate-200 bg-slate-100 text-slate-700', 'bg-slate-500'],
                            default => ['border-amber-200 bg-amber-50 text-amber-800', 'bg-amber-500'],
                        };
                    @endphp

                    <article class="bready-card bready-card-hover group overflow-hidden">
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-5">
                            <div class="min-w-0">
                                <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $badgeClass }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                                    {{ ucfirst($workshop->status) }}
                                </span>
                                <h2 class="mt-3 truncate text-lg font-extrabold text-slate-950">
                                    <a href="{{ route('trainer.workshops.show', $workshop) }}" class="transition group-hover:text-emerald-700">{{ $workshop->title }}</a>
                                </h2>
                                <p class="mt-1 line-clamp-2 text-sm leading-6 text-slate-500">{{ $workshop->description ?: 'No description provided.' }}</p>
                            </div>
                            <a href="{{ route('trainer.workshops.show', $workshop) }}" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700" aria-label="Open {{ $workshop->title }}">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>

                        <div class="grid grid-cols-2 gap-px bg-slate-100">
                            <div class="bg-white px-5 py-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Course</p>
                                <p class="mt-1 truncate text-sm font-bold text-slate-800">{{ $workshop->course?->title ?? 'Not assigned' }}</p>
                            </div>
                            <div class="bg-white px-5 py-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Participants</p>
                                <p class="mt-1 text-sm font-bold text-slate-800">{{ $workshop->workshop_teachers_count }} teachers</p>
                            </div>
                            <div class="bg-white px-5 py-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Workshop date</p>
                                <p class="mt-1 text-sm font-bold text-slate-800">{{ $workshop->start_date?->format('M d, Y') ?? 'Not set' }}</p>
                            </div>
                            <div class="bg-white px-5 py-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Registration closes</p>
                                <p class="mt-1 text-sm font-bold text-slate-800">{{ $workshop->registration_deadline?->format('M d, Y') ?? 'Not set' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end border-t border-slate-100 px-5 py-3.5">
                            <a href="{{ route('trainer.workshops.show', $workshop) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 transition hover:text-emerald-900">
                                Open workshop <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </section>
        @endif
    </div>
</x-layouts.trainer>