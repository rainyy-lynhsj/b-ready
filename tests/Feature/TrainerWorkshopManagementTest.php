<?php

use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopModule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed();
});

test('save classroom package button appears after material upload controls', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $workshop = Workshop::where('title', 'Comprehensive Typhoon & Flood Safety Workshop')->firstOrFail();

    $response = $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package']))
        ->assertOk();

    $html = $response->getContent();
    $uploadButtonPosition = strpos($html, 'Upload Material');
    $saveButtonPosition = strpos($html, 'Save Classroom Package');

    $this->assertNotFalse($uploadButtonPosition);
    $this->assertNotFalse($saveButtonPosition);
    $this->assertGreaterThan($uploadButtonPosition, $saveButtonPosition);
    $this->assertStringContainsString('form="classroom-package-form"', $html);
});

test('trainers can manage their workshops from the trainer portal', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    expect($course->hasReadyModuleQuizzes())->toBeTrue();

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.index'))
        ->assertOk()
        ->assertSee('Workshops')
        ->assertSee('Comprehensive Typhoon & Flood Safety Workshop')
        ->assertSee('Open Workshop')
        ->assertSee(route('trainer.workshops.show', Workshop::where('title', 'Comprehensive Typhoon & Flood Safety Workshop')->firstOrFail()), false)
        ->assertSee('Create workshop')
        ->assertSee('href="'.route('trainer.workshops.create').'"', false)
        ->assertSee('aria-label="Workshop list"', false)
        ->assertSee('href="'.route('trainer.courses.index').'"', false)
        ->assertDontSee('href="'.route('trainer.modules.index').'"', false)
        ->assertDontSee('Delete this workshop')
        ->assertSeeInOrder([
            '<span>Dashboard</span>', '<span>Courses</span>', '<span>Workshops</span>',
            '<span>Classroom Implementation</span>', '<span>Reports</span>',
        ], false);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.create'))
        ->assertOk()
        ->assertSee('Create Workshop')
        ->assertSee($course->title)
        ->assertSee('class="mt-6 w-full px-4 sm:px-6 lg:px-8"', false)
        ->assertSee('class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start"', false)
        ->assertSee('draggable="false"', false)
        ->assertSee('resize-none overflow-hidden', false)
        ->assertSee('requestAnimationFrame(resizeWorkshopDescription)', false);

    $start = now()->addDays(10)->startOfHour();
    $this->actingAs($trainer)
        ->post(route('trainer.workshops.store'), [
            'course_id' => $course->id,
            'title' => 'Earthquake Readiness Trainer Workshop',
            'description' => 'A trainer-led workshop for local teachers.',
            'start_date' => $start->format('Y-m-d\TH:i'),
            'end_date' => $start->copy()->addDays(2)->format('Y-m-d\TH:i'),
            'registration_deadline' => $start->copy()->subDay()->format('Y-m-d\TH:i'),
            'status' => 'published',
        ])
        ->assertRedirect(route('trainer.workshops.index'))
        ->assertSessionHas('success', 'Workshop created successfully.');

    $workshop = Workshop::where('title', 'Earthquake Readiness Trainer Workshop')->firstOrFail();
    expect($workshop->trainer_id)->toBe($trainer->id);
    $this->assertDatabaseHas('workshops', [
        'id' => $workshop->id,
        'course_id' => $course->id,
        'status' => 'published',
    ]);

    $teacher = User::where('email', 'teacher@example.com')->firstOrFail();
    $this->actingAs($teacher)
        ->get(route('teacher.workshops.index'))
        ->assertOk()
        ->assertSee('Earthquake Readiness Trainer Workshop');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.edit', $workshop))
        ->assertOk()
        ->assertSee('Edit Workshop')
        ->assertSee('Update the schedule');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', $workshop))
        ->assertOk()
        ->assertSee('Workshop sections')
        ->assertSee('xl:flex-nowrap', false)
        ->assertSee(route('trainer.workshops.show', $workshop).'?section=course#course-content', false)
        ->assertSee(route('trainer.workshops.show', $workshop).'?section=participants#participants', false)
        ->assertSee(route('trainer.workshops.show', $workshop).'?section=package#classroom-package', false)
        ->assertSee('Workshop Readiness')
        ->assertSee('Manage Package')
        ->assertSee('Manage Participants')
        ->assertSee('id="course-content"', false)
        ->assertDontSee('Save Package Details')
        ->assertDontSee('Invite Teacher');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package']))
        ->assertOk()
        ->assertSee('id="classroom-package"', false)
        ->assertSee('Save Package Details')
        ->assertSee('Upload Material')
        ->assertDontSee('Invite Teacher');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'participants']))
        ->assertOk()
        ->assertSee('id="participants"', false)
        ->assertSee('Invite Teacher')
        ->assertDontSee('Save Package Details');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'course']))
        ->assertOk()
        ->assertSee('Attached Course')
        ->assertSee('Open Course Manager')
        ->assertDontSee('Save Package Details');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.assessment.edit', $workshop))
        ->assertOk()
        ->assertSee('aria-label="Breadcrumb"', false)
        ->assertSee('Final assessment')
        ->assertSee('Workshop sections');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.progress', $workshop))
        ->assertOk()
        ->assertSee('aria-label="Breadcrumb"', false)
        ->assertSee('Progress')
        ->assertSee('Workshop sections');
});

