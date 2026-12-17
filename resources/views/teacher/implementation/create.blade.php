<x-dynamic-component component="layouts.teacher">
    <x-slot name="title">Log Classroom Implementation — B-READY</x-slot>

    <div class="border-b border-slate-200 bg-white">
        <div class="flex w-full flex-col gap-5 px-4 py-7 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div class="min-w-0">
                <nav aria-label="Breadcrumb" class="mb-3 flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('teacher.implementations.index') }}" class="font-medium transition hover:text-emerald-700">
                        Classroom Implementations
                    </a>
                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.25 4.24a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.08-.01Z" clip-rule="evenodd"/>
                    </svg>
                    <span aria-current="page" class="font-semibold text-slate-700">New report</span>
                </nav>
                <div class="flex items-start gap-4">
                    <div class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 sm:flex">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5.25h6m-7.5 3h9m-9 3h9m-9 3h5.25M6.75 3.75h10.5A2.25 2.25 0 0 1 19.5 6v12a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V6a2.25 2.25 0 0 1 2.25-2.25Z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Log Classroom Implementation</h1>
                        <p class="mt-1.5 max-w-2xl text-sm leading-6 text-slate-600">Record student reach and assessment outcomes from your classroom DRR session.</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('teacher.implementations.index') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0 7-7m-7 7h18"/>
                    </svg>
                    Back to Reports
            </a>
        </div>
    </div>

    <div class="w-full space-y-6 px-4 py-7 sm:px-6 lg:px-8">

        @if ($noCertifications)
            <!-- Uncertified Alert Banner -->
            <div class="space-y-4 rounded-2xl border border-amber-200 bg-white p-8 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Certification Prerequisite Required</h3>
                <p class="mx-auto max-w-md text-sm leading-6 text-slate-600">
                    To maintain educational fidelity, classroom implementations can only be logged for workshops where you have passed the final assessment and earned official DRR certification.
                </p>
                <div class="pt-2">
                    <a href="{{ route('teacher.workshops.my') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                        Go to My Workshops
                    </a>
                </div>
            </div>
        @else
            <!-- Implementation Form -->
            <form method="POST" 
                  action="{{ route('teacher.implementations.store') }}" 
                  enctype="multipart/form-data" 
                  class="space-y-5"
                  x-data="studentMatrix()">
                @csrf

                <div class="flex flex-col gap-2 rounded-2xl border border-emerald-200 bg-emerald-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75m6.3 2.25a9.3 9.3 0 1 1-18.6 0 9.3 9.3 0 0 1 18.6 0Z"/>
                        </svg>
                        <p class="text-sm leading-6 text-emerald-950"><strong>Before you begin:</strong> complete the session details, add each student's results, then save. Required fields are marked <span class="font-bold text-rose-600">*</span>.</p>
                    </div>
                </div>

                <!-- Section 1: Workshop & Session Context -->
                <details open class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-600 sm:px-6">
                        <div class="flex min-w-0 items-center gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-sm font-bold text-emerald-800">01</span>
                            <div class="min-w-0">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Step 1</span>
                                <h3 class="mt-0.5 text-lg font-bold text-slate-900">Implementation Details</h3>
                                <p class="mt-1 text-sm leading-5 text-slate-600">Select the accredited workshop and the date you taught the lesson.</p>
                            </div>
                        </div>
                        <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </summary>
                    <div class="space-y-5 border-t border-slate-100 bg-slate-50/40 px-5 py-6 sm:px-6">

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <!-- Workshop Selection -->
                        <div>
                            <label for="workshop_id" class="mb-2 block text-sm font-semibold text-slate-800">
                                Certified Workshop <span class="text-rose-500">*</span>
                            </label>
                            <select id="workshop_id" 
                                    name="workshop_id" 
                                    required
                                    class="block min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-sm transition focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">
                                @foreach ($eligibleWorkshops as $w)
                                    <option value="{{ $w->id }}" {{ old('workshop_id', $selectedWorkshop->id ?? '') == $w->id ? 'selected' : '' }}>
                                        {{ $w->title }} ({{ $w->classroomPackage->title ?? 'Classroom Package' }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="classroom_package_id" value="{{ $selectedWorkshop->classroomPackage->id ?? 1 }}">
                            @error('workshop_id')
                                <p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Implementation Date -->
                        <div>
                            <label for="implementation_date" class="mb-2 block text-sm font-semibold text-slate-800">
                                Implementation Date <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" 
                                   id="implementation_date" 
                                   name="implementation_date" 
                                   value="{{ old('implementation_date', date('Y-m-d')) }}"
                                   max="{{ date('Y-m-d') }}"
                                   required
                                   class="block min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-sm transition focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">
                            @error('implementation_date')
                                <p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    </div>
                </details>

                <!-- Section 2: Qualitative Remarks & Teacher Reflection -->
                <details open class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-600 sm:px-6">
                        <div class="flex min-w-0 items-center gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-slate-700 transition group-open:bg-emerald-100 group-open:text-emerald-800">02</span>
                            <div class="min-w-0">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Step 2 - Optional</span>
                                <h3 class="mt-0.5 text-lg font-bold text-slate-900">Qualitative Reflection & Observations</h3>
                                <p class="mt-1 text-sm leading-5 text-slate-600">Share what went well, student engagement, or any challenges you noticed.</p>
                            </div>
                        </div>
                        <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </summary>
                    <div class="space-y-5 border-t border-slate-100 bg-slate-50/40 px-5 py-6 sm:px-6">

                    <div class="space-y-5">
                        <div>
                            <label for="teacher_reflection" class="mb-2 block text-sm font-semibold text-slate-800">
                                Teacher Reflection & Drill Outcomes
                            </label>
                            <textarea id="teacher_reflection" 
                                      name="teacher_reflection" 
                                      rows="3"
                                      placeholder="Reflect on student engagement, drill execution, understanding of evacuation protocols, etc..."
                                      class="block min-h-28 w-full rounded-xl border border-slate-300 bg-white p-3.5 text-sm leading-6 text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">{{ old('teacher_reflection') }}</textarea>
                            @error('teacher_reflection')
                                <p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="remarks" class="mb-2 block text-sm font-semibold text-slate-800">
                                Additional Notes or Resource Recommendations
                            </label>
                            <textarea id="remarks" 
                                      name="remarks" 
                                      rows="2"
                                      placeholder="Any notes for the trainer or school administration..."
                                      class="block min-h-24 w-full rounded-xl border border-slate-300 bg-white p-3.5 text-sm leading-6 text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">{{ old('remarks') }}</textarea>
                        </div>

                        <div>
                            <label for="supporting_record" class="mb-2 block text-sm font-semibold text-slate-800">
                                Supporting Document or Drill Photo (Optional)
                            </label>
                            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-4 transition hover:border-emerald-400">
                                <input type="file"
                                       id="supporting_record"
                                       name="supporting_record"
                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                       class="block w-full text-sm text-slate-600 file:mr-4 file:min-h-10 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-800 hover:file:bg-emerald-100">
                                <p class="mt-2 text-xs leading-5 text-slate-500">Attach a drill photo or supporting record (PDF, JPG, PNG, DOC, or DOCX; up to 10 MB).</p>
                            </div>
                            @error('supporting_record')
                                <p class="mt-2 text-sm font-medium text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    </div>
                </details>

                <!-- Section 3: Dynamic Student Results Matrix -->
                <details open class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-emerald-600 sm:px-6">
                        <div class="flex min-w-0 items-center gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-sm font-bold text-emerald-800">03</span>
                            <div class="min-w-0">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Step 3</span>
                                <h3 class="mt-0.5 text-lg font-bold text-slate-900">Student Assessment Results</h3>
                                <p class="mt-1 text-sm leading-5 text-slate-600">Enter each student's score. Pass/fail and class averages are calculated automatically.</p>
                            </div>
                        </div>
                        <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </summary>
                    <div class="space-y-6 border-t border-slate-100 bg-slate-50/40 px-5 py-6 sm:px-6">
                    <div class="grid grid-cols-2 gap-3 lg:grid-cols-5" role="group" aria-label="Class assessment summary">
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-medium leading-5 text-slate-600">Students participated</p>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-950" x-text="students.length"></p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-medium leading-5 text-slate-600">Assessments completed</p>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-950" x-text="computedCompletedCount()"></p>
                        </div>
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4">
                            <p class="text-xs font-medium leading-5 text-emerald-800">Passed</p>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-emerald-950" x-text="computedPassedCount()"></p>
                        </div>
                        <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-4">
                            <p class="text-xs font-medium leading-5 text-rose-800">Not yet passed</p>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-rose-950" x-text="computedFailedCount()"></p>
                        </div>
                        <div class="col-span-2 rounded-xl border border-sky-200 bg-sky-50/70 p-4 lg:col-span-1">
                            <p class="text-xs font-medium leading-5 text-sky-800">Class average</p>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-sky-950" x-text="computedAverage()"></p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
                        <div class="mb-4">
                            <h4 class="text-base font-bold text-slate-900">Assessment settings</h4>
                            <p class="mt-1 text-sm text-slate-600">Set the maximum score and pass mark used to calculate each student's result.</p>
                        </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="total_score" class="mb-2 block text-sm font-semibold text-slate-800">Total Score (maximum points) <span class="text-rose-500">*</span></label>
                            <input id="total_score" name="total_score" type="number" min="0.01" max="9999.99" step="0.01"
                                   x-model.number="totalScore" required placeholder="e.g. 100"
                                   class="block min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">
                            <p class="mt-1.5 text-xs leading-5 text-slate-500">Maximum points a student can earn.</p>
                            @error('total_score')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="total_questions" class="mb-2 block text-sm font-semibold text-slate-800">Total Questions <span class="text-rose-500">*</span></label>
                            <input id="total_questions" name="total_questions" type="number" min="1" max="10000" step="1"
                                   x-model.number="totalQuestions" required placeholder="e.g. 25"
                                   class="block min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">
                            <p class="mt-1.5 text-xs leading-5 text-slate-500">Number of questions on the assessment.</p>
                            @error('total_questions')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="passing_percentage" class="mb-2 block text-sm font-semibold text-slate-800">Passing Percentage <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input id="passing_percentage" name="passing_percentage" type="number" min="0" max="100" step="0.1"
                                       x-model.number="passingPercentage" required
                                       class="block min-h-12 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 pr-10 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">
                                <span class="absolute inset-y-0 right-3 flex items-center text-sm font-medium text-slate-500">%</span>
                            </div>
                            <p class="mt-1.5 text-xs leading-5 text-slate-500">Scores at or above this value pass.</p>
                            @error('passing_percentage')<p class="mt-2 text-sm text-rose-700">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    </div>

                    <!-- Students Input Table -->
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h4 class="text-base font-bold text-slate-900">Student results</h4>
                            <p class="mt-1 text-sm text-slate-600">Use a name or anonymous ID; individual records are used to calculate the class summary.</p>
                        </div>
                        <button type="button"
                                @click="addRow()"
                                class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-800 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Student Row
                        </button>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
                        <table class="w-full min-w-[48rem] text-left text-sm">
                            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th class="p-3 w-12 text-center">#</th>
                                    <th class="p-3">Student Identifier (Name / LRN / Anonymous ID) <span class="text-rose-500">*</span></th>
                                    <th class="p-3 w-32">Score <span class="text-rose-500">*</span></th>
                                    <th class="p-3 w-28 text-center">Percentage</th>
                                    <th class="p-3 w-24 text-center">Status</th>
                                    <th class="p-3 w-16 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-if="students.length === 0">
                                    <tr>
                                        <td colspan="6" class="p-10 text-center text-sm text-slate-600">
                                            <span class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 18.5a4.5 4.5 0 0 0-9 0m14 0a5 5 0 0 0-4-4.9M3 18.5a5 5 0 0 1 4-4.9m9-7.1a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm5 1a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                </svg>
                                            </span>
                                            No student results yet. Select <strong>Add Student Row</strong> to get started.
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="(student, index) in students" :key="index">
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="p-3 text-center text-slate-400 font-bold" x-text="index + 1"></td>
                                        <td class="p-3">
                                            <input type="text" 
                                                   :name="'students[' + index + '][student_identifier]'"
                                                   x-model="student.student_identifier"
                                                   placeholder="e.g. Student-101 / Anonymous-01"
                                                   required
                                                   class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">
                                        </td>
                                        <td class="p-3">
                                            <input type="number" 
                                                   :name="'students[' + index + '][score]'"
                                                   x-model.number="student.score"
                                                   step="0.5"
                                                   min="0"
                                                   :max="totalScore || null"
                                                   required
                                                   class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-hidden focus:ring-2 focus:ring-emerald-100">
                                        </td>
                                        <td class="p-3 text-center font-bold text-slate-800" x-text="hasCompleteScore(student) ? calculatePercentage(student) + '%' : '--'"></td>
                                        <td class="p-3 text-center">
                                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase"
                                                  :class="!hasReadyStudentResult(student) ? 'bg-slate-100 text-slate-500 border border-slate-200' : (calculatePercentage(student) >= Number(passingPercentage) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200')"
                                                  x-text="!hasReadyStudentResult(student) ? 'Pending' : (calculatePercentage(student) >= Number(passingPercentage) ? 'Pass' : 'Fail')">
                                            </span>
                                        </td>
                                        <td class="p-3 text-center">
                                            <button type="button"
                                                    @click="removeRow(index)"
                                                    :aria-label="'Remove student row ' + (index + 1)"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                </div>
                </details>

                <!-- Submit Button -->
                <div class="sticky bottom-3 z-20 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm leading-5 text-slate-600">Your class analytics will be calculated automatically when you save.</p>
                    <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('teacher.implementations.index') }}" 
                       class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-500">
                        Cancel
                    </a>

                    <button type="submit" 
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                        Save Implementation &amp; Generate Analytics
                        <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    </div>
                </div>
            </form>

            <!-- Alpine.js Matrix Script -->
            <script>
                function studentMatrix() {
                    return {
                        totalScore: @json(old('total_score', '')),
                        totalQuestions: @json(old('total_questions', '')),
                        passingPercentage: @json(old('passing_percentage', 70)),
                        students: @json(old('students', [])),
                        addRow() {
                            this.students.push({
                                student_identifier: '',
                                score: ''
                            });
                        },
                        removeRow(index) {
                            if (this.students.length > 0) {
                                this.students.splice(index, 1);
                            }
                        },
                        hasCompleteScore(student) {
                            const score = student.score;
                            const total = this.totalScore;
                            return score !== '' && score !== null && score !== undefined
                                && Number.isFinite(Number(score)) && Number.isFinite(Number(total))
                                && Number(total) > 0 && Number(score) >= 0 && Number(score) <= Number(total);
                        },
                        hasAssessmentSettings() {
                            return this.totalScore !== '' && this.totalScore !== null
                                && this.totalQuestions !== '' && this.totalQuestions !== null
                                && this.passingPercentage !== '' && this.passingPercentage !== null
                                && Number.isFinite(Number(this.totalScore))
                                && Number.isFinite(Number(this.totalQuestions))
                                && Number.isFinite(Number(this.passingPercentage))
                                && Number(this.totalQuestions) >= 1
                                && Number(this.totalScore) > 0
                                && Number(this.passingPercentage) >= 0
                                && Number(this.passingPercentage) <= 100;
                        },
                        hasCompleteStudentResult(student) {
                            return String(student.student_identifier || '').trim() !== '' && this.hasCompleteScore(student);
                        },
                        hasReadyStudentResult(student) {
                            return this.hasAssessmentSettings() && this.hasCompleteStudentResult(student);
                        },
                        calculatePercentage(student) {
                            const total = Number(this.totalScore) || 0;
                            if (!this.hasCompleteScore(student) || !total || total <= 0) return 0;
                            const pct = (student.score / total) * 100;
                            return Math.round(pct * 100) / 100;
                        },
                        computedPassedCount() {
                            return this.students.filter(s => this.hasReadyStudentResult(s) && this.calculatePercentage(s) >= Number(this.passingPercentage)).length;
                        },
                        computedFailedCount() {
                            return this.students.filter(s => this.hasReadyStudentResult(s) && this.calculatePercentage(s) < Number(this.passingPercentage)).length;
                        },
                        computedCompletedCount() {
                            return this.students.filter(s => this.hasCompleteStudentResult(s)).length;
                        },
                        computedAverage() {
                            const scoredStudents = this.students.filter(s => this.hasReadyStudentResult(s));
                            if (scoredStudents.length === 0) return '--';
                            const sum = scoredStudents.reduce((acc, s) => acc + this.calculatePercentage(s), 0);
                            return Math.round((sum / scoredStudents.length) * 10) / 10 + '%';
                        }
                    }
                }
            </script>
        @endif
    </div>
</x-dynamic-component>
