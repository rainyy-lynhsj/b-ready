<?php

use App\Models\Certification;
use App\Models\Course;
use App\Models\User;

test('a teacher registers for a published course and earns one certificate after passing the modules', function (bool $withVideo) {
    $trainer = User::factory()->create(['role' => 'trainer']);
    $teacher = User::factory()->create();
    $course = Course::create([
        'trainer_id' => $trainer->id,
        'title' => 'Self-paced safety course',
        'description' => 'Safety resources for teachers.',
        'learning_objectives' => 'Apply safe classroom practices.',
        'target_participants' => 'Teachers',
        'estimated_duration' => 30,
        'status' => 'published',
    ]);

    $modules = collect([1, 2])->map(function ($sequence) use ($course, $trainer) {
        $module = $course->modules()->create([
            'title' => "Module {$sequence}",
            'description' => 'Review the school safety guide.',
            'learning_objectives' => 'Review the safety plan.',
            'estimated_duration' => 15,
            'sequence' => $sequence,
            'is_required' => true,
        ]);
        $quiz = $module->quiz()->create([
            'trainer_id' => $trainer->id,
            'title' => "Quiz {$sequence}",
            'passing_score' => 75,
            'time_limit' => 10,
            'max_attempts' => 3,
            'is_published' => true,
        ]);
        foreach (range(1, $sequence === 1 ? 2 : 1) as $index) {
            $question = $quiz->questions()->create([
                'question_text' => "Module {$sequence} question {$index}",
                'question_type' => 'fill_blank',
                'points' => 1,
                'sequence' => $index,
            ]);
            $question->choices()->create(['choice_text' => 'safe', 'is_correct' => true, 'sequence' => 1]);
        }

        return $module;
    });

    $firstModule = $modules[0];
    $secondModule = $modules[1];
    $materials = collect(['First guide', 'Second guide'])->map(fn ($title) => $firstModule->materials()->create([
        'title' => $title,
        'type' => 'external_resource',
        'external_url' => 'https://example.com/guide',
    ]));
    $video = $withVideo ? $firstModule->materials()->create([
        'title' => 'Earthquake drill video',
        'type' => 'video',
        'file_path' => 'materials/earthquake-drill.mp4',
    ]) : null;
    [$midpoint, $ending] = $firstModule->quiz->questions->modelKeys();

    $this->actingAs($teacher)->get(route('teacher.workshops.index'))
        ->assertOk()->assertSee('Register')->assertSee($course->title);
    expect($course->selfPacedWorkshop()->exists())->toBeFalse();
    $this->post(route('teacher.courses.register', $course))->assertRedirect();
    $workshop = $course->selfPacedWorkshop()->sole();
    $firstModuleUrl = route('teacher.learning.module', [$workshop, $firstModule]);
    $this->post(route('teacher.courses.register', $course))->assertRedirect($firstModuleUrl);
    expect($workshop->workshopTeachers()->count())->toBe(1);

    $this->get($firstModuleUrl)->assertOk()->assertSeeInOrder($withVideo ? [
        'Earthquake drill video', 'Mid-module quiz', 'Module 1 question 1', 'First guide', 'Second guide', 'End-of-module quiz',
    ] : [
        'First guide', 'Mid-module quiz', 'Module 1 question 1', 'Second guide', 'End-of-module quiz',
    ])->assertDontSee('Module 1 question 2');
    $firstSubmit = route('teacher.learning.module.assessment.submit', [$workshop, $firstModule]);
    $checkpoint = route('teacher.learning.module.checkpoint.submit', [$workshop, $firstModule]);
    $this->post($firstSubmit, ['answers' => [$midpoint => 'safe', $ending => 'safe']])->assertSessionHasErrors('answers');
    $this->post($checkpoint, ['answers' => [$midpoint => 'safe']])->assertSessionHasErrors('answers');
    if ($withVideo) {
        $videoInteraction = route('teacher.learning.material.interact', [$workshop, $firstModule, $video]);
        $this->postJson($videoInteraction, ['phase' => 'ended'])->assertUnprocessable();
        $this->postJson($videoInteraction, ['phase' => 'halfway'])->assertOk();
        $this->postJson($videoInteraction, ['phase' => 'ended'])->assertUnprocessable();
    }
    if (! $withVideo) {
        $this->postJson(route('teacher.learning.material.interact', [$workshop, $firstModule, $materials[0]]))->assertOk();
    }
    $this->post($checkpoint, ['answers' => [$midpoint => 'incorrect']])->assertRedirect($firstModuleUrl . '#module-checkpoint');
    $this->get($firstModuleUrl)->assertOk()->assertSee('Checkpoint score: 0.00%')->assertSee('Module 1 question 2');
    $this->post($firstSubmit, ['answers' => [$ending => 'safe']])->assertSessionHasErrors('answers');
    if ($withVideo) {
        $this->postJson($videoInteraction, ['phase' => 'ended'])->assertOk();
    } else {
        $this->postJson(route('teacher.learning.material.interact', [$workshop, $firstModule, $materials[1]]))->assertOk();
    }
    $this->post($firstSubmit, ['answers' => [$midpoint => 'safe', $ending => 'safe']])->assertSessionHas('module_quiz_result.percentage', 50.0);
    expect(Certification::count())->toBe(0);

    $this->post($checkpoint, ['answers' => [$midpoint => 'safe']])->assertRedirect();
    $secondModuleUrl = route('teacher.learning.module', [$workshop, $secondModule]);
    $this->post($firstSubmit, ['answers' => [$ending => 'safe']])->assertRedirect($secondModuleUrl);
    expect(Certification::count())->toBe(0);
    $this->get($secondModuleUrl)->assertOk()->assertDontSee('Mid-module quiz')->assertSee('Module 2 question 1');

    $lastQuestion = $secondModule->quiz->questions->sole();
    $lastSubmit = route('teacher.learning.module.assessment.submit', [$workshop, $secondModule]);
    $this->post($lastSubmit, ['answers' => [$lastQuestion->id => 'safe']])
        ->assertRedirect($secondModuleUrl . '#module-quiz')->assertSessionHas('module_quiz_result.percentage', 100.0);
    $this->get($secondModuleUrl)->assertOk()->assertSee('100.00%')->assertSee('View certificate');
    $this->get(route('teacher.assessments.certificate', $workshop))
        ->assertOk()
        ->assertSee('OF PARTICIPATION')
        ->assertSee($teacher->name)
        ->assertSee($workshop->title);
    $this->post($lastSubmit, ['answers' => [$lastQuestion->id => 'safe']])->assertForbidden();
    expect(Certification::count())->toBe(1);
    expect($workshop->workshopTeachers()->sole()->status)->toBe('completed');
})->with(['documents' => [false], 'video checkpoint' => [true]]);
