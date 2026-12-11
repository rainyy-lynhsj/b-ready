<x-layouts.teacher>
    <x-slot name="title">{{ $course->title }}</x-slot>

    <header class="border-b border-slate-200 bg-white px-4 py-7 sm:px-6 lg:px-8">
        <a href="{{ route('teacher.workshops.index') }}#published-courses" class="mb-3 inline-flex text-sm font-semibold text-teal-800 hover:underline">&larr; Back to Published Courses</a>
        <h1 class="break-words text-3xl font-extrabold tracking-tight text-slate-950">{{ $course->title }}</h1>
        @if ($course->trainer)
            <p class="mt-1 text-sm text-slate-600">{{ $course->trainer->name }}</p>
        @endif
        <p class="mt-2 text-sm text-slate-600">Estimated course time: {{ $course->estimated_duration }} minutes</p>
        @if ($course->modules->isNotEmpty())
            <form action="{{ route('teacher.courses.register', $course) }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                    {{ $enrolled ? 'Continue course' : 'Register and start' }}
                </button>
            </form>
        @endif
    </header>

    <div class="space-y-5 px-4 py-6 sm:px-6 lg:px-8">
        @if ($course->description)
            <p class="whitespace-pre-line rounded-2xl border border-slate-200 bg-white p-5 text-sm leading-6 text-slate-700">{{ $course->description }}</p>
        @endif

        <h2 class="text-lg font-bold text-slate-900">Modules and materials</h2>
        @forelse ($course->modules as $module)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                <h3 class="break-words text-base font-bold text-slate-900">{{ $module->sequence }}. {{ $module->title }}</h3>
                <p class="mt-1 text-xs font-semibold text-teal-800">{{ $module->quiz?->is_published ? 'Quiz available in this module' : 'Quiz awaiting trainer publication' }}</p>
                @if ($module->description)
                    <p class="mt-1 text-sm text-slate-600">{{ $module->description }}</p>
                @endif
                <ul class="mt-4 space-y-2">
                    @forelse ($module->materials as $material)
                        <li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3">
                            <div class="min-w-0">
                                <p class="break-words text-sm font-semibold text-slate-900">{{ $material->title }}</p>
                                @if ($material->description)
                                    <p class="mt-1 text-xs text-slate-600">{{ $material->description }}</p>
                                @endif
                            </div>
                            @if ($enrolled && ($material->file_path || $material->external_url))
                                <a href="{{ route('teacher.courses.materials.show', [$course, $material]) }}" target="_blank" rel="noopener" class="shrink-0 text-sm font-semibold text-teal-800 hover:underline">
                                    {{ $material->external_url || in_array($material->type, ['pdf', 'video', 'image'], true) || $material->presentationPreviewPath() ? 'Open' : 'Download' }}
                                    <span class="sr-only">{{ $material->title }}</span>
                                </a>
                            @endif
                        </li>
                    @empty
                        <li class="text-sm text-slate-500">No materials uploaded for this module yet.</li>
                    @endforelse
                </ul>
            </section>
        @empty
            <p class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600">No modules have been added yet.</p>
        @endforelse
    </div>
</x-layouts.teacher>