test('workshop overview separates registration, schedule, and enrolled teacher status', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $trainer->id,
        'title' => 'Past Published Workshop',
        'description' => 'Workshop description shown in the overview.',
        'start_date' => now()->subDays(5),
        'end_date' => now()->subDays(2),
        'registration_deadline' => now()->subDays(6),
        'status' => 'published',
    ]);

    $registeredTeacher = User::factory()->create(['role' => 'teacher']);
    $invitedTeacher = User::factory()->create(['role' => 'teacher']);
    $workshop->workshopTeachers()->create([
        'teacher_id' => $registeredTeacher->id,
        'status' => 'registered',
        'joined_at' => now()->subDays(7),
    ]);
    $workshop->workshopTeachers()->create([
        'teacher_id' => $invitedTeacher->id,
        'status' => 'invited',
    ]);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', $workshop))
        ->assertOk()
        ->assertSee('Workshop description shown in the overview.')
        ->assertSee('Published')
        ->assertSee('Completed')
        ->assertSee('Registration Closed')
        ->assertSee('<span class="text-3xl font-extrabold text-slate-900">1</span>', false);
});

test('trainer dashboard shows stacked recent activity without quick-action buttons', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();

    $this->actingAs($trainer)
        ->get(route('trainer.dashboard'))
        ->assertOk()
        ->assertSee('Manage courses, workshops, and teacher training activity.')
        ->assertDontSee('Create module')
        ->assertDontSee('Schedule workshop')
        ->assertDontSee(route('trainer.workshops.create'), false)
        ->assertSee('Recent courses')
        ->assertSee('Recent workshops')
        ->assertSee('class="w-full space-y-6" aria-label="Recent training activity"', false)
        ->assertSeeInOrder(['Recent courses', 'Recent workshops'])
        ->assertSee('Comprehensive Typhoon & Flood Safety Workshop')
        ->assertSee(route('trainer.reports'), false)
        ->assertSee(route('trainer.certificates.pending'), false)
        ->assertDontSee('Training workflow')
        ->assertDontSee('Quick actions')
        ->assertDontSee('Awaiting review');
});

test('trainers cannot manage workshops owned by another trainer', function () {
    $owner = User::where('email', 'trainer@example.com')->firstOrFail();
    $otherTrainer = User::factory()->create(['role' => 'trainer']);
    $workshop = Workshop::where('trainer_id', $owner->id)->firstOrFail();

    $this->actingAs($otherTrainer)
        ->get(route('trainer.workshops.edit', $workshop))
        ->assertNotFound();

    $this->actingAs($otherTrainer)
        ->delete(route('trainer.workshops.destroy', $workshop))
        ->assertNotFound();
});

