<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $attributes = [
        'status' => 'draft',
    ];

    protected $fillable = [
        'trainer_id',
        'parent_id',
        'title',
        'description',
        'learning_objectives',
        'target_participants',
        'estimated_duration',
        'status',
        'version',
    ];

    public function parentCourse()
    {
        return $this->belongsTo(Course::class, 'parent_id');
    }

    public function subVersions()
    {
        return $this->hasMany(Course::class, 'parent_id')->orderBy('version', 'desc');
    }

    public function isMainCourse(): bool
    {
        return is_null($this->parent_id);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeForTrainer(Builder $query, $trainerOrId = null): Builder
    {
        if ($trainerOrId instanceof User) {
            return $query->whereIn('trainer_id', $trainerOrId->accessibleTrainerIds());
        }

        if (is_numeric($trainerOrId)) {
            $user = User::find($trainerOrId);
            return $query->whereIn('trainer_id', $user ? $user->accessibleTrainerIds() : [$trainerOrId]);
        }

        $user = auth()->user();
        if ($user) {
            return $query->whereIn('trainer_id', $user->accessibleTrainerIds());
        }

        return $query;
    }

    /**
     * The DRR Trainer who created this course.
     */
    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    /**
     * Modules belonging to this course.
     */
    public function modules()
    {
        return $this->hasMany(Module::class, 'course_id')
            ->orderBy('sequence');
    }

    /**
     * Workshops associated with this course.
     */
    public function workshops()
    {
        return $this->hasMany(Workshop::class, 'course_id');
    }

    public function selfPacedWorkshop()
    {
        return $this->hasOne(Workshop::class, 'self_paced_course_id');
    }

    /**
     * Determine whether every module in the course has a published, valid quiz.
     */
    public function hasReadyModuleQuizzes(): bool
    {
        $modules = $this->modules()
            ->with('quiz.questions.choices')
            ->get();

        if ($modules->isEmpty()) {
            return false;
        }

        return $modules->every(fn (Module $module): bool => $this->isModuleQuizReady($module));
    }

    /**
     * Determine whether the complete course is ready to be published.
     */
    public function isPublicationReady(): bool
    {
        if (! filled($this->title)
            || ! filled($this->description)
            || ! filled($this->learning_objectives)
            || ! filled($this->target_participants)
            || (int) $this->estimated_duration < 1
        ) {
            return false;
        }

        $modules = $this->modules()
            ->with(['quiz.questions.choices', 'materials'])
            ->get();

        if ($modules->isEmpty()) {
            return false;
        }

        return $modules->every(function (Module $module): bool {
            if (! filled($module->title)
                || ! filled($module->description)
                || ! filled($module->learning_objectives)
                || (int) $module->estimated_duration < 1
                || $module->materials->isEmpty()
            ) {
                return false;
            }

            return $this->isModuleQuizReady($module);
        });
    }

    /**
     * Return a human-readable list of items preventing publication.
     */
    public function publicationMissingItems(): array
    {
        $missing = [];

        if (! filled($this->title) || ! filled($this->description)
            || ! filled($this->learning_objectives) || ! filled($this->target_participants)
            || (int) $this->estimated_duration < 1
        ) {
            $missing[] = 'Complete the course details.';
        }

        $modules = $this->modules()
            ->with(['quiz.questions.choices', 'materials'])
            ->get();

        if ($modules->isEmpty()) {
            $missing[] = 'Add at least one course module.';
            return $missing;
        }

        foreach ($modules as $module) {
            $moduleLabel = filled($module->title) ? $module->title : 'Unnamed module';

            if (! filled($module->description)) {
                $missing[] = $moduleLabel . ': add a module description.';
            }
            if (! filled($module->learning_objectives)) {
                $missing[] = $moduleLabel . ': add learning objectives.';
            }
            if ((int) $module->estimated_duration < 1) {
                $missing[] = $moduleLabel . ': set an estimated duration.';
            }
            if ($module->materials->isEmpty()) {
                $missing[] = $moduleLabel . ': add at least one training material.';
            }
            if (! $this->isModuleQuizReady($module)) {
                $missing[] = $moduleLabel . ': add complete quiz questions and answers.';
            }
        }

        return array_values(array_unique($missing));
    }

    /**
     * Return modules whose quiz is missing, unpublished, or has incomplete questions.
     *
     * @return \Illuminate\Support\Collection<int, Module>
     */
    public function incompleteQuizModules()
    {
        return $this->modules()
            ->with('quiz.questions.choices')
            ->get()
            ->reject(fn (Module $module): bool => $this->isModuleQuizReady($module))
            ->values();
    }

    public function isModuleQuizReady(Module $module): bool
    {
        $quiz = $module->quiz;

        return (bool) ($quiz
            && $quiz->is_published
            && $quiz->questions->isNotEmpty()
            && $quiz->questions->every(function ($question): bool {
                if ($question->question_type === 'fill_blank') {
                    return $question->choices->where('is_correct', true)->isNotEmpty();
                }

                return $question->choices->count() >= 2
                    && $question->choices->where('is_correct', true)->count() === 1;
            }));
    }
}
