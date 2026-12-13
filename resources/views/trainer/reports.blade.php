<x-layouts.trainer>
    <x-slot name="title">Trainer Reports</x-slot>

    @php
        $reportGroups = [
            'Workshops and training' => [
                'enrollment' => ['Teacher Enrollment', 'See who registered and when.'],
                'participation' => ['Workshop Participation', 'Check the participation status of registered teachers.'],
                'progress' => ['Teacher Training Progress', 'See how many required modules each teacher has finished.'],
                'assessments' => ['Teacher Assessment Results', 'Review workshop scores and pass or fail results.'],
            ],
            'Completion and classroom outcomes' => [
                'completion' => ['Training Completion', 'See completion records tied to workshop certificates.'],
                'certifications' => ['Teacher Certification', 'Find certificate numbers and approval status.'],
                'classroom' => ['Classroom Implementation', 'See classroom activities and how many students took part.'],
                'student-outcomes' => ['Student Learning Outcomes', 'Review student assessment scores by classroom activity.'],
            ],
        ];
    @endphp

    <div class="w-full space-y-6 px-4 py-6 sm:px-6 lg:px-6">
        <header class="flex flex-col gap-4 rounded-2xl border border-slate-200/80 bg-white px-5 py-6 shadow-xs sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Trainer Reports</h1>
                <p class="mt-1 text-sm text-slate-600">Choose a report to review workshop activity, scores, or classroom outcomes.</p>
            </div>
            <button type="button"
                    onclick="document.getElementById('module-quiz-results')?.scrollIntoView({ behavior: 'smooth', block: 'start' });"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-bold text-emerald-800 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-100 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/></svg>
                View module quizzes
            </button>
        </header>

        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                'Workshops' => $workshops->count(),
                'Assessment attempts' => $totalTakers,
                'Passed attempts' => $passedCount,
                'Assessment pass rate' => $totalTakers > 0 ? $passingRate.'%' : 'No attempts',
            ] as $label => $value)
                <div class="rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</dt>
                    <dd class="mt-2 text-2xl font-extrabold tabular-nums text-slate-950">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="grid items-start gap-6 xl:grid-cols-2">
            @foreach ($reportGroups as $heading => $reports)
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs transition-all duration-200 hover:border-emerald-200 hover:shadow-md">
                    <h2 class="border-b border-slate-100 px-5 py-4 text-sm font-bold text-slate-900">{{ $heading }}</h2>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($reports as $type => [$label, $description])
                            <li>
                                <a href="{{ route('trainer.reports.show', $type) }}" class="group flex items-center justify-between gap-4 px-5 py-4 transition-all duration-200 hover:bg-emerald-50/80">
                                    <span>
                                        <span class="block text-sm font-bold text-slate-900 group-hover:text-emerald-800">{{ $label }}</span>
                                        <span class="mt-0.5 block text-xs leading-5 text-slate-600">{{ $description }}</span>
                                    </span>
                                    <span aria-hidden="true" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-sm text-emerald-700 transition-all duration-200 group-hover:translate-x-0.5 group-hover:border-emerald-200 group-hover:bg-emerald-100 group-hover:shadow-sm">&rarr;</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>

        <section id="module-quiz-results" class="scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900 sm:text-lg">Module Quiz Submissions</h2>
                    <p class="mt-1 text-xs text-slate-500">Review submitted answers and quiz outcomes.</p>
                </div>
                <span class="shrink-0 rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $moduleQuizAttempts->count() }} submissions</span>
            </div>
            @if ($moduleQuizAttempts->isEmpty())
                <div class="px-6 py-10 text-center">
                    <p class="text-sm font-semibold text-slate-700">No module quiz submissions yet</p>
                    <p class="mt-1 text-xs text-slate-500">Results will appear here after teachers submit their workshop quizzes.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($moduleQuizAttempts as $attempt)
                        <article class="px-6 py-5 transition-colors duration-200 hover:bg-slate-50/70">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-semibold text-slate-900">{{ $attempt->assessment->module->title }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $attempt->teacher->name ?? 'Teacher' }} ·
                                        {{ $attempt->assessment->module->course->title }} · Attempt #{{ $attempt->attempt_number }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-slate-900">{{ $attempt->score }} points ({{ number_format($attempt->percentage, 1) }}%)</p>
                                    <span class="text-xs font-semibold {{ $attempt->result === 'passed' ? 'text-emerald-700' : 'text-rose-700' }}">{{ ucfirst($attempt->result) }}</span>
                                </div>
                            </div>
                            <details class="mt-4 rounded-xl">
                                <summary class="cursor-pointer rounded-lg px-3 py-2 text-sm font-semibold text-indigo-700 transition-colors duration-200 hover:bg-indigo-50 hover:text-indigo-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-500">Review submitted answers</summary>
                                <div class="mt-3 space-y-3">
                                    @foreach ($attempt->answers as $answer)
                                        @php
                                            $correctAnswer = $answer->question->choices->firstWhere('is_correct', true)?->choice_text;
                                        @endphp
                                        <div class="rounded-xl border p-4 {{ $answer->is_correct ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/50' }}">
                                            <p class="text-sm font-semibold text-slate-900">{{ $answer->question->question_text }}</p>
                                            <p class="mt-2 text-xs text-slate-700"><strong>Submitted:</strong> {{ $answer->answer_text ?? $answer->choice?->choice_text ?? 'No answer provided' }}</p>
                                            <p class="mt-1 text-xs text-slate-700"><strong>Correct answer:</strong> {{ $correctAnswer ?? 'Not specified' }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.trainer>