test('workshop schedule validation prevents an end date before start and deadline after start', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $start = now()->addDays(10)->startOfHour();

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.store'), [
            'course_id' => $course->id,
            'title' => 'Invalid Dates Workshop',
            'start_date' => $start->format('Y-m-d\TH:i'),
            'end_date' => $start->copy()->subHour()->format('Y-m-d\TH:i'),
            'registration_deadline' => $start->copy()->addHour()->format('Y-m-d\TH:i'),
            'status' => 'draft',
        ])
        ->assertSessionHasErrors(['end_date', 'registration_deadline']);

    $this->assertDatabaseMissing('workshops', ['title' => 'Invalid Dates Workshop']);
});

test('trainers can create draft workshops from published courses while course content is being prepared', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $course->update(['status' => 'published']);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.create'))
        ->assertOk()
        ->assertSee($course->title)
        ->assertSee('Create workshop', false)
        ->assertDontSee('type="submit" disabled', false);

    $start = now()->addDays(10)->startOfHour();
    $this->actingAs($trainer)
        ->post(route('trainer.workshops.store'), [
            'course_id' => $course->id,
            'title' => 'Workshop Draft While Course Is Prepared',
            'start_date' => $start->format('Y-m-d\TH:i'),
            'end_date' => $start->copy()->addDay()->format('Y-m-d\TH:i'),
            'registration_deadline' => $start->copy()->subDay()->format('Y-m-d\TH:i'),
            'status' => 'draft',
        ])
        ->assertRedirect(route('trainer.workshops.index'));

    $this->assertDatabaseHas('workshops', [
        'title' => 'Workshop Draft While Course Is Prepared',
        'course_id' => $course->id,
        'status' => 'draft',
    ]);
});

test('trainers can publish workshops only with published courses', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $course->update(['status' => 'published']);
    $start = now()->addDays(10)->startOfHour();

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.store'), [
            'course_id' => $course->id,
            'title' => 'Published While Course Is Draft',
            'start_date' => $start->format('Y-m-d\TH:i'),
            'end_date' => $start->copy()->addDay()->format('Y-m-d\TH:i'),
            'registration_deadline' => $start->copy()->subDay()->format('Y-m-d\TH:i'),
            'status' => 'published',
        ])
        ->assertRedirect(route('trainer.workshops.index'));

    $this->assertDatabaseHas('workshops', [
        'title' => 'Published While Course Is Draft',
        'course_id' => $course->id,
        'status' => 'published',
    ]);
});

