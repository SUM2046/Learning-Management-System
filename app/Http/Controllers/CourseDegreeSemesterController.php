<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Degree;
use App\Models\Semester;
use App\Models\CourseDegreeSemester;
use Illuminate\Http\Request;

class CourseDegreeSemesterController extends Controller
{
    public function index()
    {
        $assignments = CourseDegreeSemester::with('course', 'degree', 'semester')->get();
        return view('admin.course-degree-semesters.index', compact('assignments'));
    }

    public function create()
    {
        $courses = Course::all();
        $degrees = Degree::all();
        $semesters = Semester::with('degree')->get();
        return view('admin.course-degree-semesters.create', compact('courses', 'degrees', 'semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'degree_id' => 'required|exists:degrees,id',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        // Check if assignment already exists
        $exists = CourseDegreeSemester::where('course_id', $request->course_id)
                                      ->where('degree_id', $request->degree_id)
                                      ->where('semester_id', $request->semester_id)
                                      ->exists();

        if ($exists) {
            return back()->withErrors(['assignment' => 'This course is already assigned to this degree and semester.']);
        }

        CourseDegreeSemester::create($request->all());

        return redirect()->route('admin.course-degree-semesters.index')->with('success', 'Course assigned to degree and semester successfully.');
    }

    public function destroy($id)
    {
        $assignment = CourseDegreeSemester::findOrFail($id);
        $assignment->delete();

        return redirect()->route('admin.course-degree-semesters.index')->with('success', 'Course assignment removed successfully.');
    }
}
