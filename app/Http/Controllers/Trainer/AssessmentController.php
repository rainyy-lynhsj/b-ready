<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Choice;
use App\Models\Question;
use App\Models\Workshop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function edit(Workshop $workshop): View
    {
        $this->authorizeTrainer($workshop);
        $assessment = $workshop->assessment ?? $this->ensureAssessment($workshop);
        $assessment->load('questions.choices');

        return view('trainer.assessments.edit', compact('workshop', 'assessment'));
    }

    public function update(Request $request, Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);
        $assessment = $workshop->assessment ?? $this->ensureAssessment($workshop);

        if ($assessment->attempts()->exists()) {
            return back()->withErrors([
                'assessment' => 'This final assessment cannot be changed after a teacher has attempted it.',
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'passing_score' => ['required', 'integer', 'min:1', 'max:100'],
            'time_limit' => ['required', 'integer', 'min:1'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:20'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question_text' => ['required', 'string', 'max:5000'],
            'questions.*.points' => ['required', 'integer', 'min:1'],
            'questions.*.type' => ['nullable', 'in:multiple_choice,true_false,fill_blank'],
            'questions.*.choices' => ['nullable', 'array', 'size:4'],
            'questions.*.choices.*.text' => ['nullable', 'string', 'max:1000'],
            'questions.*.choices.*.choice_text' => ['nullable', 'string', 'max:1000'],
            'questions.*.correct_choice' => ['nullable', 'integer', 'between:0,3'],
            'questions.*.true_false_answer' => ['nullable', 'in:True,False'],
            'questions.*.accepted_answers' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach ($validated['questions'] as $questionIndex => $questionData) {
            $questionType = $questionData['type'] ?? 'multiple_choice';

            if ($questionType === 'fill_blank') {
                $acceptedAnswers = preg_split('/\r\n|\r|\n/', (string) ($questionData['accepted_answers'] ?? '')) ?: [];
                if (! collect($acceptedAnswers)->map(fn ($answer) => trim($answer))->filter()->isNotEmpty()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        "questions.$questionIndex.accepted_answers" => 'Enter at least one accepted answer.',
                    ]);
                }
            }

            if ($questionType === 'multiple_choice') {
                foreach (($questionData['choices'] ?? []) as $choiceIndex => $choiceData) {
                    $choiceText = trim($choiceData['choice_text'] ?? $choiceData['text'] ?? '');
                    if ($choiceText === '') {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            "questions.$questionIndex.choices.$choiceIndex.choice_text" => 'Enter text for every answer choice.',
                        ]);
                    }
                }
            }
        }

        DB::transaction(function () use ($assessment, $validated) {
            $assessment->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'passing_score' => $validated['passing_score'],
                'time_limit' => $validated['time_limit'],
                'max_attempts' => $validated['max_attempts'],
                'is_published' => true,
            ]);

            $assessment->questions()->delete();

            foreach ($validated['questions'] as $questionIndex => $questionData) {
                $questionType = $questionData['type'] ?? 'multiple_choice';
                $question = $assessment->questions()->create([
                    'question_text' => $questionData['question_text'],
                    'question_type' => $questionType,
                    'points' => $questionData['points'],
                    'sequence' => $questionIndex + 1,
                ]);

                if ($questionType === 'true_false') {
                    $correctAnswer = $questionData['true_false_answer'] ?? 'True';
                    foreach (['True', 'False'] as $choiceIndex => $choiceText) {
                        $question->choices()->create([
                            'choice_text' => $choiceText,
                            'is_correct' => $choiceText === $correctAnswer,
                            'sequence' => $choiceIndex + 1,
                        ]);
                    }
                    continue;
                }

                if ($questionType === 'fill_blank') {
                    $acceptedAnswers = preg_split('/\r\n|\r|\n/', (string) ($questionData['accepted_answers'] ?? ''))
                        ?: [];
                    foreach (array_filter(array_map('trim', $acceptedAnswers)) as $choiceIndex => $answerText) {
                        $question->choices()->create([
                            'choice_text' => $answerText,
                            'is_correct' => true,
                            'sequence' => $choiceIndex + 1,
                        ]);
                    }
                    continue;
                }

                foreach (($questionData['choices'] ?? []) as $choiceIndex => $choiceData) {
                    $choiceText = $choiceData['choice_text']
                        ?? $choiceData['text']
                        ?? '';
                    $question->choices()->create([
                        'choice_text' => $choiceText,
                        'is_correct' => $choiceIndex === (int) ($questionData['correct_choice'] ?? 0),
                        'sequence' => $choiceIndex + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('trainer.workshops.assessment.edit', $workshop)
            ->with('success', 'Final assessment saved successfully.');
    }

    private function ensureAssessment(Workshop $workshop): Assessment
    {
        return Assessment::firstOrCreate(
            [
                'workshop_id' => $workshop->id,
                'module_id' => null,
            ],
            [
                'trainer_id' => $workshop->trainer_id,
                'title' => 'Final Examination: '.$workshop->title,
                'description' => 'Comprehensive final competency examination.',
                'passing_score' => 75,
                'time_limit' => 30,
                'max_attempts' => 3,
                'is_published' => false,
            ]
        );
    }

    private function authorizeTrainer(Workshop $workshop): void
    {
        $accessibleIds = auth()->user()->accessibleTrainerIds();
        abort_unless(in_array((int) $workshop->trainer_id, $accessibleIds, true), 404);
    }
}
