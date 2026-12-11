<x-layouts.admin>
    <x-slot name="title">Workshop Oversight — {{ $workshop->title }}</x-slot>

    <!-- Header Banner -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.workshops.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-700 mb-2">
                    &larr; Back to Workshops Oversight
                </a>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $workshop->title }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $workshop->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                        {{ $workshop->status }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Trainer Facilitator: <strong class="text-slate-800">{{ $workshop->trainer?->name ?? 'Unassigned' }}</strong> &bull; 
                    Course: <strong class="text-slate-800">{{ $workshop->course?->title ?? 'None' }}</strong>
                </p>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">
        <!-- 1. Cohort Description & Schedule (Full Width) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
            <h2 class="text-base sm:text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Cohort Description &amp; Schedule</h2>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $workshop->description ?? 'No detailed workshop description provided.' }}</p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-xs uppercase font-bold text-slate-400">Start Date</span>
                    <p class="text-sm sm:text-base font-bold text-slate-900 mt-1">{{ $workshop->start_date ? $workshop->start_date->format('F d, Y') : 'TBD' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-xs uppercase font-bold text-slate-400">End Date</span>
                    <p class="text-sm sm:text-base font-bold text-slate-900 mt-1">{{ $workshop->end_date ? $workshop->end_date->format('F d, Y') : 'TBD' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-xs uppercase font-bold text-slate-400">Registration Deadline</span>
                    <p class="text-sm sm:text-base font-bold text-slate-900 mt-1">{{ $workshop->registration_deadline ? $workshop->registration_deadline->format('F d, Y') : 'TBD' }}</p>
                </div>
            </div>
        </div>

        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-lg font-bold text-slate-900">Workshop modules and materials</h2>
            @forelse ($workshop->ordered_modules as $module)
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <h3 class="text-sm font-bold text-slate-900">{{ $module->title }}</h3>
                    <ul class="mt-2 space-y-2">
                        @forelse ($module->materials as $material)
                            <li class="flex flex-wrap justify-between gap-2 text-sm text-slate-700">
                                <span>{{ $material->title }}</span>
                                @include('admin.courses.material-link', ['courseId' => $module->course_id])
                            </li>
                        @empty
                            <li class="text-sm text-slate-500">No materials uploaded.</li>
                        @endforelse
                    </ul>
                </div>
            @empty
                <p class="text-sm text-slate-500">No modules assigned to this workshop.</p>
            @endforelse
        </section>

        <!-- 2. Registered Teachers Table (Full Width) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Registered Teachers ({{ $workshop->teachers->count() }})</h2>
                    <p class="text-xs sm:text-sm text-slate-500">Teachers actively registered for this training cohort.</p>
                </div>

                @if (isset($availableTeachers) && $availableTeachers->isNotEmpty())
                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('admin.workshops.register-teacher', $workshop) }}" class="flex items-center gap-2">
                            @csrf
                            <select name="teacher_id" required class="text-xs sm:text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                                <option value="" disabled selected>Select Teacher to Register...</option>
                                @foreach ($availableTeachers as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->email }})</option>
                                @endforeach
                            </select>
                            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-2xs transition cursor-pointer shrink-0">
                                <span>+ Register Teacher</span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-500 uppercase tracking-wider font-bold text-xs">
                            <th class="py-3.5 px-5">Teacher</th>
                            <th class="py-3.5 px-5">Registered At</th>
                            <th class="py-3.5 px-5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($workshop->teachers as $teacher)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <span class="h-9 w-9 rounded-xl bg-emerald-50 text-emerald-700 font-bold flex items-center justify-center text-sm shrink-0 border border-emerald-200">
                                            {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="font-bold text-slate-900 text-sm sm:text-base">{{ $teacher->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $teacher->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-5 text-slate-600 text-sm">
                                    {{ $teacher->pivot->joined_at ? \Carbon\Carbon::parse($teacher->pivot->joined_at)->format('M d, Y') : 'N/A' }}
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase bg-emerald-100 text-emerald-800">
                                        {{ in_array(strtolower($teacher->pivot->status ?? ''), ['registered', 'enrolled']) ? 'Registered' : ucfirst($teacher->pivot->status ?? 'Registered') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-400 text-sm">
                                    No teachers registered for this workshop yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 3. Linked Classroom Package (Moved to BOTTOM, Full Width, Large Font Size) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900">Linked Classroom Package</h3>
                    <p class="text-xs sm:text-sm text-slate-500">Official teaching resources and student handouts for this workshop cohort.</p>
                </div>
                @if ($workshop->classroomPackage)
                    <span class="text-xs sm:text-sm font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-200">
                        {{ $workshop->classroomPackage->materials->count() }} Materials Included
                    </span>
                @endif
            </div>

            @if ($workshop->classroomPackage)
                <div class="space-y-4 pt-1">
                    <div>
                        <h4 class="text-base sm:text-lg font-extrabold text-slate-900">{{ $workshop->classroomPackage->title }}</h4>
                        <p class="text-sm text-slate-600 mt-1 leading-relaxed">{{ $workshop->classroomPackage->description }}</p>
                    </div>

                    <div class="pt-2">
                        <span class="text-xs uppercase font-bold tracking-wider text-slate-400">Classroom Materials &amp; Guides:</span>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mt-2.5">
                            @forelse ($workshop->classroomPackage->materials as $mat)
                                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 hover:bg-slate-100/70 transition">
                                    <span class="h-8 w-8 rounded-lg bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs shrink-0">
                                        📄
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-slate-900 truncate" title="{{ $mat->title }}">{{ $mat->title }}</p>
                                        <p class="text-xs text-slate-500 uppercase font-semibold mt-0.5">{{ $mat->type ?? 'Document' }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400 italic">No individual materials uploaded to this package yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @else
                <p class="text-sm text-slate-400 italic py-2">No classroom package linked to this workshop cohort yet.</p>
            @endif
        </div>
    </div>
</x-layouts.admin>
