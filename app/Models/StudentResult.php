<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_implementation_id',
        'student_identifier',
        'score',
        'max_score',
        'total_questions',
        'percentage',
        'status',
        'result',
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            if (empty($model->total_questions) || (int)$model->total_questions <= 0) {
                $model->total_questions = $model->classroomImplementation?->total_questions ?? 100;
            }

            $implementation = $model->classroomImplementation;
            if (empty($model->max_score) || (float) $model->max_score <= 0) {
                $model->max_score = $implementation?->total_score ?? $model->total_questions;
            }

            $totalScore = (float) ($model->max_score ?: $model->total_questions);
            if (empty($model->percentage) && $totalScore > 0) {
                $model->percentage = round(((float)$model->score / $totalScore) * 100, 2);
            }

            if (empty($model->status)) {
                $passingPercentage = (float) ($implementation?->passing_percentage ?? 70);
                $model->status = ((float)$model->percentage >= $passingPercentage) ? 'Passed' : 'Failed';
            }

            if (empty($model->result)) {
                $model->result = strtolower($model->status);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'total_questions' => 'integer',
            'percentage' => 'decimal:2',
        ];
    }

    public function classroomImplementation()
    {
        return $this->belongsTo(
            ClassroomImplementation::class,
            'classroom_implementation_id'
        );
    }
}