test('trainers can publish a ready draft workshop in one click and manage its classroom package', function () {
    Storage::fake('public');

    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $start = now()->addDays(10)->startOfHour();

    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $trainer->id,
        'title' => 'One Click Publish Cohort',
        'description' => 'Ready cohort',
        'start_date' => $start,
        'end_date' => $start->copy()->addDays(2),
        'registration_deadline' => $start->copy()->subDay(),
        'status' => 'draft',
    ]);

    foreach ($course->modules as $module) {
        if ($module->materials->isEmpty()) {
            $module->materials()->create([
                'title' => $module->title.' Reference',
                'type' => 'pdf',
                'description' => 'Course reference material',
            ]);
        }

        $quiz = $module->quiz()->firstOrCreate([
            'workshop_id' => null,
        ], [
            'trainer_id' => $trainer->id,
            'title' => $module->title.' Quiz',
            'passing_score' => 75,
            'time_limit' => 30,
            'max_attempts' => 3,
            'is_published' => true,
        ]);
        $quiz->update(['is_published' => true]);

        if ($quiz->questions()->doesntExist()) {
            $question = $quiz->questions()->create([
                'question_text' => 'Which response is safest?',
                'question_type' => 'multiple_choice',
                'points' => 1,
                'sequence' => 1,
            ]);
            foreach (['Take shelter', 'Ignore the alert', 'Run outside', 'Use the elevator'] as $choiceIndex => $choiceText) {
                $question->choices()->create([
                    'choice_text' => $choiceText,
                    'is_correct' => $choiceIndex === 0,
                    'sequence' => $choiceIndex + 1,
                ]);
            }
        }
    }

    $workshop->classroomPackage()->create([
        'trainer_id' => $trainer->id,
        'title' => 'Ready Classroom Package',
        'description' => 'Workshop classroom resources',
        'is_published' => true,
    ]);

    $assessment = $workshop->assessment()->create([
        'trainer_id' => $trainer->id,
        'title' => 'Ready Final Assessment',
        'passing_score' => 75,
        'time_limit' => 30,
        'max_attempts' => 3,
        'is_published' => true,
    ]);
    $assessmentQuestion = $assessment->questions()->create([
        'question_text' => 'What is the safest earthquake response?',
        'question_type' => 'multiple_choice',
        'points' => 1,
        'sequence' => 1,
    ]);
    foreach (['Drop, cover, and hold', 'Run outside', 'Stand near windows', 'Use an elevator'] as $choiceIndex => $choiceText) {
        $assessmentQuestion->choices()->create([
            'choice_text' => $choiceText,
            'is_correct' => $choiceIndex === 0,
            'sequence' => $choiceIndex + 1,
        ]);
    }

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', $workshop))
        ->assertOk()
        ->assertSee('Publish Workshop')
        ->assertSee('Quiz Ready')
        ->assertDontSee('Quiz Pending');

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.publish', $workshop))
        ->assertRedirect(route('trainer.workshops.show', $workshop));

    expect($workshop->fresh()->status)->toBe('published');
    expect($workshop->fresh()->classroomPackage)->not->toBeNull();

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', $workshop))
        ->assertOk()
        ->assertDontSee('Switch to Draft');

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.package.save', $workshop), [
            'title' => 'Custom Classroom Toolkit',
            'description' => 'Ready for teachers',
            'is_published' => '1',
        ])
        ->assertRedirect(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package']));

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.package.materials.store', $workshop), [
            'title' => 'Classroom Drill Guide',
            'material_type' => 'teacher_guide',
            'description' => 'Step-by-step instructions',
            'file' => UploadedFile::fake()->create('drill-guide.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package']));

    $this->assertDatabaseHas('classroom_packages', [
        'workshop_id' => $workshop->id,
        'title' => 'Custom Classroom Toolkit',
        'is_published' => true,
    ]);
    $this->assertDatabaseHas('classroom_materials', [
        'title' => 'Classroom Drill Guide',
        'material_type' => 'teacher_guide',
    ]);
});

test('trainers can unpublish workshops and invite existing teachers without duplicate records', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $teacher = User::where('email', 'teacher@example.com')->firstOrFail();
    $workshop = Workshop::where('trainer_id', $trainer->id)->firstOrFail();
    $workshop->update(['status' => 'published']);

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.participants.store', $workshop), [
            'teacher_id' => $teacher->id,
        ])
        ->assertRedirect(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'participants']));

    $this->assertDatabaseHas('workshop_teachers', [
        'workshop_id' => $workshop->id,
        'teacher_id' => $teacher->id,
        'status' => 'invited',
    ]);

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.participants.store', $workshop), [
            'teacher_id' => $teacher->id,
        ])
        ->assertRedirect(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'participants']));

    expect($workshop->workshopTeachers()
        ->where('teacher_id', $teacher->id)
        ->count())->toBe(1);

    $this->actingAs($trainer)
        ->post(route('trainer.workshops.unpublish', $workshop))
        ->assertRedirect(route('trainer.workshops.show', $workshop));

    expect($workshop->fresh()->status)->toBe('unpublished');
    $this->assertDatabaseHas('workshop_teachers', [
        'workshop_id' => $workshop->id,
        'teacher_id' => $teacher->id,
    ]);
});

