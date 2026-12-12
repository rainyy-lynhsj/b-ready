<x-layouts.admin>
    <x-slot name="title">Classroom Implementation</x-slot>

    <header class="border-b border-slate-200 bg-white px-4 py-7 sm:px-6 lg:px-8">
        <a href="{{ route('admin.dashboard') }}" class="mb-3 inline-flex text-sm font-semibold text-teal-800 hover:underline">&larr; Back to Dashboard</a>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Classroom Implementation</h1>
        <p class="mt-1 text-sm text-slate-600">Review classroom activities submitted by teachers.</p>
    </header>

    <div class="space-y-4 px-4 py-6 sm:px-6 lg:px-8">
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th scope="col" class="px-4 py-3">Teacher</th>
                        <th scope="col" class="px-4 py-3">Workshop</th>
                        <th scope="col" class="px-4 py-3">Date</th>
                        <th scope="col" class="px-4 py-3">Students reached</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($implementations as $implementation)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $implementation->teacher?->name ?? 'Teacher' }}</td>
                            <td class="px-4 py-3">{{ $implementation->workshop?->title ?? 'Workshop' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $implementation->implementation_date?->format('M d, Y') ?? '—' }}</td>
                            <td class="px-4 py-3 tabular-nums">{{ $implementation->students_participated }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ str($implementation->status)->headline() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No classroom activities have been submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $implementations->links() }}
    </div>
</x-layouts.admin>
