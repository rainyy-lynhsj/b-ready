<x-dynamic-component component="layouts.teacher">
    <x-slot name="title">Discover Workshops — B-READY</x-slot>

    <!-- Header Banner (Full Width) -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Discover Workshops
                </h1>
                <p class="text-slate-500 text-sm mt-1">
                    Browse published workshops and register for sessions that fit your schedule.
                </p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">

        <!-- Search & Filter Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="w-full sm:w-auto">
                <h2 class="text-base font-bold text-slate-900">Find workshops</h2>
            </div>

            <form method="GET" action="{{ route('teacher.workshops.index') }}" class="w-full sm:w-96 flex items-center gap-2">
                <div class="relative w-full">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search workshops or modules..."
                           class="block w-full rounded-xl border border-slate-300 bg-white pl-9 pr-4 py-2.5 text-xs text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-hidden focus:ring-1 focus:ring-emerald-500">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shrink-0 transition-colors shadow-xs">
                    Search
                </button>
                @if (request('search'))
                    <a href="{{ route('teacher.workshops.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold shrink-0 transition-colors">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <h2 class="text-lg font-bold text-slate-900">Available Workshops</h2>
        @if ($workshops->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-xs">
                <h3 class="text-base font-bold text-slate-900">No published workshops found</h3>
                <p class="mt-1 text-xs text-slate-500 max-w-md mx-auto">
                    {{ request('search') ? 'No workshops or modules matched your search. Try another term.' : 'There are currently no scheduled workshops open for registration.' }}
                </p>
                @if (request('search'))
                    <a href="{{ route('teacher.workshops.index') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                        Reset Search
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 gap-5">
                @foreach ($workshops as $workshop)
                    @php
                        $isEnrolled = in_array($workshop->id, $enrolledWorkshopIds);
                        $deadlinePassed = $workshop->registration_deadline && now()->isAfter($workshop->registration_deadline);
                        $modules = $workshop->ordered_modules;
                        $modulesCount = $modules->count();
                    @endphp

                    <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs transition-all hover:border-emerald-200 hover:shadow-md">
                        <div class="grid grid-cols-1 items-stretch lg:grid-cols-[minmax(300px,1.35fr)_minmax(260px,.9fr)_auto]">
                            <div class="border-b border-slate-100 px-6 py-5 lg:border-b-0 lg:border-r">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                        Workshop
                                    </span>
                                    @if ($isEnrolled)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-bold text-emerald-800">
                                            Registered
                                        </span>
                                    @elseif ($deadlinePassed)
                                        <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-1 text-[11px] font-bold text-rose-800">
                                            Registration Closed
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                                            Open
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-3 text-lg font-extrabold text-slate-950">
                                    <a href="{{ route('teacher.workshops.show', $workshop) }}" class="hover:text-emerald-700 transition-colors">
                                        {{ $workshop->title }}
                                    </a>
                                </h3>
                                <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">
                                    {{ $workshop->description ?? 'Disaster Risk Reduction and Management training for teachers.' }}
                                </p>
                            </div>

                            <div class="border-b border-slate-100 px-6 py-5 lg:border-b-0 lg:border-r">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-1">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Included Modules</p>
                                        @if ($modules->isNotEmpty())
                                            <p class="mt-1 text-sm font-extrabold text-slate-900">{{ $modulesCount }} {{ Str::plural('module', $modulesCount) }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ $modules->take(2)->pluck('title')->join(' · ') }}</p>
                                        @else
                                            <p class="mt-1 text-sm text-slate-500">No modules assigned</p>
                                        @endif
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Schedule</p>
                                            <p class="mt-1 text-xs font-bold text-slate-700">{{ $workshop->start_date?->format('M d') }} - {{ $workshop->end_date?->format('M d, Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Deadline</p>
                                            <p class="mt-1 text-xs font-bold {{ $deadlinePassed ? 'text-rose-600' : 'text-slate-700' }}">{{ $workshop->registration_deadline?->format('M d, Y') ?? 'Rolling' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2 px-6 py-5">
                                <a href="{{ route('teacher.workshops.show', $workshop) }}"
                                   class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                                    View Details
                                </a>
                                @if ($isEnrolled)
                                    <a href="{{ route('teacher.workshops.show', $workshop) }}"
                                       class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-emerald-700 transition-colors shadow-xs">
                                        Open Workshop &rarr;
                                    </a>
                                @elseif ($deadlinePassed)
                                    <button type="button" disabled
                                            class="rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-xs font-bold text-slate-400 cursor-not-allowed">
                                        Registration Closed
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('teacher.workshops.register', $workshop) }}">
                                        @csrf
                                        <button type="submit"
                                                class="rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-emerald-700 transition-colors shadow-xs">
                                            Register
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $workshops->links() }}
            </div>
        @endif

    </div>
</x-dynamic-component>
