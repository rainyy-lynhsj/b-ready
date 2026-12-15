<?php

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Course;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopModule;
use App\Models\WorkshopTeacher;

beforeEach(function () {
    $this->seed();
});

test('trainers can reset exhausted failed module quiz attempts', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $teacher = User::where('email', 'teacher@example.com')->firstOrFail();
    $workshop = Workshop::where('trainer_id', $trainer->id)->firstOrFail();
    $module = $workshop->ordered_modules->firstOrFail();
    $assessment = $module->quiz()->firstOrFail();

    WorkshopTeacher::firstOrCreate(
        ['workshop_id' => $workshop->id, 'teacher_id' => $teacher->id],
        ['status' => 'registered', 'joined_at' => now()]
    );

    AssessmentAttempt::create([
        'assessment_id' => $assessment->id,
        'workshop_id' => $workshop->id,
        'teacher_id' => $teacher->id,
        'attempt_number' => 1,
        'score' => 0,
        'percentage' => 0,
        'result' => 'failed',
        'submitted_at' => now(),
    ]);

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.modules.reset-quiz', [$workshop, $module, $teacher]))
        ->assertRedirect();

    expect(AssessmentAttempt::where('assessment_id', $assessment->id)
        ->where('workshop_id', $workshop->id)
        ->where('teacher_id', $teacher->id)
        ->exists())->toBeFalse();
});

test('trainers can configure and publish a workshop final assessment', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $workshop = Workshop::where('trainer_id', $trainer->id)->firstOrFail();

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.assessment.edit', $workshop))
        ->assertOk()
        ->assertSee('Final Assessment');

    $this->actingAs($trainer)
        ->put(route('trainer.workshops.assessment.update', $workshop), [
            'title' => 'Workshop Final Competency Test',
            'description' => 'Measures teacher competency.',
            'passing_score' => 80,
            'time_limit' => 45,
            'max_attempts' => 2,
            'is_published' => '1',
            'questions' => [
                [
                    'question_text' => 'What is the safest first classroom response during an earthquake?',
                    'points' => 10,
                    'correct_choice' => 0,
                    'choices' => [
                        ['choice_text' => 'Drop, cover, and hold'],
                        ['choice_text' => 'Run outside immediately'],
                        ['choice_text' => 'Stand near windows'],
                        ['choice_text' => 'Use the elevator'],
                    ],
                ],
            ],
        ])
        ->assertRedirect(route('trainer.workshops.assessment.edit', $workshop));

    $assessment = Assessment::where('workshop_id', $workshop->id)
        ->whereNull('module_id')
        ->firstOrFail();

    expect($assessment->title)->toBe('Workshop Final Competency Test');
    expect($assessment->passing_score)->toBe(80);
    expect($assessment->max_attempts)->toBe(2);
    expect($assessment->is_published)->toBeTrue();
    expect($assessment->questions()->count())->toBe(1);
});

test('other trainers cannot view or configure a workshop assessment', function () {
    $owner = User::where('email', 'trainer@example.com')->firstOrFail();
    $workshop = Workshop::where('trainer_id', $owner->id)->firstOrFail();
    $otherTrainer = User::factory()->create(['role' => 'trainer']);

    $this->actingAs($otherTrainer)
        ->get(route('trainer.workshops.assessment.edit', $workshop))
        ->assertNotFound();
});

test('trainers can monitor teacher progress for a workshop', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $workshop = Workshop::where('trainer_id', $trainer->id)->firstOrFail();

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.progress', $workshop))
        ->assertOk()
        ->assertSee('Teacher Training Progress');
});


test('progress monitor reflects final exam publication and workshops with no required modules', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $teacher = User::factory()->create(['role' => 'teacher', 'email_verified_at' => now()]);
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $module = $course->modules()->firstOrFail();
    $module->update(['is_required' => false]);

    $start = now()->addDays(10)->startOfHour();
    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $trainer->id,
        'title' => 'Optional Modules Monitoring Workshop',
        'description' => 'A workshop whose modules are all optional.',
        'start_date' => $start,
        'end_date' => $start->copy()->addDay(),
        'registration_deadline' => $start->copy()->subDay(),
        'status' => 'published',
    ]);
    WorkshopModule::create([
        'workshop_id' => $workshop->id,
        'module_id' => $module->id,
        'sequence' => 1,
    ]);
    WorkshopTeacher::create([
        'workshop_id' => $workshop->id,
        'teacher_id' => $teacher->id,
        'user_id' => $teacher->id,
        'status' => 'registered',
        'joined_at' => now(),
    ]);
    Assessment::create([
        'workshop_id' => $workshop->id,
        'trainer_id' => $trainer->id,
        'title' => 'Optional Modules Final Assessment',
        'passing_score' => 75,
        'time_limit' => 30,
        'max_attempts' => 3,
        'is_published' => false,
    ]);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.progress', $workshop))
        ->assertOk()
        ->assertSee('0 / 0')
        ->assertSee('100% complete')
        ->assertSee('Assessment not published')
        ->assertSee('Assessment Unpublished');

    $workshop->assessment->update(['is_published' => true]);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.progress', $workshop))
        ->assertOk()
        ->assertSee('Eligible')
        ->assertSee('Assessment Pending');
});

test('assessment monitoring stays workshop-scoped and locks edits after an attempt', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $workshop = Workshop::where('trainer_id', $trainer->id)->firstOrFail();
    $otherWorkshop = Workshop::where('trainer_id', $trainer->id)
        ->where('id', '!=', $workshop->id)
        ->firstOrFail();
    $assessment = $workshop->assessment;
    $teacher = User::factory()->create(['role' => 'teacher', 'email_verified_at' => now()]);

    WorkshopTeacher::create([
        'workshop_id' => $workshop->id,
        'teacher_id' => $teacher->id,
        'user_id' => $teacher->id,
        'status' => 'registered',
        'joined_at' => now(),
    ]);

    AssessmentAttempt::create([
        'assessment_id' => $assessment->id,
        'workshop_id' => $workshop->id,
        'teacher_id' => $teacher->id,
        'attempt_number' => 1,
        'score' => 42,
        'percentage' => 42,
        'result' => 'failed',
        'started_at' => now(),
        'submitted_at' => now(),
    ]);
    AssessmentAttempt::create([
        'assessment_id' => $assessment->id,
        'workshop_id' => $otherWorkshop->id,
        'teacher_id' => $teacher->id,
        'attempt_number' => 2,
        'score' => 100,
        'percentage' => 100,
        'result' => 'passed',
        'started_at' => now(),
        'submitted_at' => now(),
    ]);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.progress', $workshop))
        ->assertOk()
        ->assertSee('Failed — 42.00%')
        ->assertSee('Attempt 1 of 1')
        ->assertDontSee('Passed — 100.00%');

    $this->actingAs($trainer)
        ->from(route('trainer.workshops.assessment.edit', $workshop))
        ->put(route('trainer.workshops.assessment.update', $workshop), [])
        ->assertRedirect(route('trainer.workshops.assessment.edit', $workshop))
        ->assertSessionHasErrors('assessment');

    expect($assessment->fresh()->title)->toBe($assessment->title);
});
