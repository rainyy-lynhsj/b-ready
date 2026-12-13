<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\ClassroomMaterial;
use App\Models\ClassroomPackage;
use App\Models\Course;
use App\Models\User;
use App\Models\Workshop;
use App\Models\WorkshopTeacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(): View
    {
        $workshops = Workshop::forTrainer()->scheduled()
            ->with('course')
            ->withCount('workshopTeachers')
            ->latest('start_date')
            ->get();

        return view('trainer.workshops.index', compact('workshops'));
    }

    public function show(Workshop $workshop): View
    {
        $this->authorizeTrainer($workshop);

        $workshop->load([
            'course.modules.quiz.questions.choices',
            'modules.quiz.questions.choices',
            'workshopTeachers.teacher',
            'certifications.teacher',
            'classroomPackage.materials',
            'assessment.questions.choices',
        ]);

        $modules = $workshop->ordered_modules->unique('id')->values();
        $canPublish = $this->canPublishWorkshop($workshop);
        $enrolledTeacherIds = $workshop->workshopTeachers()
            ->whereIn('status', ['invited', 'registered', 'enrolled', 'completed'])
            ->pluck('teacher_id')
            ->merge(
                $workshop->workshopTeachers()
                    ->whereIn('status', ['invited', 'registered', 'enrolled', 'completed'])
                    ->whereNotNull('user_id')
                    ->pluck('user_id')
            )
            ->unique()
            ->values();
        $availableTeachers = User::where('role', 'teacher')
            ->where('is_active', true)
            ->whereNotIn('id', $enrolledTeacherIds)
            ->orderBy('name')
            ->get();
        $activeTeacherCount = User::where('role', 'teacher')
            ->where('is_active', true)
            ->count();

        return view('trainer.workshops.show', compact('workshop', 'modules', 'canPublish', 'availableTeachers', 'activeTeacherCount'));
    }

    public function create(Request $request): View
    {
        $courses = $this->availableCourses($request->user());

        return view('trainer.workshops.create', compact('courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(isCreating: true));
        $course = Course::query()
            ->where('trainer_id', $request->user()->id)
            ->where('status', 'published')
            ->find($validated['course_id']);

        if (! $course) {
            return back()->withInput()->withErrors([
                'course_id' => 'Select a published course that belongs to your trainer account.',
            ]);
        }

        $status = $validated['status'] ?? 'draft';
        if ($status === 'published' && ! $this->canPublishWorkshopFor($course)) {
            return back()->withInput()->withErrors([
                'status' => 'Complete the course modules, materials, quizzes, classroom package, and final assessment before publishing the workshop.',
            ]);
        }

        $workshop = Workshop::create([
            ...$validated,
            'status' => $status,
            'trainer_id' => $request->user()->id,
        ]);

        if ($status === 'published') {
            $this->ensureClassroomPackage($workshop);
        }

        return redirect()
            ->route('trainer.workshops.index')
            ->with('success', 'Workshop created successfully.');
    }

    public function edit(Request $request, Workshop $workshop): View
    {
        $this->authorizeTrainer($workshop);
        $courses = $this->availableCourses($request->user());

        return view('trainer.workshops.edit', compact('workshop', 'courses'));
    }

    public function update(Request $request, Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);
        $validated = $request->validate($this->rules(isCreating: false));
        $course = Course::query()
            ->where('trainer_id', $request->user()->id)
            ->where('status', 'published')
            ->find($validated['course_id']);

        if (! $course) {
            return back()->withInput()->withErrors([
                'course_id' => 'Select a published course that belongs to your trainer account.',
            ]);
        }

        $workshop->course_id = $course->id;
        $workshop->setRelation('course', $course);

        if ($validated['status'] === 'published' && ! $this->canPublishWorkshop($workshop)) {
            return back()->withInput()->withErrors([
                'status' => 'Complete all workshop requirements before publishing: workshop details, course modules and materials, quizzes, classroom package, and final assessment.',
            ]);
        }

        $workshop->update($validated);

        if ($validated['status'] === 'published') {
            $this->ensureClassroomPackage($workshop);
        }

        return redirect()
            ->route('trainer.workshops.show', $workshop)
            ->with('success', 'Workshop updated successfully.');
    }

    public function publish(Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);

        if (! $this->canPublishWorkshop($workshop)) {
            return back()->withErrors([
                'status' => 'Complete all workshop requirements before publishing: workshop details, course modules and materials, quizzes, classroom package, and final assessment.',
            ]);
        }

        $workshop->update(['status' => 'published']);
        $this->ensureClassroomPackage($workshop);

        return redirect()
            ->route('trainer.workshops.show', $workshop)
            ->with('success', 'Workshop published! Teachers can now view and enroll in Discover Workshops.');
    }

    public function unpublish(Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);

        if (! in_array($workshop->status, ['published', 'ongoing'], true)) {
            return back()->withErrors([
                'status' => 'Only a published workshop can be unpublished.',
            ]);
        }

        $workshop->update(['status' => 'unpublished']);

        return redirect()
            ->route('trainer.workshops.show', $workshop)
            ->with('success', 'Workshop unpublished. Existing participant and training records were preserved.');
    }

    public function registerParticipant(Request $request, Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);

        $validated = $request->validate([
            'teacher_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $teacher = User::where('id', $validated['teacher_id'])
            ->where('role', 'teacher')
            ->where('is_active', true)
            ->first();

        abort_unless($teacher, 422, 'Select an active teacher account.');

        WorkshopTeacher::updateOrCreate(
            ['workshop_id' => $workshop->id, 'teacher_id' => $teacher->id],
            [
                'user_id' => $teacher->id,
                'status' => 'invited',
                'joined_at' => null,
            ]
        );

        return redirect()
            ->route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'participants'])
            ->with('success', $teacher->name.' was invited to this workshop.');
    }

    public function savePackage(Request $request, Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        ClassroomPackage::updateOrCreate(
            ['workshop_id' => $workshop->id],
            [
                'trainer_id' => $workshop->trainer_id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'is_published' => $request->boolean('is_published', true),
            ]
        );

        return redirect()
            ->route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package'])
            ->with('success', 'Classroom package saved.');
    }

    public function storePackageMaterial(Request $request, Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'material_type' => ['required', Rule::in([
                'student_manual',
                'teacher_guide',
                'classroom_activity',
                'worksheet',
                'student_assessment',
                'answer_key',
                'other',
            ])],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'max:20480'],
        ]);

        $package = $this->ensureClassroomPackage($workshop);
        $uploaded = $request->file('file');
        $storedPath = $uploaded->store('classroom_packages', 'public');
        $nextSequence = ($package->materials()->max('sequence') ?? 0) + 1;

        $package->materials()->create([
            'title' => $validated['title'],
            'material_type' => $validated['material_type'],
            'file_path' => $storedPath,
            'original_filename' => $uploaded->getClientOriginalName(),
            'description' => $validated['description'] ?? null,
            'sequence' => $nextSequence,
        ]);

        return redirect()
            ->route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package'])
            ->with('success', 'Classroom material added to package.');
    }

    public function destroyPackageMaterial(Workshop $workshop, ClassroomMaterial $material): RedirectResponse
    {
        $this->authorizeTrainer($workshop);

        $package = $workshop->classroomPackage;
        abort_unless($package && (int) $material->classroom_package_id === (int) $package->id, 404);

        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return redirect()
            ->route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package'])
            ->with('success', 'Classroom material removed.');
    }

    public function destroy(Workshop $workshop): RedirectResponse
    {
        $this->authorizeTrainer($workshop);

        $hasLearnerRecords = $workshop->workshopTeachers()->exists()
            || $workshop->certifications()->exists()
            || $workshop->moduleProgress()->exists()
            || $workshop->assessments()->whereHas('attempts')->exists();

        if ($hasLearnerRecords) {
            return back()->withErrors([
                'workshop' => 'This workshop has learner records and cannot be deleted. Change its status to draft instead.',
            ]);
        }

        $workshop->delete();

        return redirect()
            ->route('trainer.workshops.index')
            ->with('success', 'Workshop deleted successfully.');
    }

    private function rules(bool $isCreating = false): array
    {
        return [
            'course_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:start_date'],
            'status' => $isCreating
                ? ['nullable', Rule::in(['draft', 'published'])]
                : ['required', Rule::in(['draft', 'published', 'unpublished', 'ongoing'])],
        ];
    }

    private function availableCourses(?User $trainer = null)
    {
        $query = Course::query();

        if ($trainer) {
            $query->where('trainer_id', $trainer->id);
        } else {
            $query->whereIn('trainer_id', auth()->user()->accessibleTrainerIds());
        }

        return $query
            ->where('status', 'published')
            ->withCount('modules')
            ->with('modules')
            ->orderBy('title')
            ->get()
            ->each(fn (Course $course) => $course->setAttribute(
                'workshop_publishable',
                $this->canPublishWorkshopFor($course)
            ));
    }

    private function canPublishWorkshopFor(Course $course): bool
    {
        return $course->isPublicationReady();
    }

    private function canPublishWorkshop(Workshop $workshop): bool
    {
        $workshop->loadMissing([
            'course.modules.materials',
            'course.modules.quiz.questions.choices',
            'classroomPackage',
            'assessment.questions.choices',
        ]);

        $workshopInfoComplete = filled($workshop->title)
            && $workshop->start_date
            && $workshop->end_date
            && $workshop->registration_deadline;

        $courseReady = $workshop->course
            && $workshop->course->isPublicationReady();

        $packageReady = $workshop->classroomPackage
            && filled($workshop->classroomPackage->title)
            && $workshop->classroomPackage->is_published;

        $assessmentReady = $workshop->assessment
            && $workshop->assessment->is_published
            && $workshop->assessment->questions->isNotEmpty();

        return $workshopInfoComplete
            && $courseReady
            && $packageReady
            && $assessmentReady;
    }

    private function ensureClassroomPackage(Workshop $workshop): ClassroomPackage
    {
        return ClassroomPackage::firstOrCreate(
            ['workshop_id' => $workshop->id],
            [
                'trainer_id' => $workshop->trainer_id,
                'title' => $workshop->title . ' — Classroom Package',
                'description' => 'Classroom teaching toolkit and implementation guides unlocked upon certification.',
                'is_published' => true,
            ]
        );
    }

    private function authorizeTrainer(Workshop $workshop): void
    {
        abort_if($workshop->isSelfPaced(), 404);
        $accessibleIds = auth()->user() ? auth()->user()->accessibleTrainerIds() : [(int) auth()->id()];
        abort_unless(in_array((int) $workshop->trainer_id, $accessibleIds, true), 404);
    }
}