test('trainerbready can view and manage curricula courses and materials', function () {
    $trainer = User::where('email', 'trainerbready@gmail.com')->firstOrFail();

    $response = $this->actingAs($trainer)->get(route('trainer.courses.index'));
    $response->assertOk();
    $response->assertSee('School Earthquake & Fire Readiness Protocol');
    $response->assertSee('Disaster Preparedness Courses');
    $response->assertDontSee("You don't have any courses yet");

    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $showResponse = $this->actingAs($trainer)->get(route('trainer.courses.show', $course->id));
    $showResponse->assertOk();
    $showResponse->assertSee('Fire Drill Bucket Relay Simulation (PPTX Presentation)');
});

test('flat trainer navigation keeps workshop course modules and scoped materials accessible', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $workshop = Workshop::where('title', 'Comprehensive Typhoon & Flood Safety Workshop')->firstOrFail();
    $module = $workshop->ordered_modules->first();
    expect($module)->not->toBeNull();
    $material = $module->materials()->firstOrFail();

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', $workshop))
        ->assertOk()
        ->assertSeeInOrder(['<span>Dashboard</span>', '<span>Courses</span>', '<span>Workshops</span>',
            '<span>Classroom Implementation</span>', '<span>Reports</span>'], false)
        ->assertDontSee('aria-label="Toggle Workshops"', false)
        ->assertSee($workshop->course->title)
        ->assertSee($module->title)
        ->assertSee(route('trainer.workshops.show', [
            'workshop' => $workshop,
            'section' => 'course',
        ]), false);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'course']))
        ->assertOk()
        ->assertSee(route('trainer.courses.show', [
            'id' => $workshop->course->id,
            'workshop_id' => $workshop->id,
        ]), false);

    $this->actingAs($trainer)
        ->get(route('trainer.courses.show', [
            'id' => $workshop->course->id,
            'workshop_id' => $workshop->id,
        ]))
        ->assertOk()
        ->assertSee('href="'.route('trainer.courses.index').'" aria-current="page"', false)
        ->assertSee(route('trainer.modules.edit', [
            'courseId' => $module->course_id,
            'moduleId' => $module->id,
            'workshop_id' => $workshop->id,
        ]), false);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.materials.index', $workshop))
        ->assertOk()
        ->assertSee($workshop->title)
        ->assertSee($module->title)
        ->assertSee($material->title)
        ->assertSee(route('trainer.materials.edit', [
            'courseId' => $module->course_id,
            'moduleId' => $module->id,
            'materialId' => $material->id,
            'workshop_id' => $workshop->id,
        ]), false);
});

test('trainer sidebar and workshop materials exclude workshops owned by another trainer', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $otherTrainer = User::factory()->create([
        'role' => 'trainer',
        'email' => 'separate-trainer@example.test',
    ]);
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $otherTrainer->id,
        'title' => 'Private Trainer Workshop',
        'description' => 'Not available to this trainer.',
        'start_date' => now()->addDays(10),
        'end_date' => now()->addDays(12),
        'registration_deadline' => now()->addDays(9),
        'status' => 'draft',
    ]);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.index'))
        ->assertOk()
        ->assertDontSee('Private Trainer Workshop');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.materials.index', $workshop))
        ->assertNotFound();
});

