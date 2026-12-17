<x-layouts.trainer>
    <x-slot name="title">{{ $workshop->title }} Materials — B-READY</x-slot>
    <x-slot name="header">
        <div class="space-y-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('trainer.workshops.index') }}" class="font-medium hover:text-emerald-700">Workshops</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('trainer.workshops.show', $workshop) }}" class="font-medium hover:text-emerald-700">{{ $workshop->title }}</a>
                <span aria-hidden="true">/</span>
                <span class="font-semibold text-slate-700">Learning Materials</span>
            </nav>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Learning Materials</h1>
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $workshop->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ ucfirst($workshop->status) }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-slate-600">{{ $workshop->title }}</p>
                </div>
                <a href="{{ route('trainer.workshops.show', $workshop) }}" class="inline-flex items-center gap-2 self-start rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 sm:self-auto">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m10 19-7-7m0 0 7-7m-7 7h18"/>
                    </svg>
                    Workshop overview
                </a>
            </div>
        </div>
    </x-slot>

    <div class="w-full space-y-5 px-4 py-6 sm:px-6 lg:px-8">
        @forelse ($modules as $module)
            <section aria-labelledby="module-{{ $module->id }}-title" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Module {{ data_get($module, 'pivot.sequence') ?? $module->sequence }}</p>
                        <h2 id="module-{{ $module->id }}-title" class="mt-0.5 text-base font-semibold text-slate-900">{{ $module->title }}</h2>
                    </div>
                    <a href="{{ route('trainer.materials.create', ['courseId' => $module->course_id, 'moduleId' => $module->id, 'workshop_id' => $workshop->id]) }}"
                       class="inline-flex items-center justify-center gap-2 self-start rounded-lg bg-emerald-700 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-800 sm:self-auto">
                        <span aria-hidden="true">+</span>
                        Add material
                    </a>
                </div>

                @if ($module->materials->isEmpty())
                    <p class="px-5 py-4 text-sm text-slate-500">No learning materials have been added to this module yet.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($module->materials as $material)
                            @php
                                $materialRoute = [
                                    'courseId' => $module->course_id,
                                    'moduleId' => $module->id,
                                    'materialId' => $material->id,
                                    'workshop_id' => $workshop->id,
                                ];
                            @endphp
                            <li class="flex flex-col gap-4 px-5 py-5 text-sm lg:flex-row lg:items-start lg:justify-between">
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-base font-bold text-slate-900">{{ $material->title }}</h3>
                                    <p class="mt-1 text-sm font-semibold capitalize text-slate-500">{{ str_replace('_', ' ', $material->type) }}</p>
                                    @if ($material->description)
                                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $material->description }}</p>
                                    @else
                                        <p class="mt-2 text-sm italic text-slate-400">No description provided.</p>
                                    @endif
                                    @if ($material->external_url)
                                        <p class="mt-2 break-all text-sm leading-6 text-slate-700"><span class="font-semibold text-slate-500">External URL:</span> {{ $material->external_url }}</p>
                                    @elseif ($material->file_path)
                                        <p class="mt-2 break-all text-sm leading-6 text-slate-700"><span class="font-semibold text-slate-500">Uploaded file:</span> {{ basename($material->file_path) }}</p>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($material->file_path)
                                        @if ($material->type !== 'presentation' || $material->presentationPreviewPath())
                                            <a href="{{ route('trainer.materials.view', $materialRoute) }}" target="_blank" rel="noopener noreferrer" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">View</a>
                                        @endif
                                        <a href="{{ route('trainer.materials.download', $materialRoute) }}" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">Download</a>
                                    @elseif ($material->external_url)
                                        <a href="{{ $material->external_url }}" target="_blank" rel="noopener noreferrer" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">Open link</a>
                                    @endif
                                    <a href="{{ route('trainer.materials.edit', $materialRoute) }}" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                    <form method="POST" action="{{ route('trainer.materials.destroy', $materialRoute) }}" onsubmit="return confirm('Delete this learning material?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Delete</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <h2 class="text-base font-semibold text-slate-900">No learning modules assigned</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">Assign modules to this workshop before adding or managing its learning materials.</p>
                <a href="{{ route('trainer.workshops.show', $workshop) }}" class="mt-4 inline-flex items-center rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                    Open workshop overview
                </a>
            </div>
        @endforelse
    </div>
</x-layouts.trainer>
