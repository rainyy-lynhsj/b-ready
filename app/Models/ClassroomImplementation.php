<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassroomImplementation extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'user_id',
        'workshop_id',
        'classroom_package_id',
        'implementation_date',
        'total_score',
        'total_questions',
        'passing_percentage',
        'status',
        'students_participated',
        'students_completed_assessment',
        'students_passed',
        'students_failed',
        'teacher_reflection',
        'remarks',
        'supporting_record',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $implementation) {
            if (empty($implementation->user_id) && ! empty($implementation->teacher_id)) {
                $implementation->user_id = $implementation->teacher_id;
            } elseif (empty($implementation->teacher_id) && ! empty($implementation->user_id)) {
                $implementation->teacher_id = $implementation->user_id;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'implementation_date' => 'date',
            'total_score' => 'decimal:2',
            'total_questions' => 'integer',
            'passing_percentage' => 'decimal:2',
            'students_participated' => 'integer',
            'students_completed_assessment' => 'integer',
            'students_passed' => 'integer',
            'students_failed' => 'integer',
        ];
    }

    public function teacher()
    {
        return $this->belongsTo(
            User::class,
            'teacher_id'
        );
    }

    public function workshop()
    {
        return $this->belongsTo(
            Workshop::class,
            'workshop_id'
        );
    }

    public function classroomPackage()
    {
        return $this->belongsTo(
            ClassroomPackage::class,
            'classroom_package_id'
        );
    }

    public function studentResults()
    {
        return $this->hasMany(
            StudentResult::class,
            'classroom_implementation_id'
        );
    }

    public function getTotalStudentsReachedAttribute(): int
    {
        return (int) $this->students_participated;
    }

    public function getStudentsCompletedAttribute(): int
    {
        return (int) $this->students_completed_assessment;
    }

    public function getClassAveragePercentageAttribute(): float
    {
        return (float) round($this->studentResults()->avg('percentage') ?? 0.0, 2);
    }
}
