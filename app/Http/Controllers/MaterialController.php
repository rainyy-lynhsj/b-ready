<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use App\Models\Module;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function forWorkshop(Request $request, Workshop $workshop)
    {
        $workshop = Workshop::forTrainer($request->user())
            ->with([
                'course.modules.course',
                'course.modules.materials',
                'workshopModules.module.course',
                'workshopModules.module.materials',
                'modules.course',
                'modules.materials',
            ])
            ->findOrFail($workshop->id);

        $trainerIds = array_map('intval', $request->user()->accessibleTrainerIds());
        $modules = $workshop->ordered_modules
            ->filter(fn (Module $module) => $module->course
                && in_array((int) $module->course->trainer_id, $trainerIds, true))
            ->unique('id')
            ->values();

        return view('trainer.materials.index', compact('workshop', 'modules'));
    }

    public function create(Request $request, $courseId, $moduleId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);
        $workshop = $this->resolveWorkshopContext($request, $module);

        return view(
            'trainer.materials.create',
            compact('course', 'module', 'workshop')
        );
    }

    public function store(Request $request, $courseId, $moduleId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);
        $workshop = $this->resolveWorkshopContext($request, $module);
        $fileUploadLimit = $request->input('type') === 'video' ? '200 MB' : '50 MB';

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => [
                'required',
                'in:pdf,presentation,video,image,external_resource',
            ],
            'description' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url'],
            'file' => $this->fileRules($request->input('type')),
            'preview_pdf' => ['exclude_unless:type,presentation', 'nullable', 'file', 'mimes:pdf', 'max:51200'],
        ], [
            'file.uploaded' => "The upload failed. Make sure the file is within the {$fileUploadLimit} limit and try again.",
        ]);

        if ($validated['type'] === 'external_resource') {
            if (empty($validated['external_url'])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'external_url' => 'External resource links require a valid URL.',
                ]);
            }
        } elseif (! $request->hasFile('file')) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'file' => 'Upload a file for this material type.',
            ]);
        }

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materials', 'local');
            $validated['file_path'] = $path;
        }

        $this->storePresentationPreview($validated);
        unset($validated['file'], $validated['preview_pdf']);
        $validated['module_id'] = $module->id;

        Material::create($validated);

        return $this->redirectAfterMutation($course, $workshop)
            ->with('success', 'Material created successfully.');
    }

    public function edit(Request $request, $courseId, $moduleId, $materialId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);
        $workshop = $this->resolveWorkshopContext($request, $module);
        $fileUploadLimit = $request->input('type') === 'video' ? '200 MB' : '50 MB';

        $material = Material::where('module_id', $module->id)
            ->findOrFail($materialId);

        return view(
            'trainer.materials.edit',
            compact('course', 'module', 'material', 'workshop')
        );
    }

    public function update(
        Request $request,
        $courseId,
        $moduleId,
        $materialId
    ) {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);
        $workshop = $this->resolveWorkshopContext($request, $module);

        $material = Material::where('module_id', $module->id)
            ->findOrFail($materialId);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => [
                'required',
                'in:pdf,presentation,video,image,external_resource',
            ],
            'description' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url'],
            'file' => $this->fileRules($request->input('type')),
            'preview_pdf' => ['exclude_unless:type,presentation', 'nullable', 'file', 'mimes:pdf', 'max:51200'],
        ], [
            'file.uploaded' => "The upload failed. Make sure the file is within the {$fileUploadLimit} limit and try again.",
        ]);

        if ($validated['type'] === 'external_resource' && empty($validated['external_url'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'external_url' => 'External resource links require a valid URL.',
            ]);
        }

        $oldFilePath = $material->file_path;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materials', 'local');
            $validated['file_path'] = $path;
        }

        $this->storePresentationPreview($validated, $oldFilePath);
        unset($validated['file'], $validated['preview_pdf']);

        $material->update($validated);
        if ($oldFilePath && isset($validated['file_path'])) {
            Storage::disk('local')->delete([$oldFilePath, $oldFilePath . '.preview.pdf']);
            Storage::disk('public')->delete($oldFilePath);
        }

        return $this->redirectAfterMutation($course, $workshop)
            ->with('success', 'Material updated successfully.');
    }

    public function destroy(Request $request, $courseId, $moduleId, $materialId)
    {
        $course = Course::forTrainer()
            ->findOrFail($courseId);

        $module = Module::where('course_id', $course->id)
            ->findOrFail($moduleId);
        $workshop = $this->resolveWorkshopContext($request, $module);

        $material = Material::where('module_id', $module->id)
            ->findOrFail($materialId);

        $material->delete();
        if ($material->file_path) {
            Storage::disk('local')->delete([$material->file_path, $material->file_path . '.preview.pdf']);
            Storage::disk('public')->delete($material->file_path);
        }

        return $this->redirectAfterMutation($course, $workshop)
            ->with('success', 'Material deleted successfully.');
    }

    public function viewFile(Request $request, $courseId, $moduleId, $materialId)
    {
        $material = $this->findTrainerMaterial($request, $courseId, $moduleId, $materialId);
        if ($material->type === 'presentation') {
            $preview = $material->presentationPreviewPath();
            abort_unless($preview, 404);

            return response()->file(Storage::disk('local')->path($preview), ['Content-Type' => 'application/pdf']);
        }

        abort_unless(in_array($material->type, ['pdf', 'video', 'image'], true), 404);

        $disk = $material->storageDisk();
        abort_unless($disk, 404);

        return response()->file(Storage::disk($disk)->path($material->file_path));
    }

    public function download(Request $request, $courseId, $moduleId, $materialId)
    {
        $material = $this->findTrainerMaterial($request, $courseId, $moduleId, $materialId);
        $disk = $material->storageDisk();
        abort_unless($disk, 404);

        return Storage::disk($disk)->download($material->file_path);
    }

    private function fileRules(?string $type): array
    {
        return match ($type) {
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
            'presentation' => ['nullable', 'file', 'mimes:ppt,pptx', 'max:51200'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/mpeg,video/quicktime', 'max:204800'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:51200'],
            'external_resource' => ['nullable'],
            default => ['nullable', 'file', 'max:51200'],
        };
    }

    private function storePresentationPreview(array $validated, ?string $existingPath = null): void
    {
        if (! isset($validated['preview_pdf'])) {
            return;
        }

        $path = $validated['file_path'] ?? $existingPath;
        if (! $path || ! $validated['preview_pdf']->storeAs(dirname($path), basename($path) . '.preview.pdf', 'local')) {
            throw \Illuminate\Validation\ValidationException::withMessages(['preview_pdf' => 'The slide preview could not be saved.']);
        }
    }

    private function findTrainerMaterial(Request $request, $courseId, $moduleId, $materialId): Material
    {
        $course = Course::forTrainer()->findOrFail($courseId);
        $module = $course->modules()->findOrFail($moduleId);
        $this->resolveWorkshopContext($request, $module);

        return $module->materials()->findOrFail($materialId);
    }

    private function resolveWorkshopContext(Request $request, Module $module): ?Workshop
    {
        $workshopId = $request->input('workshop_id');
        if (! $workshopId) {
            return null;
        }

        $workshop = Workshop::forTrainer($request->user())->findOrFail($workshopId);
        abort_unless(
            $workshop->ordered_modules->contains(fn (Module $assignedModule) => (int) $assignedModule->id === (int) $module->id),
            404
        );

        return $workshop;
    }

    private function redirectAfterMutation(Course $course, ?Workshop $workshop)
    {
        return $workshop
            ? redirect()->route('trainer.workshops.materials.index', $workshop)
            : redirect()->route('trainer.courses.show', $course->id);
    }
}
