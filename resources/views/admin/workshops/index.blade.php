<x-layouts.admin>
    <x-slot name="title">Workshops Oversight — Super Admin</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="mb-2 inline-flex items-center text-xs font-semibold text-teal-800 hover:underline">&larr; Back to Dashboard</a>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Platform Workshops Governance</h1>
                <p class="text-sm text-slate-500 mt-1">Audit training cohorts, registered teachers, and linked classroom packages across all trainers.</p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
        <div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-5">
            <a href="{{ route('admin.workshops.index') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs transition hover:border-emerald-300">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">All Workshops</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $workshopStats['total'] }}</p>
            </a>
            <a href="{{ route('admin.workshops.index', ['status' => 'published']) }}" class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4 shadow-xs transition hover:bg-emerald-50">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Published</p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-800">{{ $workshopStats['published'] }}</p>
            </a>
            <a href="{{ route('admin.workshops.index', ['status' => 'ongoing']) }}" class="rounded-2xl border border-sky-200 bg-sky-50/60 p-4 shadow-xs transition hover:bg-sky-50">
                <p class="text-[10px] font-bold uppercase tracking-wider text-sky-700">Ongoing</p>
                <p class="mt-1 text-2xl font-extrabold text-sky-800">{{ $workshopStats['ongoing'] }}</p>
            </a>
            <a href="{{ route('admin.workshops.index', ['status' => 'draft']) }}" class="rounded-2xl border border-amber-200 bg-amber-50/60 p-4 shadow-xs transition hover:bg-amber-50">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Draft</p>
                <p class="mt-1 text-2xl font-extrabold text-amber-800">{{ $workshopStats['draft'] }}</p>
            </a>
            <a href="{{ route('admin.workshops.index') }}" class="rounded-2xl border border-slate-200 bg-slate-50 p-4 shadow-xs transition hover:bg-slate-100">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Registrations</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-700">{{ $workshopStats['registered'] }}</p>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.workshops.index') }}"
              class="mb-4 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:flex-row sm:items-center sm:justify-between">
            <label for="workshop-search" class="relative block w-full sm:max-w-md">
                <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="workshop-search" name="search" type="search" value="{{ request('search') }}"
                       placeholder="Search workshop, course, or trainer..."
                       class="w-full rounded-xl border-slate-300 py-2.5 pl-10 pr-3 text-sm shadow-xs focus:border-emerald-500 focus:ring-emerald-500/20">
            </label>
            <div class="flex items-center gap-2">
                <select name="status" aria-label="Filter by workshop status"
                        class="rounded-xl border-slate-300 py-2.5 text-xs font-semibold text-slate-700 shadow-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                    <option value="">All statuses</option>
                    @foreach (['published', 'draft', 'ongoing', 'unpublished', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2.5 text-xs font-bold text-white hover:bg-slate-900">Search</button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.workshops.index') }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-500 uppercase tracking-wider font-bold text-[10px]">
                            <th class="py-3.5 px-4">Workshop Title</th>
                            <th class="py-3.5 px-4">Facilitating Trainer</th>
                            <th class="py-3.5 px-4">Registered Teachers</th>
                            <th class="py-3.5 px-4">Timeline</th>
                            <th class="py-3.5 px-4">Classroom Kit</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($workshops as $ws)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4 max-w-xs">
                                    <a href="{{ route('admin.workshops.show', $ws) }}" class="font-bold text-slate-900 hover:text-emerald-700 hover:underline line-clamp-1">
                                        {{ $ws->title }}
                                    </a>
                                    @if ($ws->course_id)
                                        <a href="{{ route('admin.courses.show', $ws->course_id) }}" class="text-[11px] text-slate-500 hover:text-emerald-600 hover:underline line-clamp-1 mt-0.5 inline-block">
                                            {{ $ws->course?->title ?? 'View linked course' }}
                                        </a>
                                    @else
                                        <p class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">No course linked</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="h-6 w-6 rounded-lg bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-[10px]">
                                            {{ strtoupper(substr($ws->trainer?->name ?? 'T', 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-slate-800">{{ $ws->trainer?->name ?? 'Unassigned' }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center gap-1 font-bold text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        {{ $ws->teachers_count }} teachers
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-[11px] text-slate-500">
                                    {{ $ws->start_date ? $ws->start_date->format('M d') : 'TBD' }} &mdash; {{ $ws->end_date ? $ws->end_date->format('M d, Y') : 'TBD' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($ws->classroomPackage)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                            Kit Ready
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-[11px]">No package</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $ws->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $ws->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('admin.workshops.show', $ws) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                                    @if (request()->hasAny(['search', 'status']))
                                        No workshops match the current search or status filter.
                                    @else
                                        No workshops recorded in the platform yet.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($workshops->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $workshops->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
