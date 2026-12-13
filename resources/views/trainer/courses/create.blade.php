<x-layouts.trainer>
    <x-slot name="title">Create Course</x-slot>

    @php
        $inputClasses = 'mt-2 block w-full min-w-0 rounded-xl border-slate-300 bg-slate-50/70 px-4 py-3 text-sm leading-5 text-slate-900 shadow-xs transition-all duration-200 placeholder:text-slate-400 hover:border-emerald-300 focus:border-emerald-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-emerald-100';
        $textareaClasses = $inputClasses.' resize-none overflow-hidden';
        $labelClasses = 'block text-sm font-semibold text-slate-800';
    @endphp

    <div class="w-full px-4 pb-12 pt-5 sm:px-6 lg:px-8 lg:pt-8">
        <a href="{{ route('trainer.courses.index') }}" class="inline-flex items-center gap-2 rounded-lg px-1 py-1.5 text-sm font-semibold text-slate-500 transition-colors duration-200 hover:text-emerald-700">
            <span aria-hidden="true">&larr;</span> Back to Courses
        </a>

        <div class="mb-6 mt-3">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Course setup</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Create a course</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Add the course details, then continue to modules and quizzes.</p>
        </div>

        <form method="POST" action="{{ route('trainer.courses.store') }}" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            @csrf

            <ol class="grid grid-cols-3 divide-x divide-slate-200 border-b border-slate-200 bg-slate-50/80 text-xs sm:text-sm" aria-label="Course setup">
                <li aria-current="step" class="border-b-2 border-emerald-600 bg-emerald-50 px-3 py-4 text-center font-bold text-emerald-900 sm:px-6 sm:text-left">
                    Course details
                </li>
                <li class="px-3 py-4 text-center font-medium text-slate-500 transition-colors hover:bg-slate-100 sm:px-6 sm:text-left">Modules and quizzes</li>
                <li class="px-3 py-4 text-center font-medium text-slate-500 transition-colors hover:bg-slate-100 sm:px-6 sm:text-left">Review and publish</li>
            </ol>

            <div class="space-y-6 p-5 sm:p-7 lg:p-8">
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
                <div class="grid items-start gap-6 md:grid-cols-2">
                    <div>
                        <label for="description" class="{{ $labelClasses }}">What is this course about?</label>
                        <textarea id="description" name="description" rows="3" placeholder="Write a short overview of the course." required class="{{ $textareaClasses }}">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label for="learning_objectives" class="{{ $labelClasses }}">What will participants learn?</label>
                        <textarea id="learning_objectives" name="learning_objectives" rows="3" placeholder="e.g. Identify safe areas and practice classroom evacuation." required class="{{ $textareaClasses }}">{{ old('learning_objectives') }}</textarea>
                    </div>
                    <div>
                        <label for="target_participants" class="{{ $labelClasses }}">Who is this course for?</label>
                        <textarea id="target_participants" name="target_participants" rows="3" placeholder="e.g. Teachers and school staff" required class="{{ $textareaClasses }}">{{ old('target_participants') }}</textarea>
                    </div>
                    <div>
                        <label for="estimated_duration" class="{{ $labelClasses }}">Estimated course time</label>
                        <div class="mt-2 flex items-start gap-3">
                            <input id="estimated_duration" name="estimated_duration" type="number" value="{{ old('estimated_duration') }}" min="1" placeholder="45" required class="{{ $inputClasses }}">
                            <select name="estimated_duration_unit" aria-label="Duration unit" class="mt-0 shrink-0 rounded-xl border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 shadow-xs transition-all duration-200 hover:border-emerald-300 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-100">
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

            <div class="flex justify-end border-t border-slate-200 bg-slate-50 px-5 py-4 sm:px-6 lg:px-7">
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 sm:w-auto">
                    Save draft and continue <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.trainer>
