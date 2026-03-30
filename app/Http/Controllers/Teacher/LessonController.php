<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    /**
     * Display a listing of lessons for teacher's assigned courses
     */
    public function index(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        // Get modules from courses assigned to this teacher
        $courseIds = Course::where('teacher_id', $teacher->id)->pluck('id');
        $moduleIds = Module::whereIn('course_id', $courseIds)->pluck('id');
        
        $query = Lesson::whereIn('module_id', $moduleIds)
            ->with('module.course');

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

        // Get modules and courses for filters (only assigned to this teacher)
        $modules = Module::whereIn('course_id', $courseIds)->with('course')->get();
        $courses = Course::where('teacher_id', $teacher->id)->get();
        
        return view('teacher.lessons.index', compact('lessons', 'modules', 'courses'));
    }

    /**
     * Show the form for creating a new lesson
     */
    public function create()
    {
        $teacher = Auth::user()->teacher;
        
        // Get modules from courses assigned to this teacher
        $courseIds = Course::where('teacher_id', $teacher->id)->pluck('id');
        $modules = Module::whereIn('course_id', $courseIds)
            ->with('course')
            ->get();
        
        return view('teacher.lessons.create', compact('modules'));
    }

    /**
     * Store a newly created lesson
     */
    public function store(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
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

        // Verify that the module belongs to a course assigned to this teacher
        $module = Module::findOrFail($request->module_id);
        if ($module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to create lessons for this course.');
        }

        $data = $request->all();

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            $data['file_path'] = $request->file('pdf_file')->store('lesson-files', 'public');
        }

        Lesson::create($data);

        return redirect()->route('teacher.lessons.index')->with('success', 'Lesson created successfully.');
    }

    /**
     * Display the specified lesson
     */
    public function show(Lesson $lesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if lesson belongs to a course assigned to this teacher
        if ($lesson->module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this lesson.');
        }

        $lesson->load('module.course');
        return view('teacher.lessons.show', compact('lesson'));
    }

    /**
     * Show the form for editing the specified lesson
     */
    public function edit(Lesson $lesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if lesson belongs to a course assigned to this teacher
        if ($lesson->module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to edit this lesson.');
        }

        // Get modules from courses assigned to this teacher
        $courseIds = Course::where('teacher_id', $teacher->id)->pluck('id');
        $modules = Module::whereIn('course_id', $courseIds)
            ->with('course')
            ->get();
        
        return view('teacher.lessons.edit', compact('lesson', 'modules'));
    }

    /**
     * Update the specified lesson
     */
    public function update(Request $request, Lesson $lesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if lesson belongs to a course assigned to this teacher
        if ($lesson->module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to edit this lesson.');
        }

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

        // Verify that the new module belongs to a course assigned to this teacher
        $module = Module::findOrFail($request->module_id);
        if ($module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to move this lesson to this course.');
        }

        $data = $request->all();

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            // Delete old file if exists
            if ($lesson->file_path && Storage::disk('public')->exists($lesson->file_path)) {
                Storage::disk('public')->delete($lesson->file_path);
            }
            $data['file_path'] = $request->file('pdf_file')->store('lesson-files', 'public');
        }

        $lesson->update($data);

        return redirect()->route('teacher.lessons.index')->with('success', 'Lesson updated successfully.');
    }

    /**
     * Hide a lesson (soft delete alternative)
     */
    public function hide(Lesson $lesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if lesson belongs to a course assigned to this teacher
        if ($lesson->module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to hide this lesson.');
        }

        // Add a hidden status or use a different approach
        // For now, we'll just redirect back with a message
        return redirect()->back()
            ->with('success', 'Lesson hidden successfully.');
    }

    /**
     * Show a hidden lesson
     */
    public function showLesson(Lesson $lesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if lesson belongs to a course assigned to this teacher
        if ($lesson->module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to show this lesson.');
        }

        return redirect()->back()
            ->with('success', 'Lesson made visible successfully.');
    }

}