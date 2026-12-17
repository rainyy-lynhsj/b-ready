<?php

use App\Models\ClassroomImplementation;
use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('trainers can upload video materials larger than 50 MB', function () {
    Storage::fake('local');
    $trainer = User::factory()->create(['role' => 'trainer']);

    $this->actingAs($trainer)->post(route('trainer.courses.store'), [
        'title' => 'Large Video Course',
        'description' => 'A course with a large video.',
        'learning_objectives' => 'Review the video.',
        'target_participants' => 'Teachers',
        'estimated_duration' => 30,
    ])->assertRedirect();

    $course = Course::where('title', 'Large Video Course')->sole();
    $this->post(route('trainer.modules.store', $course), [
        'title' => 'Video Module',
        'description' => 'A module with a large video.',
        'learning_objectives' => 'Watch the video.',
        'estimated_duration' => 30,
        'sequence' => 1,
        'is_required' => 1,
    ])->assertRedirect();

    $module = $course->modules()->sole();
    $this->post(route('trainer.materials.store', [$course, $module]), [
        'title' => 'Large training video',
        'type' => 'video',
        'file' => UploadedFile::fake()->create('training.mp4', 51201, 'video/mp4'),
    ])->assertRedirect()->assertSessionHasNoErrors();

    $material = Material::where('module_id', $module->id)->sole();
    Storage::disk('local')->assertExists($material->file_path);
});

