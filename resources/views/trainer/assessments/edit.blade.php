<x-layouts.trainer>
    <x-slot name="title">Final Assessment — B-READY</x-slot>

    <div class="border-b border-slate-200/80 bg-white">
        <div class="w-full px-4 py-7 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-2 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('trainer.workshops.index') }}" class="font-medium hover:text-emerald-700">Workshops</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('trainer.workshops.show', $workshop) }}" class="max-w-xs truncate font-medium hover:text-emerald-700">{{ $workshop->title }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="font-semibold text-slate-800">Final assessment</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Final Assessment</h1>
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $workshop->status === 'published' ? 'bg-emerald-100 text-emerald-800' : ($workshop->status === 'unpublished' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800') }}">
                    {{ ucfirst($workshop->status) }}
                </span>
            </div>
            <p class="mt-1 text-sm text-slate-500">Workshop: {{ $workshop->title }}</p>
        </div>
    </div>

    @include('trainer.workshops._navigation', ['workshop' => $workshop, 'activeTab' => 'assessment'])

    <div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $questionData = old('questions');
            if (! is_array($questionData)) {
                $questionData = $assessment->questions->map(function ($question) {
                    $choices = $question->choices->values();
                    return [
                        'type' => $question->question_type ?: 'multiple_choice',
                        'question_text' => $question->question_text,
                        'points' => $question->points,
                        'choices' => $choices->take(4)->map(fn ($choice) => ['choice_text' => $choice->choice_text])->values()->all(),
                        'correct_choice' => max(0, $choices->take(4)->search(fn ($choice) => $choice->is_correct)),
                        'true_false_answer' => $choices->first(fn ($choice) => $choice->is_correct)?->choice_text ?? 'True',
                        'accepted_answers' => $choices->where('is_correct', true)->pluck('choice_text')->implode("\n"),
                    ];
                })->values()->all();
            }
        @endphp
        <form method="POST" action="{{ route('trainer.workshops.assessment.update', $workshop) }}"
              class="space-y-6">
            @csrf
            @method('PUT')

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Assessment Title</label>
                        <input name="title" value="{{ old('title', $assessment->title) }}" required
                               class="block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Passing Score (%)</label>
                        <input type="number" name="passing_score" min="1" max="100"
                               value="{{ old('passing_score', $assessment->passing_score) }}" required
                               class="block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Time Limit (minutes)</label>
                        <input type="number" name="time_limit" min="1"
                               value="{{ old('time_limit', $assessment->time_limit) }}" required
                               class="block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Maximum Attempts</label>
                        <input type="number" name="max_attempts" min="1" max="20"
                               value="{{ old('max_attempts', $assessment->max_attempts) }}" required
                               class="block w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-semibold text-slate-800">Description</label>
                        <textarea name="description" rows="3" class="block w-full rounded-xl border-slate-300 text-sm">{{ old('description', $assessment->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                <div class="pb-4 border-b border-slate-100">
                    <h2 class="text-base font-bold text-slate-900">Quiz questions</h2>
                    <p class="text-xs text-slate-500">Choose multiple choice, true/false, or fill in the blank for each question.</p>
                </div>

                <div id="assessment-questions" class="space-y-5">
                    @foreach ($questionData as $questionIndex => $question)
                        <fieldset class="question-card space-y-4 rounded-2xl border border-slate-200 bg-slate-50/40 p-5">
                            <div class="flex items-center justify-between gap-3">
                                <legend class="font-bold text-sm text-slate-900">Question {{ $loop->iteration }}</legend>
                                <button type="button" class="remove-question text-xs font-semibold text-rose-600 hover:text-rose-800">Remove</button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Question type</label>
                                    <select name="questions[{{ $questionIndex }}][type]" class="question-type block w-full rounded-xl border-slate-300 bg-white text-sm">
                                        <option value="multiple_choice" @selected(($question['type'] ?? 'multiple_choice') === 'multiple_choice')>Multiple choice</option>
                                        <option value="true_false" @selected(($question['type'] ?? '') === 'true_false')>True / False</option>
                                        <option value="fill_blank" @selected(($question['type'] ?? '') === 'fill_blank')>Fill in the blank</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Points</label>
                                    <input type="number" name="questions[{{ $questionIndex }}][points]" min="1" required value="{{ $question['points'] ?? 1 }}" class="block w-full rounded-xl border-slate-300 bg-white text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Question text</label>
                                <textarea name="questions[{{ $questionIndex }}][question_text]" rows="3" required draggable="false" class="quiz-auto-grow block w-full resize-none rounded-xl border-slate-300 bg-white text-sm">{{ $question['question_text'] ?? '' }}</textarea>
                            </div>
                            <div data-question-type="multiple_choice" class="question-type-fields grid gap-3 sm:grid-cols-2">
                                @foreach (range(0, 3) as $choiceIndex)
                                    <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3.5 py-2 has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50/60">
                                        <input type="radio" name="questions[{{ $questionIndex }}][correct_choice]" value="{{ $choiceIndex }}" required
                                               {{ (int) ($question['correct_choice'] ?? 0) === $choiceIndex ? 'checked' : '' }} class="text-emerald-600">
                                        <input type="text" name="questions[{{ $questionIndex }}][choices][{{ $choiceIndex }}][text]" required maxlength="1000"
                                               value="{{ $question['choices'][$choiceIndex]['choice_text'] ?? '' }}" placeholder="Option {{ $choiceIndex + 1 }}" class="min-w-0 flex-1 border-0 p-0 text-sm focus:ring-0">
                                    </div>
                                @endforeach
                            </div>
                            <div data-question-type="true_false" class="question-type-fields hidden">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Correct answer</label>
                                <select name="questions[{{ $questionIndex }}][true_false_answer]" disabled class="block w-full max-w-xs rounded-xl border-slate-300 bg-white text-sm">
                                    <option value="True" @selected(($question['true_false_answer'] ?? 'True') === 'True')>True</option>
                                    <option value="False" @selected(($question['true_false_answer'] ?? 'True') === 'False')>False</option>
                                </select>
                            </div>
                            <div data-question-type="fill_blank" class="question-type-fields hidden">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Accepted answers</label>
                                <textarea name="questions[{{ $questionIndex }}][accepted_answers]" rows="3" disabled placeholder="One accepted answer per line" class="block w-full rounded-xl border-slate-300 bg-white text-sm">{{ $question['accepted_answers'] ?? '' }}</textarea>
                                <p class="mt-1 text-xs text-slate-500">Learner answers ignore case and extra spaces.</p>
                            </div>
                        </fieldset>
                    @endforeach
                </div>

                <template id="assessment-question-template">
                    <fieldset class="question-card space-y-4 rounded-2xl border border-slate-200 bg-slate-50/40 p-5">
                        <div class="flex items-center justify-between gap-3">
                            <legend class="font-bold text-sm text-slate-900">Question</legend>
                            <button type="button" class="remove-question text-xs font-semibold text-rose-600 hover:text-rose-800">Remove</button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Question type</label>
                                <select name="questions[__QUESTION__][type]" class="question-type block w-full rounded-xl border-slate-300 bg-white text-sm">
                                    <option value="multiple_choice">Multiple choice</option>
                                    <option value="true_false">True / False</option>
                                    <option value="fill_blank">Fill in the blank</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Points</label>
                                <input type="number" name="questions[__QUESTION__][points]" min="1" required value="1" class="block w-full rounded-xl border-slate-300 bg-white text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Question text</label>
                            <textarea name="questions[__QUESTION__][question_text]" rows="3" required class="block w-full rounded-xl border-slate-300 bg-white text-sm"></textarea>
                        </div>
                        <div data-question-type="multiple_choice" class="question-type-fields grid gap-3 sm:grid-cols-2">
                            @foreach (range(0, 3) as $choiceIndex)
                                <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3.5 py-2 has-[:checked]:border-emerald-400 has-[:checked]:bg-emerald-50/60">
                                    <input type="radio" name="questions[__QUESTION__][correct_choice]" value="{{ $choiceIndex }}" required class="text-emerald-600">
                                    <input type="text" name="questions[__QUESTION__][choices][{{ $choiceIndex }}][text]" required maxlength="1000" placeholder="Option {{ $choiceIndex + 1 }}" class="min-w-0 flex-1 border-0 p-0 text-sm focus:ring-0">
                                </div>
                            @endforeach
                        </div>
                        <div data-question-type="true_false" class="question-type-fields hidden">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Correct answer</label>
                            <select name="questions[__QUESTION__][true_false_answer]" disabled class="block w-full max-w-xs rounded-xl border-slate-300 bg-white text-sm">
                                <option value="True">True</option>
                                <option value="False">False</option>
                            </select>
                        </div>
                        <div data-question-type="fill_blank" class="question-type-fields hidden">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Accepted answers</label>
                            <textarea name="questions[__QUESTION__][accepted_answers]" rows="3" disabled placeholder="One accepted answer per line" class="block w-full rounded-xl border-slate-300 bg-white text-sm"></textarea>
                        </div>
                    </fieldset>
                </template>

                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="button" id="add-assessment-question" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                        + Add question
                    </button>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    Save Final Assessment
                </button>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const questions = document.getElementById('assessment-questions');
            const template = document.getElementById('assessment-question-template');
            let questionIndex = {{ count($questionData) }};

            const updateQuestionType = (card) => {
                const selectedType = card.querySelector('.question-type').value;
                card.querySelectorAll('.question-type-fields').forEach((section) => {
                    const active = section.dataset.questionType === selectedType;
                    section.classList.toggle('hidden', !active);
                    section.querySelectorAll('input, select, textarea').forEach((field) => {
                        field.disabled = !active;
                        if (active) {
                            field.required = field.type === 'radio' || field.name?.includes('[text]') || field.tagName === 'TEXTAREA';
                        }
                    });
                });
            };

            questions.querySelectorAll('.question-card').forEach(updateQuestionType);
            questions.addEventListener('change', (event) => {
                if (event.target.matches('.question-type')) {
                    updateQuestionType(event.target.closest('.question-card'));
                }
            });

            document.getElementById('add-assessment-question').addEventListener('click', () => {
                const html = template.innerHTML.replaceAll('__QUESTION__', String(questionIndex++));
                questions.insertAdjacentHTML('beforeend', html);
                updateQuestionType(questions.lastElementChild);
            });

            questions.addEventListener('click', (event) => {
                if (event.target.closest('.remove-question')) {
                    const cards = questions.querySelectorAll('.question-card');
                    if (cards.length > 1) {
                        event.target.closest('.question-card').remove();
                    }
                }
            });
        })();
    </script>
</x-layouts.trainer>
