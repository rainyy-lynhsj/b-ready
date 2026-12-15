<x-layouts.admin>
    <x-slot name="title">Courses Oversight — Super Admin</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="mb-2 inline-flex items-center text-xs font-semibold text-teal-800 hover:underline">&larr; Back to Dashboard</a>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Courses &amp; Modules Oversight</h1>
                <p class="text-sm text-slate-500 mt-1">Review DRR master curricula, sequence of modules, downloadable materials, and quizzes.</p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
        <div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <a href="{{ route('admin.courses.index') }}"
               class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs transition hover:border-emerald-300">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">All Courses</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $courseStats['total'] }}</p>
            </a>
            <a href="{{ route('admin.courses.index', ['status' => 'published']) }}"
               class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4 shadow-xs transition hover:bg-emerald-50">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Published</p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-800">{{ $courseStats['published'] }}</p>
            </a>
            <a href="{{ route('admin.courses.index', ['status' => 'draft']) }}"
               class="rounded-2xl border border-amber-200 bg-amber-50/60 p-4 shadow-xs transition hover:bg-amber-50">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Draft</p>
                <p class="mt-1 text-2xl font-extrabold text-amber-800">{{ $courseStats['draft'] }}</p>
            </a>
            <a href="{{ route('admin.courses.index', ['status' => 'unpublished']) }}"
               class="rounded-2xl border border-slate-200 bg-slate-50 p-4 shadow-xs transition hover:bg-slate-100">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Unpublished</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-700">{{ $courseStats['unpublished'] }}</p>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.courses.index') }}"
              class="mb-4 flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:flex-row sm:items-center sm:justify-between">
            <label for="course-search" class="relative block w-full sm:max-w-md">
                <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="course-search" name="search" type="search" value="{{ request('search') }}"
                       placeholder="Search course, description, or trainer..."
                       class="w-full rounded-xl border-slate-300 py-2.5 pl-10 pr-3 text-sm shadow-xs focus:border-emerald-500 focus:ring-emerald-500/20">
            </label>
            <div class="flex items-center gap-2">
                <select name="status" aria-label="Filter by course status"
                        class="rounded-xl border-slate-300 py-2.5 text-xs font-semibold text-slate-700 shadow-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                    <option value="">All statuses</option>
                    <option value="published" @selected(request('status') === 'published')>Published</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="unpublished" @selected(request('status') === 'unpublished')>Unpublished</option>
                </select>
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2.5 text-xs font-bold text-white hover:bg-slate-900">Search</button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.courses.index') }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
                @endif
            </div>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-500 uppercase tracking-wider font-bold text-[10px]">
                            <th class="py-3.5 px-4">Course Details</th>
                            <th class="py-3.5 px-4">Author Trainer</th>
                            <th class="py-3.5 px-4">Modules Count</th>
                            <th class="py-3.5 px-4">Active Workshops</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($courses as $c)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4 max-w-md">
                                    <a href="{{ route('admin.courses.show', $c) }}" class="font-bold text-slate-900 hover:text-emerald-700 hover:underline block text-sm">
                                        {{ $c->title }}
                                    </a>
                                    <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $c->description }}</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-semibold text-slate-800 text-xs">{{ $c->trainer?->name ?? 'Unassigned' }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center gap-1 font-bold text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg text-xs">
                                        {{ $c->modules_count }} modules
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-semibold text-slate-700 text-xs">{{ $c->workshops_count }} linked</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $c->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $c->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('admin.courses.show', $c) }}" 
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                    @if (request()->hasAny(['search', 'status']))
                                        No courses match the current search or status filter.
                                    @else
                                        No courses currently authored in the system.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($courses->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