test('trainer uploads are available to admin and to a teacher enrolled in the published workshop', function () {
    Storage::fake('local');
    $trainer = User::factory()->create(['role' => 'trainer']);
    $teacher = User::factory()->create();
    $admin = User::where('email', 'adminbready@gmail.com')->firstOrFail();

    $this->actingAs($trainer)->post(route('trainer.courses.store'), [
        'title' => 'Community Preparedness',
        'description' => 'A course for teachers',
        'learning_objectives' => 'Review school preparedness',
        'target_participants' => 'Teachers',
        'estimated_duration' => 30,
    ])->assertRedirect();

    $course = Course::where('title', 'Community Preparedness')->sole();
    $this->post(route('trainer.modules.store', $course), [
        'title' => 'Emergency planning',
        'description' => 'Planning practice',
        'learning_objectives' => 'Review the plan',
        'estimated_duration' => 30,
        'sequence' => 1,
        'is_required' => 1,
    ])->assertRedirect();

    $module = $course->modules()->sole();
    foreach ([
        ['Trainer demonstration', 'video', 'demo.mp4', 'video/mp4'],
        ['Trainer checklist', 'pdf', 'checklist.pdf', 'application/pdf'],
        ['Trainer slide deck', 'presentation', 'training.pptx', 'application/vnd.openxmlformats-officedocument.presentationml.presentation'],
    ] as [$title, $type, $filename, $mime]) {
        $this->post(route('trainer.materials.store', [$course, $module]), [
            'title' => $title,
            'type' => $type,
            'file' => UploadedFile::fake()->create($filename, 1, $mime),
            'preview_pdf' => $type === 'presentation' ? UploadedFile::fake()->create('slide-preview.pdf', 1, 'application/pdf') : null,
        ])->assertRedirect()->assertSessionHasNoErrors();
    }

    $materials = $module->materials()->get()->keyBy('type');
    expect($materials)->toHaveCount(3);
    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $trainer->id,
        'title' => 'Community Preparedness Workshop',
        'description' => 'A hands-on workshop for teachers',
        'start_date' => now()->addDay(),
        'end_date' => now()->addDays(2),
        'registration_deadline' => now()->addHours(12),
        'status' => 'draft',
    ]);

    $this->actingAs($admin)->get(route('admin.courses.show', $course))
        ->assertOk()->assertSee('Emergency planning')->assertSee('Trainer demonstration');
    $this->get(route('admin.workshops.show', $workshop))->assertOk()->assertSee('Trainer slide deck');
    $this->get(route('admin.courses.materials.show', [$course, $materials['presentation']]))
        ->assertOk()->assertHeader('Content-Type', 'application/pdf');
    foreach ($materials as $material) {
        Storage::disk('local')->assertExists($material->file_path);
        $this->get(route('admin.courses.materials.show', [$course, $material]))->assertOk();
    }

    $this->actingAs($teacher)->get(route('teacher.workshops.index'))
        ->assertOk()->assertDontSee($workshop->title)->assertDontSee($course->title);
    $this->get(route('teacher.courses.show', $course))->assertNotFound();
    $this->get(route('teacher.courses.materials.show', [$course, $materials['pdf']]))->assertNotFound();
    $this->get(route('teacher.workshops.my'))
        ->assertOk()->assertSee('No new workshops are open for registration right now.')->assertDontSee($workshop->title);
    $this->get(route('teacher.learning.material.preview', [$workshop, $module, $materials['video']]))
        ->assertForbidden();
    $this->get(route('admin.courses.materials.show', [$course, $materials['video']]))->assertForbidden();

    $this->actingAs($trainer)->post(route('trainer.courses.publish', $course))->assertRedirect();
    $this->get(route('trainer.courses.show', $course))
        ->assertOk()->assertSee('Published course materials are visible to teachers');

    $this->actingAs($teacher)->get(route('teacher.workshops.index', ['search' => 'Emergency planning']))
        ->assertOk()->assertSee('Published Courses')->assertSee($course->title)->assertDontSee($workshop->title);
    $this->get(route('teacher.courses.show', $course))
        ->assertOk()->assertSee('Trainer demonstration')->assertSee('Trainer checklist')->assertSee('Trainer slide deck');
    $this->get(route('teacher.courses.materials.show', [$course, $materials['pdf']]))->assertForbidden();
    $this->post(route('teacher.courses.register', $course))->assertRedirect();
    foreach (['video', 'pdf'] as $type) {
        $this->followingRedirects()->get(route('teacher.courses.materials.show', [$course, $materials[$type]]))->assertOk();
    }
    $this->followingRedirects()->get(route('teacher.courses.materials.show', [$course, $materials['presentation']]))
        ->assertOk()->assertHeader('Content-Type', 'application/pdf');

    $this->actingAs($trainer)->post(route('trainer.workshops.publish', $workshop))->assertRedirect(route('trainer.workshops.show', $workshop));

    $this->actingAs($teacher)->get(route('teacher.workshops.index'))
        ->assertOk()->assertSee($workshop->title);
    $this->post(route('teacher.workshops.join', $workshop))->assertRedirect();
    $this->assertDatabaseHas('workshop_teachers', [
        'workshop_id' => $workshop->id,
        'teacher_id' => $teacher->id,
        'status' => 'registered',
    ]);
    $this->get(route('teacher.workshops.my'))
        ->assertOk()->assertSee($workshop->title)->assertSee('Open Workshop')->assertDontSee('Open for enrollment');
    $this->get(route('teacher.learning.module', [$workshop, $module]))
        ->assertOk()->assertSee('Trainer demonstration')->assertSee('Trainer checklist')->assertSee('Trainer slide deck')
        ->assertSee('PowerPoint slide viewer');

    foreach (['video', 'pdf'] as $type) {
        $this->get(route('teacher.learning.material.preview', [$workshop, $module, $materials[$type]]))->assertOk();
    }
    $this->get(route('teacher.learning.material.download', [$workshop, $module, $materials['presentation']]))
        ->assertDownload('Trainer slide deck.pptx');

    $this->actingAs($admin)->get(route('admin.reports.index'))
        ->assertOk()->assertViewHas('totalStudentsImpacted', 0)->assertDontSee('142+');

    ClassroomImplementation::create([
        'teacher_id' => $teacher->id,
        'workshop_id' => $workshop->id,
        'classroom_package_id' => $workshop->classroomPackage()->sole()->id,
        'implementation_date' => today(),
        'students_participated' => 18,
    ]);

    $this->get(route('admin.reports.index'))
        ->assertOk()->assertViewHas('totalStudentsImpacted', 18)->assertSee('18 Students');

    $this->get(route('admin.implementations.index'))
        ->assertOk()->assertSee($teacher->name)->assertSee($workshop->title)->assertSee('>18</td>', false);

    $this->actingAs($trainer)->post(route('trainer.courses.unpublish', $course))->assertRedirect();
    $this->actingAs($teacher)->get(route('teacher.courses.show', $course))->assertNotFound();
    $this->get(route('teacher.courses.materials.show', [$course, $materials['pdf']]))->assertNotFound();
});
