<x-dynamic-component component="layouts.teacher">
    <x-slot name="title">Log Classroom Implementation — B-READY</x-slot>

    <!-- Header Banner (Full Width) -->
    <div class="bg-white border-b border-slate-200/80">
        <div class="w-full px-4 py-6 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2">
                    <a href="{{ route('teacher.implementations.index') }}" class="hover:text-emerald-600 transition font-medium">
                        Classroom Implementations
                    </a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">New Report</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Log Classroom Implementation</h1>
                <p class="text-xs text-slate-500 mt-1">Record student reach and assessment outcomes from your classroom DRR session.</p>
            </div>
            <div>
                <a href="{{ route('teacher.implementations.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Reports
                </a>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6 space-y-6">

        @if ($noCertifications)
            <!-- Uncertified Alert Banner -->
            <div class="bg-white rounded-2xl border border-amber-200 p-8 shadow-xs text-center space-y-4">
                <div class="mx-auto h-12 w-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Certification Prerequisite Required</h3>
                <p class="text-xs text-slate-600 max-w-md mx-auto">
                    To maintain educational fidelity, classroom implementations can only be logged for workshops where you have passed the final assessment and earned official DRR certification.
                </p>
                <div class="pt-2">
                    <a href="{{ route('teacher.workshops.my') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 shadow-xs transition-colors">
                        Go to My Workshops
                    </a>
                </div>
            </div>
        @else
            <!-- Implementation Form -->
            <form method="POST" 
                  action="{{ route('teacher.implementations.store') }}" 
                  enctype="multipart/form-data" 
                  class="space-y-6"
                  x-data="studentMatrix()">
                @csrf

                <!-- Section 1: Workshop & Session Context -->
                <details open class="group rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 sm:px-8">
                        <div class="border-l-2 border-emerald-500 pl-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Section 1</span>
                        <h3 class="text-base font-bold text-slate-900">Implementation Details</h3>
                        <p class="text-xs text-slate-500">Select the accredited workshop and date you rolled out the lesson to students.</p>
                        </div>
                        <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </summary>
                    <div class="space-y-5 px-6 pb-6 sm:px-8 sm:pb-8">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Workshop Selection -->
                        <div>
                            <label for="workshop_id" class="block text-xs font-bold text-slate-700 mb-1">
                                Certified Workshop <span class="text-rose-500">*</span>
                            </label>
                            <select id="workshop_id" 
                                    name="workshop_id" 
                                    required
                                    class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 p-2.5 text-xs text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-hidden focus:ring-1 focus:ring-emerald-500">
                                @foreach ($eligibleWorkshops as $w)
                                    <option value="{{ $w->id }}" {{ old('workshop_id', $selectedWorkshop->id ?? '') == $w->id ? 'selected' : '' }}>
                                        {{ $w->title }} ({{ $w->classroomPackage->title ?? 'Classroom Package' }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="classroom_package_id" value="{{ $selectedWorkshop->classroomPackage->id ?? 1 }}">
                            @error('workshop_id')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Implementation Date -->
                        <div>
                            <label for="implementation_date" class="block text-xs font-bold text-slate-700 mb-1">
                                Implementation Date <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" 
                                   id="implementation_date" 
                                   name="implementation_date" 
                                   value="{{ old('implementation_date', date('Y-m-d')) }}"
                                   max="{{ date('Y-m-d') }}"
                                   required
                                   class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 p-2.5 text-xs text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-hidden focus:ring-1 focus:ring-emerald-500">
                            @error('implementation_date')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    </div>
                </details>

                <!-- Section 2: Qualitative Remarks & Teacher Reflection -->
                <details class="group rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 sm:px-8">
                        <div class="border-l-2 border-slate-300 pl-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Section 2</span>
                        <h3 class="text-base font-bold text-slate-900">Qualitative Reflection & Observations</h3>
                        <p class="text-xs text-slate-500">Record pedagogical insights, student engagement, and implementation hurdles.</p>
                        </div>
                        <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </summary>
                    <div class="space-y-5 px-6 pb-6 sm:px-8 sm:pb-8">

                    <div class="space-y-4">
                        <div>
                            <label for="teacher_reflection" class="block text-xs font-bold text-slate-700 mb-1">
                                Teacher Reflection & Drill Outcomes
                            </label>
                            <textarea id="teacher_reflection" 
                                      name="teacher_reflection" 
                                      rows="3"
                                      placeholder="Reflect on student engagement, drill execution, understanding of evacuation protocols, etc..."
                                      class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 p-3 text-xs text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-hidden focus:ring-1 focus:ring-emerald-500">{{ old('teacher_reflection') }}</textarea>
                            @error('teacher_reflection')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="remarks" class="block text-xs font-bold text-slate-700 mb-1">
                                Additional Notes or Resource Recommendations
                            </label>
                            <textarea id="remarks" 
                                      name="remarks" 
                                      rows="2"
                                      placeholder="Any notes for the trainer or school administration..."
                                      class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 p-3 text-xs text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-hidden focus:ring-1 focus:ring-emerald-500">{{ old('remarks') }}</textarea>
                        </div>

                        <div>
                            <label for="supporting_record" class="block text-xs font-bold text-slate-700 mb-1">
                                Supporting Document or Drill Photo (Optional)
                            </label>
                            <input type="file" 
                                   id="supporting_record" 
                                   name="supporting_record"
                                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                   class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                            <p class="text-[11px] text-slate-400 mt-1">PDF, JPG, PNG, DOC up to 10MB.</p>
                            @error('supporting_record')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    </div>
                </details>

                <!-- Section 3: Dynamic Student Results Matrix -->
                <details open class="group rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 sm:px-8">
                        <div class="border-l-2 border-emerald-500 pl-3">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Section 3</span>
                            <h3 class="text-base font-bold text-slate-900">Dynamic Student Assessment Matrix</h3>
                            <p class="text-xs text-slate-500">Add one row for each student. Enter each student's score; pass/fail, completed count, and class average are calculated from these records. Do not enter an overall average.</p>
                        </div>
                        </div>
                        <svg class="h-4 w-4 shrink-0 text-slate-400 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </summary>
                    <div class="space-y-5 px-6 pb-6 sm:px-8 sm:pb-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <!-- Live Metrics Display -->
                        <div class="flex flex-wrap items-center justify-end gap-2">
                            <span class="rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                Students Participated: <strong class="text-slate-900" x-text="students.length"></strong>
                            </span>
                            <span class="rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                Assessments Completed: <strong class="text-slate-900" x-text="computedCompletedCount()"></strong>
                            </span>
                            <span class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                                Passed: <strong class="text-emerald-950" x-text="computedPassedCount()"></strong>
                            </span>
                            <span class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800">
                                Failed: <strong class="text-rose-950" x-text="computedFailedCount()"></strong>
                            </span>
                            <span class="rounded-xl border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800">
                                Class Average: <strong class="text-sky-950" x-text="computedAverage()"></strong>
                            </span>
                        </div>
                    </div>

                    <div class="grid gap-4 border-b border-slate-100 pb-5 sm:grid-cols-3">
                        <div>
                            <label for="total_score" class="mb-1 block text-xs font-semibold text-slate-700">Total Score (maximum points) <span class="text-rose-500">*</span></label>
                            <input id="total_score" name="total_score" type="number" min="0.01" max="9999.99" step="0.01"
                                   x-model.number="totalScore" required placeholder="e.g. 100"
                                   class="block w-full rounded-lg border border-slate-200 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-hidden">
                            @error('total_score')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="total_questions" class="mb-1 block text-xs font-semibold text-slate-700">Total Questions <span class="text-rose-500">*</span></label>
                            <input id="total_questions" name="total_questions" type="number" min="1" max="10000" step="1"
                                   x-model.number="totalQuestions" required placeholder="e.g. 25"
                                   class="block w-full rounded-lg border border-slate-200 p-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:outline-hidden">
                            @error('total_questions')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="passing_percentage" class="mb-1 block text-xs font-semibold text-slate-700">Passing Percentage <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input id="passing_percentage" name="passing_percentage" type="number" min="0" max="100" step="0.1"
                                       x-model.number="passingPercentage" required
                                       class="block w-full rounded-lg border border-slate-200 p-2.5 pr-9 text-sm text-slate-900 focus:border-emerald-500 focus:outline-hidden">
                                <span class="absolute inset-y-0 right-3 flex items-center text-sm text-slate-500">%</span>
                            </div>
                            @error('passing_percentage')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Students Input Table -->
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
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
                                        <td colspan="6" class="p-8 text-center text-xs text-slate-500">
                                            No students added yet. Select <strong>Add Student Row</strong> to enter student results.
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
                                                   class="block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-900 focus:border-emerald-500 focus:outline-hidden">
                                        </td>
                                        <td class="p-3">
                                            <input type="number" 
                                                   :name="'students[' + index + '][score]'"
                                                   x-model.number="student.score"
                                                   step="0.5"
                                                   min="0"
                                                   :max="totalScore || null"
                                                   required
                                                   class="block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-900 focus:border-emerald-500 focus:outline-hidden">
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
                                                    class="text-slate-400 hover:text-rose-600 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Add Row Button -->
                    <div class="flex items-center justify-between pt-2">
                        <button type="button" 
                                @click="addRow()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Student Row
                        </button>

                    </div>
                </div>
                </details>

                <!-- Submit Button -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('teacher.implementations.index') }}" 
                       class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                        Cancel
                    </a>

                    <button type="submit" 
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-6 py-3 shadow-xs transition-colors">
                        Save Implementation &amp; Generate Analytics
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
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
