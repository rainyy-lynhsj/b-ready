<x-layouts.trainer>
    <x-slot name="title">Workshops — B-READY</x-slot>

    <div class="bready-page-header">
        <div class="flex w-full flex-col justify-between gap-5 px-4 py-7 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Training management</p>
                <h1 class="mt-1.5 text-3xl font-extrabold tracking-tight text-slate-950">Workshops</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Create training sessions, manage participants, and monitor progress.</p>
            </div>
            <a href="{{ route('trainer.workshops.create') }}" class="bready-primary-button w-full shrink-0 sm:w-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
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

            <div x-data="{ search: '', status: 'all' }" class="space-y-5">
                <div class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:flex-row sm:items-center sm:justify-between">
                    <label for="workshop-search" class="relative block w-full sm:max-w-md">
                        <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input id="workshop-search" type="search" x-model="search"
                               placeholder="Search workshops..."
                               class="w-full rounded-xl border-slate-300 py-2.5 pl-10 pr-3 text-sm shadow-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                    </label>
                    <div class="flex items-center gap-2">
                        <label for="workshop-status-filter" class="text-xs font-bold text-slate-500">Status</label>
                        <select id="workshop-status-filter" x-model="status"
                                class="rounded-xl border-slate-300 py-2 text-xs font-semibold text-slate-700 shadow-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                            <option value="all">All statuses</option>
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="unpublished">Unpublished</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs" aria-label="Workshop list">
                <div class="hidden grid-cols-[minmax(260px,1.5fr)_1fr_1fr_1fr_auto] gap-4 border-b border-slate-200 bg-slate-50/80 px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 md:grid">
                    <span>Workshop Details</span>
                    <span>Course</span>
                    <span>Schedule</span>
                    <span>Participants</span>
                    <span class="text-right">Actions</span>
                </div>
                <div class="divide-y divide-slate-100">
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

                    <article class="group grid grid-cols-1 items-center gap-4 px-5 py-5 transition hover:bg-slate-50/60 md:grid-cols-[minmax(260px,1.5fr)_1fr_1fr_1fr_auto] md:px-6 workshop-card"
                             data-title="{{ Str::lower($workshop->title) }}"
                             data-description="{{ Str::lower($workshop->description ?? '') }}"
                             data-course="{{ Str::lower($workshop->course?->title ?? '') }}"
                             data-status="{{ $workshop->status }}"
                             x-show="(!search.trim() || ($el.dataset.title.includes(search.trim().toLowerCase()) || $el.dataset.description.includes(search.trim().toLowerCase()) || $el.dataset.course.includes(search.trim().toLowerCase()))) && (status === 'all' || status === $el.dataset.status)">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="truncate text-base font-extrabold text-slate-950">
                                    <a href="{{ route('trainer.workshops.show', $workshop) }}" class="transition group-hover:text-emerald-700">{{ $workshop->title }}</a>
                                </h2>
                                @if ($workshop->description)
                                    <span class="truncate text-xs text-slate-500">{{ Str::limit($workshop->description, 55) }}</span>
                                @else
                                    <span class="text-xs text-slate-400">No description</span>
                                @endif
                            </div>
                            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $badgeClass }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                                {{ ucfirst($workshop->status) }}
                            </span>
                        </div>

                        <p class="truncate text-sm font-bold text-slate-800">{{ $workshop->course?->title ?? 'Not assigned' }}</p>

                        <div class="text-sm text-slate-700">
                            <p class="font-bold">{{ $workshop->start_date?->format('M d, Y') ?? 'Not set' }}</p>
                            <p class="mt-1 text-xs text-slate-500">Closes {{ $workshop->registration_deadline?->format('M d, Y') ?? 'Not set' }}</p>
                        </div>

                        <p class="text-sm font-bold text-slate-800">{{ $workshop->workshop_teachers_count }} teachers</p>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('trainer.workshops.show', $workshop) }}" class="text-sm font-bold text-emerald-700 transition hover:text-emerald-900">
                                Open Workshop
                            </a>
                        </div>
                    </article>
                @endforeach
                </div>
            </section>
            <div x-show="!Array.from(document.querySelectorAll('.workshop-card')).some(card => card.offsetParent !== null)"
                 x-cloak
                 class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-xs">
                <p class="text-sm font-bold text-slate-800">No workshops match your search</p>
                <p class="mt-1 text-xs text-slate-500">Try another workshop title, course, or status.</p>
                <button type="button" @click="search = ''; status = 'all'"
                        class="mt-4 rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                    Clear filters
                </button>
            </div>
            </div>
        @endif
    </div>
</x-layouts.trainer>