test('workshop details and materials follow explicit workshop module assignments', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $assignedModule = $course->modules()->firstOrFail();
    $unassignedModule = $course->modules()->create([
        'title' => 'Module Outside This Workshop',
        'description' => 'This module is not assigned to the workshop.',
        'learning_objectives' => 'Keep workshop content separate.',
        'estimated_duration' => 30,
        'sequence' => 99,
        'is_required' => true,
    ]);
    $assignedMaterial = $assignedModule->materials()->create([
        'title' => 'Assigned Workshop Resource',
        'type' => 'pdf',
    ]);
    $unassignedModule->materials()->create([
        'title' => 'Unassigned Workshop Resource',
        'type' => 'pdf',
    ]);
    $start = now()->addDays(10)->startOfHour();
    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $trainer->id,
        'title' => 'Explicit Module Assignment Workshop',
        'description' => 'Uses only its assigned module.',
        'start_date' => $start,
        'end_date' => $start->copy()->addDay(),
        'registration_deadline' => $start->copy()->subDay(),
        'status' => 'draft',
    ]);
    WorkshopModule::create([
        'workshop_id' => $workshop->id,
        'module_id' => $assignedModule->id,
        'sequence' => 1,
    ]);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'course']))
        ->assertOk()
        ->assertSee($assignedModule->title)
        ->assertDontSee($unassignedModule->title)
        ->assertSee(route('trainer.courses.show', [
            'id' => $course->id,
            'workshop_id' => $workshop->id,
        ]), false)
        ->assertDontSee(route('trainer.modules.edit', [
            'courseId' => $unassignedModule->course_id,
            'moduleId' => $unassignedModule->id,
            'workshop_id' => $workshop->id,
        ]), false);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.materials.index', $workshop))
        ->assertOk()
        ->assertSee($assignedMaterial->title)
        ->assertDontSee('Unassigned Workshop Resource');
});

test('adding a module from a workshop appends it to explicit workshop assignments', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $assignedModule = $course->modules()->firstOrFail();
    $start = now()->addDays(10)->startOfHour();
    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $trainer->id,
        'title' => 'Workshop With Explicit Modules',
        'description' => 'Keep newly created modules in this workshop.',
        'start_date' => $start,
        'end_date' => $start->copy()->addDay(),
        'registration_deadline' => $start->copy()->subDay(),
        'status' => 'draft',
    ]);
    WorkshopModule::create([
        'workshop_id' => $workshop->id,
        'module_id' => $assignedModule->id,
        'sequence' => 1,
    ]);

    $this->actingAs($trainer)
        ->post(route('trainer.modules.store', $course->id), [
            'workshop_id' => $workshop->id,
            'title' => 'New Workshop-Specific Module',
            'description' => 'A newly added module.',
            'learning_objectives' => 'Keep the workshop curriculum current.',
            'estimated_duration' => 30,
            'sequence' => 2,
            'is_required' => '1',
        ])
        ->assertRedirect(route('trainer.courses.show', [
            'id' => $course->id,
            'workshop_id' => $workshop->id,
        ]));

    $newModule = Module::where('title', 'New Workshop-Specific Module')->firstOrFail();
    expect($workshop->fresh()->ordered_modules->pluck('id')->all())
        ->toContain($assignedModule->id, $newModule->id);
    $this->assertDatabaseHas('workshop_modules', [
        'workshop_id' => $workshop->id,
        'module_id' => $newModule->id,
        'sequence' => 2,
    ]);
});

test('course deletion cannot cascade into workshops or learner history', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $module = $course->modules()->firstOrFail();
    $start = now()->addDays(10)->startOfHour();
    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $trainer->id,
        'title' => 'Workshop Protecting Training Data',
        'description' => 'Course and module cannot cascade-delete workshop data.',
        'start_date' => $start,
        'end_date' => $start->copy()->addDay(),
        'registration_deadline' => $start->copy()->subDay(),
        'status' => 'draft',
    ]);
    WorkshopModule::create([
        'workshop_id' => $workshop->id,
        'module_id' => $module->id,
        'sequence' => 1,
    ]);

    $this->actingAs($trainer)
        ->from(route('trainer.courses.index'))
        ->followingRedirects()
        ->delete(route('trainer.courses.destroy', $course->id))
        ->assertOk()
        ->assertSee('This course is linked to workshop content or learner records and cannot be deleted.');

    $this->assertDatabaseHas('courses', ['id' => $course->id]);
    $this->assertDatabaseHas('workshops', ['id' => $workshop->id]);
});

