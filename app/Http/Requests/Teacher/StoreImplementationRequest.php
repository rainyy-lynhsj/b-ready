<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;

class StoreImplementationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'teacher';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'workshop_id' => ['required', 'integer', 'exists:workshops,id'],
            'classroom_package_id' => ['required', 'integer', 'exists:classroom_packages,id'],
            'implementation_date' => ['required', 'date', 'before_or_equal:today'],
            'total_score' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'total_questions' => ['required', 'integer', 'min:1', 'max:10000'],
            'passing_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'teacher_reflection' => ['nullable', 'string', 'max:5000'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'supporting_record' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xlsx', 'max:10240'],
            'students' => ['required', 'array', 'min:1'],
            'students.*.student_identifier' => ['required', 'string', 'max:255'],
            'students.*.score' => ['required', 'numeric', 'min:0', 'max:9999.99'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $students = $this->input('students', []);
            if (! is_array($students)) {
                return;
            }

            foreach ($students as $index => $student) {
                if (! is_array($student)) {
                    continue;
                }

                $score = $student['score'] ?? null;
                $totalScore = $this->input('total_score');

                if (is_numeric($score) && is_numeric($totalScore) && (float) $score > (float) $totalScore) {
                    $validator->errors()->add(
                        "students.$index.score",
                        'A student score cannot be greater than the total possible score.'
                    );
                }
            }
        });
    }

    /**
     * Custom message definitions.
     */
    public function messages(): array
    {
        return [
            'workshop_id.required' => 'Please select the associated workshop.',
            'classroom_package_id.required' => 'A valid classroom package is required.',
            'implementation_date.required' => 'The implementation date is required.',
            'implementation_date.before_or_equal' => 'The implementation date cannot be in the future.',
            'total_score.required' => 'Enter the maximum possible score for the assessment.',
            'total_score.min' => 'The maximum possible score must be greater than zero.',
            'total_questions.required' => 'Enter the total number of assessment questions.',
            'total_questions.integer' => 'The total number of questions must be a whole number.',
            'total_questions.min' => 'The total number of questions must be at least one.',
            'passing_percentage.required' => 'Enter the percentage required to pass.',
            'passing_percentage.min' => 'The passing percentage cannot be below zero.',
            'passing_percentage.max' => 'The passing percentage cannot be above 100.',
            'students.required' => 'You must record at least one student result.',
            'students.min' => 'You must record at least one student result.',
            'students.*.student_identifier.required' => 'Every student must have an identifier (Name, LRN, or ID).',
            'students.*.score.required' => 'A score is required for each student.',
            'students.*.score.numeric' => 'Scores must be valid numbers.',
            'students.*.score.min' => 'Scores cannot be negative.',
        ];
    }
}
