<x-layouts.trainer>
    <x-slot name="title">Create Course</x-slot>

    @php
        $inputClasses = 'mt-1.5 block w-full min-w-0 rounded-xl border-slate-300 bg-slate-50/60 px-3.5 py-2.5 text-sm text-slate-900 transition placeholder:text-slate-500 focus:border-teal-600 focus:bg-white focus:ring-teal-600';
        $labelClasses = 'block text-sm font-semibold text-slate-800';
    @endphp

    <div class="mx-auto max-w-5xl px-4 pb-8 pt-5 sm:px-6 sm:pt-7">
        <a href="{{ route('trainer.courses.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-800">
            <span aria-hidden="true">&larr;</span> Back to Courses
        </a>

        <h1 class="mb-4 mt-2 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Create a course</h1>

        <form method="POST" action="{{ route('trainer.courses.store') }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @csrf

            <ol class="grid grid-cols-3 divide-x divide-slate-200 border-b border-slate-200 bg-slate-50 text-xs sm:text-sm" aria-label="Course setup">
                <li aria-current="step" class="border-b-2 border-emerald-600 bg-emerald-50 px-3 py-3 font-bold text-emerald-900 sm:px-5">
                    Course details
                </li>
                <li class="px-3 py-3 font-medium text-slate-600 sm:px-5">Modules and quizzes</li>
                <li class="px-3 py-3 font-medium text-slate-600 sm:px-5">Review and publish</li>
            </ol>

            <div class="space-y-4 p-4 sm:p-5">
                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                        <p class="font-bold">Check these fields and try again.</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="title" class="{{ $labelClasses }}">Course title</label>
                    <input id="title" name="title" value="{{ old('title') }}" maxlength="255" placeholder="e.g. Earthquake Safety for Teachers" required class="{{ $inputClasses }}">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="description" class="{{ $labelClasses }}">What is this course about?</label>
                        <textarea id="description" name="description" rows="2" placeholder="Write a short overview of the course." required class="{{ $inputClasses }}">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label for="learning_objectives" class="{{ $labelClasses }}">What will participants learn?</label>
                        <textarea id="learning_objectives" name="learning_objectives" rows="2" placeholder="e.g. Identify safe areas and practice classroom evacuation." required class="{{ $inputClasses }}">{{ old('learning_objectives') }}</textarea>
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="target_participants" class="{{ $labelClasses }}">Who is this course for?</label>
                        <textarea id="target_participants" name="target_participants" rows="2" placeholder="e.g. Teachers and school staff" required class="{{ $inputClasses }}">{{ old('target_participants') }}</textarea>
                    </div>
                    <div>
                        <label for="estimated_duration" class="{{ $labelClasses }}">Estimated course time</label>
                        <div class="flex items-start gap-2">
                            <input id="estimated_duration" name="estimated_duration" type="number" value="{{ old('estimated_duration') }}" min="1" placeholder="45" required class="{{ $inputClasses }}">
                            <select name="estimated_duration_unit" aria-label="Duration unit" class="mt-1.5 rounded-xl border-slate-300 px-3 py-2.5 text-sm text-slate-900">
                                <option value="minutes" @selected(old('estimated_duration_unit', 'minutes') === 'minutes')>Minutes</option>
                                <option value="hours" @selected(old('estimated_duration_unit') === 'hours')>Hours</option>
                            </select>
                        </div>
                    </div>
                </div>

                @if ($mainCourses->isNotEmpty())
                    <details class="rounded-xl border border-slate-200 bg-slate-50 p-4" @if (old('parent_id')) open @endif>
                        <summary class="cursor-pointer text-sm font-semibold text-slate-800">Use an existing course (optional)</summary>
                        <div class="mt-3 space-y-3">
                            <label for="parent_id" class="{{ $labelClasses }}">Base course</label>
                            <select id="parent_id" name="parent_id" class="{{ $inputClasses }}">
                                <option value="">Select a course</option>
                                @foreach ($mainCourses as $mainCourse)
                                    <option value="{{ $mainCourse->id }}" @selected((string) old('parent_id') === (string) $mainCourse->id)>{{ $mainCourse->title }}</option>
                                @endforeach
                            </select>
                            <label class="flex items-start gap-2 text-sm text-slate-700">
                                <input type="checkbox" name="copy_modules" value="1" @checked(old('copy_modules')) class="mt-0.5 rounded border-slate-300 text-emerald-700">
                                Copy modules, materials, and quizzes from the selected course
                            </label>
                        </div>
                    </details>
                @endif
            </div>

            <div class="flex justify-end border-t border-slate-200 bg-slate-50 px-4 py-3 sm:px-5">
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 sm:w-auto">
                    Save draft and continue <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.trainer>
