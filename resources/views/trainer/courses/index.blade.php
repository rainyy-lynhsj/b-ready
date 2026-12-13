<x-layouts.trainer>
    <x-slot name="title">Trainer Courses — B-READY</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Disaster Preparedness Courses
                </h1>
                <p class="text-slate-500 text-sm mt-1">
                    Create and manage curricula, sequential learning modules, and classroom resources for teachers.
                </p>
            </div>
            <div>
                <a href="{{ route('trainer.courses.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Create New Course
                </a>
            </div>
        </div>
    </div>

    <!-- Courses Content -->
    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($courses->isNotEmpty())
            <div x-data="{ search: '', status: 'all' }" class="space-y-4">
                <div class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:flex-row sm:items-center sm:justify-between">
                    <label for="course-search" class="relative block w-full sm:max-w-md">
                        <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input id="course-search" type="search" x-model="search"
                               placeholder="Search courses by title..."
                               class="w-full rounded-xl border-slate-300 py-2.5 pl-10 pr-3 text-sm shadow-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                    </label>
                    <div class="flex items-center gap-2">
                        <label for="course-status-filter" class="text-xs font-bold text-slate-500">Status</label>
                        <select id="course-status-filter" x-model="status"
                                class="rounded-xl border-slate-300 py-2 text-xs font-semibold text-slate-700 shadow-xs focus:border-emerald-500 focus:ring-emerald-500/20">
                            <option value="all">All courses</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="unpublished">Unpublished</option>
                        </select>
                    </div>
                </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50/80 text-slate-500 uppercase text-xs font-semibold">
                            <tr>
                                <th class="px-6 py-3.5 text-left">Course Details</th>
                                <th class="px-6 py-3.5 text-left">Estimated Duration</th>
                                <th class="px-6 py-3.5 text-left">Modules</th>
                                <th class="px-6 py-3.5 text-left">Publication Status</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($courses as $course)
                                <tr class="course-row hover:bg-slate-50/60 transition"
                                    data-title="{{ Str::lower($course->title) }}"
                                    data-status="{{ $course->status }}"
                                    x-show="(!search.trim() || $el.dataset.title.includes(search.trim().toLowerCase())) && (status === 'all' || status === $el.dataset.status)">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <a href="{{ route('trainer.courses.show', $course->id) }}" class="font-bold text-slate-900 text-base hover:text-emerald-700 hover:underline transition">
                                                {{ $course->title }}
                                            </a>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                v{{ $course->version ?? '1.0' }}
                                            </span>
                                            @if ($course->parent_id)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200" title="Sub-version of {{ $course->parentCourse->title ?? '' }}">
                                                    Sub-Version
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Main Course
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-500 line-clamp-1 mt-1">
                                            {{ Str::limit($course->description, 100) }}
                                        </div>
                                        @if ($course->subVersions->isNotEmpty())
                                            <div class="mt-2 flex items-center gap-1.5 flex-wrap">
                                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sub-Versions:</span>
                                                @foreach ($course->subVersions as $sub)
                                                    <a href="{{ route('trainer.courses.show', $sub->id) }}"
                                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition">
                                                        v{{ $sub->version }} ({{ ucfirst($sub->status) }}) &rarr;
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-slate-700 font-medium">
                                        @if ($course->estimated_duration >= 60 && $course->estimated_duration % 60 === 0)
                                            {{ intdiv($course->estimated_duration, 60) }} hours
                                        @else
                                            {{ $course->estimated_duration }} minutes
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $course->modules->count() }} modules
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($course->status === 'published')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                                Published
                                            </span>
                                        @elseif ($course->status === 'unpublished')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-800">
                                                Unpublished
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                                Draft
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('trainer.courses.show', $course->id) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">
                                                View Modules
                                            </a>
                                            <a href="{{ route('trainer.courses.edit', $course->id) }}" class="text-sm font-semibold text-slate-600 hover:text-slate-800">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('trainer.courses.destroy', $course->id) }}" onsubmit="return confirm('Are you sure you want to delete this course?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-800">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div x-show="!Array.from(document.querySelectorAll('.course-row')).some(row => row.offsetParent !== null)"
                 x-cloak
                 class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-xs">
                <p class="text-sm font-bold text-slate-800">No courses match your search</p>
                <p class="mt-1 text-xs text-slate-500">Try another title or choose a different status.</p>
                <button type="button" @click="search = ''; status = 'all'"
                        class="mt-4 rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                    Clear filters
                </button>
            </div>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-xs">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-slate-100 text-slate-400 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <p class="text-base font-bold text-slate-800">You don't have any courses yet.</p>
                <p class="text-sm text-slate-500 mt-1">Create your first disaster preparedness training course to get started.</p>
            </div>
        @endif
    </div>
</x-layouts.trainer>