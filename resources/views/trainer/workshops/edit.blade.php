<x-layouts.trainer>
    <x-slot name="title">Edit Workshop — B-READY</x-slot>

    <div class="bready-page-header">
        <div class="flex w-full flex-col justify-between gap-5 px-4 py-7 sm:flex-row sm:items-end sm:px-6 lg:px-8">
            <div>
                <nav class="mb-2 flex items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('trainer.workshops.index') }}" class="font-semibold hover:text-emerald-700">Workshops</a>
                    <span>/</span>
                    <span class="max-w-xs truncate font-semibold text-slate-800">{{ $workshop->title }}</span>
                </nav>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-950">Edit workshop</h1>
                    <span class="rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $workshop->status === 'published' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                        {{ ucfirst($workshop->status) }}
                    </span>
                </div>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Update the schedule, course, registration details, or publication status.</p>
            </div>
            <a href="{{ route('trainer.workshops.show', $workshop) }}" class="bready-secondary-button shrink-0">Back to workshop</a>
        </div>
    </div>

    <div class="mt-6 w-full px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('trainer.workshops.update', $workshop) }}">
            @include('trainer.workshops._form', ['workshop' => $workshop])
        </form>
    </div>
</x-layouts.trainer>
