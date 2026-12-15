<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourseOversightController extends Controller
{
    /**
     * Display all courses and curriculum modules.
     */
    public function index(Request $request): View
    {
        $query = Course::with('trainer')
            ->withCount(['modules', 'workshops' => fn ($query) => $query->scheduled()])
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('trainer', function ($trainerQuery) use ($search) {
                        $trainerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['draft', 'published', 'unpublished'], true)) {
            $query->where('status', $request->input('status'));
        }

        $courses = $query->paginate(12)->withQueryString();
        $courseStats = [
            'total' => Course::count(),
            'published' => Course::where('status', 'published')->count(),
            'draft' => Course::where('status', 'draft')->count(),
            'unpublished' => Course::where('status', 'unpublished')->count(),
        ];

        return view('admin.courses.index', compact('courses', 'courseStats'));
    }

    /**
     * Display a single master course and its complete curriculum details.
     */
    public function show(Course $course): View
    {
        $course->load([
            'trainer',
            'modules.materials',
            'modules.quiz.questions.choices',
            'workshops' => fn ($query) => $query->scheduled()->with(['trainer', 'teachers']),
        ]);

        return view('admin.courses.show', compact('course'));
    }

    public function material(Course $course, Material $material)
    {
        abort_unless($course->modules()->whereKey($material->module_id)->exists(), 404);
        if ($preview = $material->presentationPreviewPath()) {
            return response()->file(Storage::disk('local')->path($preview), ['Content-Type' => 'application/pdf']);
        }

        $disk = $material->storageDisk();
        abort_unless($disk, 404);

        return in_array($material->type, ['video', 'pdf', 'image'], true)
            ? response()->file(Storage::disk($disk)->path($material->file_path))
            : Storage::disk($disk)->download($material->file_path);
    }
}
