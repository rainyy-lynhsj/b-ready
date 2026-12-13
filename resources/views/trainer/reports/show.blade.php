<x-layouts.trainer>
    <x-slot name="title">{{ $title }} — B-READY</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-6 sm:px-6 lg:px-6">
            <a href="{{ route('trainer.reports') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-800 hover:text-emerald-900">&larr; All trainer reports</a>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $title }}</h1>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-6 mt-6 space-y-6">
        <form method="GET" class="grid gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs {{ $type === 'progress' ? 'sm:grid-cols-2' : 'sm:grid-cols-2 xl:grid-cols-4' }}" aria-label="Filter report">
            <div>
                <label for="report-workshop" class="mb-1 block text-sm font-semibold text-slate-700">Workshop</label>
                <select id="report-workshop" name="workshop_id" class="w-full rounded-xl border-slate-300 text-sm transition-all duration-200 hover:border-emerald-300 focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All workshops</option>
                    @foreach ($workshops as $workshop)
                        <option value="{{ $workshop->id }}" @selected(request('workshop_id') == $workshop->id)>{{ $workshop->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="report-teacher" class="mb-1 block text-sm font-semibold text-slate-700">Teacher</label>
                <select id="report-teacher" name="teacher_id" class="w-full rounded-xl border-slate-300 text-sm transition-all duration-200 hover:border-emerald-300 focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All teachers</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(request('teacher_id') == $teacher->id)>{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            @unless ($type === 'progress')
                <div>
                    <label for="report-from" class="mb-1 block text-sm font-semibold text-slate-700">From date</label>
                    <input id="report-from" type="date" name="from" value="{{ request('from') }}" class="w-full rounded-xl border-slate-300 text-sm transition-all duration-200 hover:border-emerald-300 focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div>
                    <label for="report-to" class="mb-1 block text-sm font-semibold text-slate-700">To date</label>
                    <input id="report-to" type="date" name="to" value="{{ request('to') }}" class="w-full rounded-xl border-slate-300 text-sm transition-all duration-200 hover:border-emerald-300 focus:border-emerald-500 focus:ring-emerald-500">
                </div>
            @endunless
            <div class="flex flex-wrap items-center justify-end gap-4 border-t border-slate-100 pt-3 sm:col-span-full">
                @if (request()->anyFilled(['workshop_id', 'teacher_id', 'from', 'to']))
                    <a href="{{ route('trainer.reports.show', $type) }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition-all duration-200 hover:bg-slate-100 hover:text-emerald-800">Clear filters</a>
                @endif
                <button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">Apply filters</button>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white">
            @if ($rows->isEmpty())
                <div class="p-8 text-center text-sm text-slate-600">
                    {{ request()->anyFilled(['workshop_id', 'teacher_id', 'from', 'to']) ? 'No records match these filters.' : 'No records for this report yet.' }}
                </div>
            @else
                <p class="border-b border-slate-100 px-5 py-3 text-sm font-semibold text-slate-700">{{ $rows->count() }} {{ Str::plural('record', $rows->count()) }}</p>
                <div class="overflow-x-auto [&_tbody_tr]:transition-colors [&_tbody_tr]:duration-150 [&_tbody_tr]:hover:bg-emerald-50/60">
                    @if ($type === 'progress')
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Completed</th><th class="px-5 py-3 text-left">Remaining</th><th class="px-5 py-3 text-left">Progress</th><th class="px-5 py-3 text-left">Status</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ $row->completed }}</td><td class="px-5 py-4">{{ $row->remaining }}</td><td class="px-5 py-4">{{ $row->percentage }}%</td><td class="px-5 py-4">{{ $row->status }}</td></tr>@endforeach</tbody>
                        </table>
                    @elseif ($type === 'assessments')
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Attempt</th><th class="px-5 py-3 text-left">Score</th><th class="px-5 py-3 text-left">Result</th><th class="px-5 py-3 text-left">Date</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ $row->attempt_number }}</td><td class="px-5 py-4">{{ $row->percentage }}%</td><td class="px-5 py-4">{{ ucfirst($row->result) }}</td><td class="px-5 py-4">{{ $row->submitted_at?->format('M d, Y') }}</td></tr>@endforeach</tbody>
                        </table>
                    @elseif (in_array($type, ['completion', 'certifications']))
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Status</th><th class="px-5 py-3 text-left">Certificate</th><th class="px-5 py-3 text-left">Date</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ ucfirst($row->status) }}</td><td class="px-5 py-4">{{ $row->certificate_number }}</td><td class="px-5 py-4">{{ $row->certified_at?->format('M d, Y') }}</td></tr>@endforeach</tbody>
                        </table>
                    @elseif ($type === 'classroom')
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Date</th><th class="px-5 py-3 text-left">Status</th><th class="px-5 py-3 text-left">Students Reached</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ $row->implementation_date->format('M d, Y') }}</td><td class="px-5 py-4">{{ ucfirst($row->status) }}</td><td class="px-5 py-4">{{ $row->students_participated }}</td></tr>@endforeach</tbody>
                        </table>
                    @elseif ($type === 'student-outcomes')
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Student</th><th class="px-5 py-3 text-left">Score</th><th class="px-5 py-3 text-left">Percentage</th><th class="px-5 py-3 text-left">Result</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->classroomImplementation->teacher?->name }}</td><td class="px-5 py-4">{{ $row->classroomImplementation->workshop?->title }}</td><td class="px-5 py-4">{{ $row->student_identifier }}</td><td class="px-5 py-4">{{ $row->score }} / {{ $row->total_questions }}</td><td class="px-5 py-4">{{ $row->percentage }}%</td><td class="px-5 py-4">{{ ucfirst($row->result) }}</td></tr>@endforeach</tbody>
                        </table>
                    @else
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-5 py-3 text-left">Teacher</th><th class="px-5 py-3 text-left">Workshop</th><th class="px-5 py-3 text-left">Status</th><th class="px-5 py-3 text-left">Enrollment Date</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">@foreach ($rows as $row)<tr><td class="px-5 py-4 font-semibold">{{ $row->teacher?->name }}</td><td class="px-5 py-4">{{ $row->workshop?->title }}</td><td class="px-5 py-4">{{ ucfirst($row->status) }}</td><td class="px-5 py-4">{{ $row->created_at?->format('M d, Y') }}</td></tr>@endforeach</tbody>
                        </table>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layouts.trainer>
