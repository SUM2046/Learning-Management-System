<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teacher = Auth::user()->teacher;
        $courseIds = Course::where('teacher_id', $teacher->id)->pluck('id');
        $modules = Module::whereIn('course_id', $courseIds)
            ->with(['course', 'lessons'])
            ->withCount('lessons')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('teacher.modules.index', compact('modules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teacher = Auth::user()->teacher;
        $courses = Course::where('teacher_id', $teacher->id)->get();
        return view('teacher.modules.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        // Verify that the course belongs to this teacher
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();

        Module::create($request->all());

        return redirect()->route('teacher.modules.index')->with('success', 'Module created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Module $module)
    {
        $teacher = Auth::user()->teacher;
        
        // Verify that the module's course belongs to this teacher
        if ($module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this module.');
        }

        $module->load('course', 'lessons');
        return view('teacher.modules.show', compact('module'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module)
    {
        $teacher = Auth::user()->teacher;
        
        // Verify that the module's course belongs to this teacher
        if ($module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to edit this module.');
        }

        $courses = Course::where('teacher_id', $teacher->id)->get();
        return view('teacher.modules.edit', compact('module', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module)
    {
        $teacher = Auth::user()->teacher;
        
        // Verify that the module's course belongs to this teacher
        if ($module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to update this module.');
        }

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        // Verify that the new course belongs to this teacher
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();

        $module->update($request->all());

        return redirect()->route('teacher.modules.index')->with('success', 'Module updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module)
    {
        $teacher = Auth::user()->teacher;
        
        // Verify that the module's course belongs to this teacher
        if ($module->course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to delete this module.');
        }

        $module->delete();

        return redirect()->route('teacher.modules.index')->with('success', 'Module deleted successfully.');
    }
}
