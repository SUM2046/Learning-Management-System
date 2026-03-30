<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $courses = Course::with(['instructor', 'enrollments'])->latest()->paginate(10);
        } elseif ($user->isInstructor()) {
            $courses = Course::where('instructor_id', $user->id)
                             ->withCount('enrollments')
                             ->latest()
                             ->paginate(10);
        } else {
            $courses = Course::published()->with('instructor')->withCount('enrollments')->latest()->paginate(10);
        }

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $this->authorizeInstructorOrAdmin();
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $this->authorizeInstructorOrAdmin();

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category'    => ['nullable', 'string', 'max:100'],
            'level'       => ['required', 'in:beginner,intermediate,advanced'],
            'status'      => ['required', 'in:draft,published,archived'],
        ]);

        $user = Auth::user();
        $data['instructor_id'] = $user->isAdmin() ? ($request->input('instructor_id') ?? $user->id) : $user->id;

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load(['instructor', 'enrollments.user']);
        $isEnrolled = false;

        if (Auth::check() && Auth::user()->isStudent()) {
            $isEnrolled = $course->enrollments()->where('user_id', Auth::id())->exists();
        }

        return view('courses.show', compact('course', 'isEnrolled'));
    }

    public function edit(Course $course)
    {
        $this->authorizeCourseEdit($course);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeCourseEdit($course);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category'    => ['nullable', 'string', 'max:100'],
            'level'       => ['required', 'in:beginner,intermediate,advanced'],
            'status'      => ['required', 'in:draft,published,archived'],
        ]);

        $course->update($data);

        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $this->authorizeCourseEdit($course);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    private function authorizeInstructorOrAdmin(): void
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isInstructor()) {
            abort(403, 'Unauthorized action.');
        }
    }

    private function authorizeCourseEdit(Course $course): void
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $course->instructor_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
