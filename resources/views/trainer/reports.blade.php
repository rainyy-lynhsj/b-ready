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

    <div class="mx-auto max-w-7xl space-y-5 px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Trainer Reports</h1>
                <p class="mt-1 text-sm text-slate-600">Choose a report to review workshop activity, scores, or classroom outcomes.</p>
            </div>
            <a href="#module-quiz-results" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-50">View module quizzes</a>
        </header>

        <dl class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200 sm:grid-cols-4">
            @foreach ([
                'Workshops' => $workshops->count(),
                'Assessment attempts' => $totalTakers,
                'Passed attempts' => $passedCount,
                'Assessment pass rate' => $totalTakers > 0 ? $passingRate.'%' : 'No attempts',
            ] as $label => $value)
                <div class="bg-white px-4 py-3.5 sm:px-5">
                    <dt class="text-xs font-medium text-slate-600">{{ $label }}</dt>
                    <dd class="mt-1 text-lg font-bold tabular-nums text-slate-950">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="grid items-start gap-4 xl:grid-cols-2">
            @foreach ($reportGroups as $heading => $reports)
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                    <h2 class="border-b border-slate-100 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 sm:px-5">{{ $heading }}</h2>
                    <ul class="divide-y divide-slate-100">
                        @foreach ($reports as $type => [$label, $description])
                            <li>
                                <a href="{{ route('trainer.reports.show', $type) }}" class="group flex items-center justify-between gap-3 px-4 py-3 transition hover:bg-emerald-50 sm:px-5">
                                    <span>
                                        <span class="block text-sm font-semibold text-slate-900 group-hover:text-emerald-800">{{ $label }}</span>
                                        <span class="mt-0.5 block text-xs leading-5 text-slate-600">{{ $description }}</span>
                                    </span>
                                    <span aria-hidden="true" class="text-base text-emerald-700">&rarr;</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>

        <section id="module-quiz-results" class="scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-bold text-slate-900">Module Quiz Submissions</h2>
            </div>
            @if ($moduleQuizAttempts->isEmpty())
                <p class="px-6 py-8 text-sm text-slate-500">No module quiz submissions have been recorded for your workshops.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($moduleQuizAttempts as $attempt)
                        <article class="px-6 py-5">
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
                            <details class="mt-4">
                                <summary class="cursor-pointer text-sm font-semibold text-indigo-700">Review submitted answers</summary>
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
