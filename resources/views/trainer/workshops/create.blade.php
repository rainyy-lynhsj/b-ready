<x-layouts.trainer>
    <x-slot name="title">Create Workshop — B-READY</x-slot>

    <div class="bready-page-header">
        <div class="flex w-full flex-col justify-between gap-5 px-4 py-7 sm:flex-row sm:items-end sm:px-6 lg:px-8">
            <div>
                <nav class="mb-2 flex items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('trainer.workshops.index') }}" class="font-semibold hover:text-emerald-700">Workshops</a>
                    <span>/</span>
                    <span class="font-semibold text-slate-800">Create workshop</span>
                </nav>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-950">Create workshop</h1>
                    <span class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-800">Draft</span>
                </div>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Schedule a session, attach a course, and set participant registration dates.</p>
            </div>
            <a href="{{ route('trainer.workshops.index') }}" class="bready-secondary-button shrink-0">Back</a>
        </div>
    </div>

    <div class="mt-6 w-full px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('trainer.workshops.store') }}">
            @include('trainer.workshops._form', ['workshop' => null])
        </form>
    </div>
</x-layouts.trainer>
