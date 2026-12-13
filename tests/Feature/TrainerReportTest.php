<?php

use App\Models\User;

beforeEach(function () {
    $this->seed();
});

test('trainer report hub exposes all eight required reports', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();

    $this->actingAs($trainer)
        ->get(route('trainer.reports'))
        ->assertOk()
        ->assertSee('Workshops and training')
        ->assertSee('Completion and classroom outcomes')
        ->assertSee('View module quizzes')
        ->assertSee('Teacher Enrollment')
        ->assertSee('Workshop Participation')
        ->assertSee('Teacher Training Progress')
        ->assertSee('Teacher Assessment')
        ->assertSee('Training Completion')
        ->assertSee('Teacher Certification')
        ->assertSee('Classroom Implementation')
        ->assertSee('Student Learning Outcomes');

    foreach ([
        'enrollment',
        'participation',
        'progress',
        'assessments',
        'completion',
        'certifications',
        'classroom',
        'student-outcomes',
    ] as $type) {
        $this->actingAs($trainer)
            ->get(route('trainer.reports.show', $type))
            ->assertOk();
    }

    $this->get(route('trainer.reports.show', ['type' => 'progress', 'workshop_id' => 999999]))
        ->assertOk()
        ->assertSee('Clear filters')
        ->assertSee('No records match these filters.')
        ->assertDontSee('name="from"', false);

    $this->get(route('trainer.reports.show', 'assessments'))
        ->assertOk()
        ->assertSee('name="from"', false)
        ->assertSee('name="to"', false);
});

test('teachers cannot access trainer report routes', function () {
    $teacher = User::where('email', 'teacher@example.com')->firstOrFail();

    $this->actingAs($teacher)
        ->get(route('trainer.reports'))
        ->assertForbidden();

    $this->actingAs($teacher)
        ->get(route('trainer.reports.show', 'progress'))
        ->assertForbidden();
});

test('trainer report pass rate displays zero when no assessments have been attempted', function () {
    $trainer = User::factory()->create([
        'role' => 'trainer',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($trainer)
        ->get(route('trainer.reports'))
        ->assertOk()
        ->assertSee('Assessment pass rate')
        ->assertSee('0%')
        ->assertDontSee('No attempts');
});
