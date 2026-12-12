<x-layouts.admin>
    <x-slot name="title">Classroom Implementations — B-READY</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Classroom Implementations</h1>
            <p class="mt-1 text-sm text-slate-500">Teacher submissions, workshops, and classroom student outcomes.</p>
        </div>
    </div>

    <div class="w-full px-4 py-6 sm:px-6 lg:px-8 space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Submitted Records</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalSubmitted }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Students Reached</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalStudentsReached }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            @if ($implementations->isEmpty())
                <div class="p-10 text-center text-sm text-slate-500">No classroom implementation records have been submitted by teachers.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Teacher</th>
                                <th class="px-5 py-3.5 text-left">Workshop</th>
                                <th class="px-5 py-3.5 text-left">Classroom Package</th>
                                <th class="px-5 py-3.5 text-left">Date</th>
                                <th class="px-5 py-3.5 text-center">Students</th>
                                <th class="px-5 py-3.5 text-center">Passed / Failed</th>
                                <th class="px-5 py-3.5 text-right">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach ($implementations as $implementation)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-900">{{ $implementation->teacher?->name ?? 'Unknown teacher' }}</p>
                                        <p class="text-xs text-slate-500">{{ $implementation->teacher?->email }}</p>
                                    </td>
                                    <td class="px-5 py-4">{{ $implementation->workshop?->title ?? 'Workshop unavailable' }}</td>
                                    <td class="px-5 py-4">{{ $implementation->classroomPackage?->title ?? '—' }}</td>
                                    <td class="px-5 py-4 whitespace-nowrap">{{ $implementation->implementation_date?->format('M d, Y') ?? '—' }}</td>
                                    <td class="px-5 py-4 text-center">{{ $implementation->students_participated }}</td>
                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        <span class="font-semibold text-emerald-700">{{ $implementation->students_passed }} passed</span>
                                        <span class="text-slate-400">/</span>
                                        <span class="font-semibold text-rose-700">{{ $implementation->students_failed }} failed</span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('admin.implementations.show', $implementation) }}" class="font-semibold text-emerald-700 hover:text-emerald-900">View report →</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 p-4">{{ $implementations->links() }}</div>
            @endif
        </div>
    </div>
</x-layouts.admin>
