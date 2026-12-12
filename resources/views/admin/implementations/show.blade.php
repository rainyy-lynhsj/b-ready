<x-layouts.admin>
    <x-slot name="title">Teacher Implementation Report — B-READY</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <a href="{{ route('admin.implementations.index') }}" class="text-xs font-semibold text-slate-500 hover:text-emerald-700">← Classroom Implementations</a>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">{{ $implementation->teacher?->name ?? 'Teacher' }}’s Implementation</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $implementation->workshop?->title ?? 'Workshop' }} · {{ $implementation->implementation_date?->format('M d, Y') }}</p>
        </div>
    </div>

    <div class="w-full space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-semibold text-slate-500">Students Assessed</p><p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $analytics['total_completed'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-semibold text-slate-500">Passed</p><p class="mt-2 text-2xl font-extrabold text-emerald-700">{{ $analytics['passed_count'] }}</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-semibold text-slate-500">Passing Rate</p><p class="mt-2 text-2xl font-extrabold text-indigo-700">{{ $analytics['passing_rate'] }}%</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5"><p class="text-xs font-semibold text-slate-500">Class Average</p><p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $analytics['average_percentage'] }}%</p></div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="font-bold text-slate-900">Implementation Details</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-xs text-slate-500">Teacher</dt><dd class="font-semibold text-slate-800">{{ $implementation->teacher?->name ?? 'Unknown' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Teacher email</dt><dd class="font-semibold text-slate-800">{{ $implementation->teacher?->email ?? '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Workshop</dt><dd class="font-semibold text-slate-800">{{ $implementation->workshop?->title ?? '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Classroom package</dt><dd class="font-semibold text-slate-800">{{ $implementation->classroomPackage?->title ?? '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Students participated</dt><dd class="font-semibold text-slate-800">{{ $implementation->students_participated }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Assessments completed</dt><dd class="font-semibold text-slate-800">{{ $implementation->students_completed_assessment }}</dd></div>
                </dl>
                <h3 class="mt-6 font-bold text-slate-900">Teacher Reflection</h3>
                <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $implementation->teacher_reflection ?: 'No reflection provided.' }}</p>
                @if ($implementation->remarks)
                    <h3 class="mt-5 font-bold text-slate-900">Additional Remarks</h3>
                    <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $implementation->remarks }}</p>
                @endif
                @if ($implementation->supporting_record)
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($implementation->supporting_record) }}" target="_blank" rel="noopener" class="mt-5 inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-900">Open Supporting Record</a>
                @endif
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white lg:col-span-2">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h2 class="font-bold text-slate-900">Student Assessment Results</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ $implementation->studentResults->count() }} student records</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-3 text-left">Student</th><th class="px-5 py-3 text-left">Score</th><th class="px-5 py-3 text-left">Percentage</th><th class="px-5 py-3 text-left">Result</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($implementation->studentResults as $result)
                                <tr>
                                    <td class="px-5 py-3 font-semibold text-slate-900">{{ $result->student_identifier }}</td>
                                    <td class="px-5 py-3 text-slate-700">{{ $result->score }} / {{ $result->total_questions }}</td>
                                    <td class="px-5 py-3 text-slate-700">{{ $result->percentage }}%</td>
                                    <td class="px-5 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ strtolower($result->result) === 'passed' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">{{ ucfirst($result->result) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">No individual student results were recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-layouts.admin>
