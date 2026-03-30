<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Lesson::with('module.course');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhereHas('module', function($moduleQuery) use ($search) {
                      $moduleQuery->where('title', 'like', "%{$search}%")
                                  ->orWhereHas('course', function($courseQuery) use ($search) {
                                      $courseQuery->where('title', 'like', "%{$search}%");
                                  });
                  });
            });
        }

        // Filter by lesson type
        if ($request->filled('type_filter')) {
            $query->where('type', $request->type_filter);
        }

        // Filter by module
        if ($request->filled('module_filter')) {
            $query->where('module_id', $request->module_filter);
        }

        // Filter by course
        if ($request->filled('course_filter')) {
            $query->whereHas('module', function($moduleQuery) use ($request) {
                $moduleQuery->where('course_id', $request->course_filter);
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $lessons = $query->paginate($perPage)->withQueryString();

        $modules = Module::with('course')->get();
        $courses = Course::all();
        return view('admin.lessons.index', compact('lessons', 'modules', 'courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $modules = Module::with('course')->get();
        return view('admin.lessons.create', compact('modules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:video,text,lecture',
            'video_url' => 'nullable|url',
            'file_path' => 'nullable|string',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            'order' => 'required|integer|min:0',
            'duration_minutes' => 'nullable|integer|min:0',
            'lecture_time' => 'nullable|date_format:H:i',
        ]);

        $data = $request->all();

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            $data['file_path'] = $request->file('pdf_file')->store('lesson-files', 'public');
        }

        Lesson::create($data);

        return redirect()->route('admin.lessons.index')->with('success', 'Lesson created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lesson $lesson)
    {
        $lesson->load('module.course');
        return view('admin.lessons.show', compact('lesson'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lesson $lesson)
    {
        $modules = Module::with('course')->get();
        return view('admin.lessons.edit', compact('lesson', 'modules'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lesson $lesson)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:video,text,lecture',
            'video_url' => 'nullable|url',
            'file_path' => 'nullable|string',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            'order' => 'required|integer|min:0',
            'duration_minutes' => 'nullable|integer|min:0',
            'lecture_time' => 'nullable|date_format:H:i',
        ]);

        $data = $request->all();

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            // Delete old file if exists
            if ($lesson->file_path && \Storage::disk('public')->exists($lesson->file_path)) {
                \Storage::disk('public')->delete($lesson->file_path);
            }
            $data['file_path'] = $request->file('pdf_file')->store('lesson-files', 'public');
        }

        $lesson->update($data);

        return redirect()->route('admin.lessons.index')->with('success', 'Lesson updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('admin.lessons.index')->with('success', 'Lesson deleted successfully.');
    }
}