test('module deletion cannot remove workshop module assignments', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $module = $course->modules()->firstOrFail();
    $start = now()->addDays(10)->startOfHour();
    $workshop = Workshop::create([
        'course_id' => $course->id,
        'trainer_id' => $trainer->id,
        'title' => 'Workshop Protecting Training Data',
        'description' => 'Assigned modules remain attached to workshops.',
        'start_date' => $start,
        'end_date' => $start->copy()->addDay(),
        'registration_deadline' => $start->copy()->subDay(),
        'status' => 'draft',
    ]);
    WorkshopModule::create([
        'workshop_id' => $workshop->id,
        'module_id' => $module->id,
        'sequence' => 1,
    ]);

    $this->actingAs($trainer)
        ->delete(route('trainer.modules.destroy', [
            'courseId' => $course->id,
            'moduleId' => $module->id,
            'workshop_id' => $workshop->id,
        ]))
        ->assertSessionHasErrors('module');

    $this->assertDatabaseHas('courses', ['id' => $course->id]);
    $this->assertDatabaseHas('workshops', ['id' => $workshop->id]);
    $this->assertDatabaseHas('modules', ['id' => $module->id]);
    $this->assertDatabaseHas('workshop_modules', [
        'workshop_id' => $workshop->id,
        'module_id' => $module->id,
    ]);
});

test('workshop overview shows ongoing status without offering a duplicate publish action', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $workshop = Workshop::where('title', 'Comprehensive Typhoon & Flood Safety Workshop')->firstOrFail();
    $workshop->update(['status' => 'ongoing']);

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.edit', $workshop))
        ->assertOk()
        ->assertSee('value="ongoing"', false)
        ->assertSee('Ongoing (Already Live)');

    $this->actingAs($trainer)
        ->get(route('trainer.workshops.show', $workshop))
        ->assertOk()
        ->assertSee('Ongoing')
        ->assertSee('Unpublish Workshop')
        ->assertDontSee('Publish Workshop');

    $this->actingAs($trainer)
        ->put(route('trainer.workshops.update', $workshop), [
            'course_id' => $workshop->course_id,
            'title' => $workshop->title,
            'description' => $workshop->description,
            'start_date' => $workshop->start_date->format('Y-m-d H:i:s'),
            'end_date' => $workshop->end_date->format('Y-m-d H:i:s'),
            'registration_deadline' => $workshop->registration_deadline->format('Y-m-d H:i:s'),
            'status' => 'ongoing',
        ])
        ->assertRedirect(route('trainer.workshops.show', $workshop));

    expect($workshop->fresh()->status)->toBe('ongoing');
});

test('module navigation rejects workshop context when the module is not assigned to it', function () {
    $trainer = User::where('email', 'trainer@example.com')->firstOrFail();
    $course = Course::where('title', 'School Earthquake & Fire Readiness Protocol')->firstOrFail();
    $module = $course->modules()->firstOrFail();
    $unrelatedCourse = $course->replicate();
    $unrelatedCourse->title = 'Unrelated Workshop Course';
    $unrelatedCourse->save();
    $workshop = Workshop::create([
        'course_id' => $unrelatedCourse->id,
        'trainer_id' => $trainer->id,
        'title' => 'Unrelated Workshop',
        'description' => 'Does not contain this module.',
        'start_date' => now()->addDays(10),
        'end_date' => now()->addDays(12),
        'registration_deadline' => now()->addDays(9),
        'status' => 'draft',
    ]);

    $this->actingAs($trainer)
        ->get(route('trainer.courses.show', [
            'id' => $course->id,
            'workshop_id' => $workshop->id,
        ]))
        ->assertNotFound();

    $this->actingAs($trainer)
        ->get(route('trainer.modules.edit', [
            'courseId' => $course->id,
            'moduleId' => $module->id,
            'workshop_id' => $workshop->id,
        ]))
        ->assertNotFound();
});
