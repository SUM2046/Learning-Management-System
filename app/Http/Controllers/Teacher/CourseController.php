<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display teacher's assigned courses
     */
    public function index()
    {
        $teacher = Auth::user()->teacher;
        
        // Only show courses assigned to this teacher
        $courses = Course::where('teacher_id', $teacher->id)
            ->with(['studentCourses.student.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('teacher.courses.index', compact('courses'));
    }

    /**
     * Display a specific course assigned to the teacher
     */
    public function show(Course $course)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this course
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this course.');
        }

        $course->load(['studentCourses.student.user', 'assignments', 'lessons']);
        
        return view('teacher.courses.show', compact('course'));
    }

    /**
     * Display students enrolled in a course assigned to the teacher
     */
    public function students(Course $course)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this course
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view students for this course.');
        }

        $students = $course->studentCourses()
            ->with(['student.user'])
            ->where('status', 'active')
            ->paginate(15);

        return view('teacher.courses.students', compact('course', 'students'));
    }
}
