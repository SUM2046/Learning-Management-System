<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $enrollments = Enrollment::with(['user', 'course'])->latest()->paginate(15);
        } elseif ($user->isInstructor()) {
            $enrollments = Enrollment::whereHas('course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            })->with(['user', 'course'])->latest()->paginate(15);
        } else {
            $enrollments = $user->enrollments()->with('course.instructor')->latest()->paginate(15);
        }

        return view('enrollments.index', compact('enrollments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $user   = Auth::user();
        $course = Course::findOrFail($request->course_id);

        if ($course->status !== 'published') {
            return back()->with('error', 'This course is not available for enrollment.');
        }

        $existing = Enrollment::where('user_id', $user->id)
                               ->where('course_id', $course->id)
                               ->first();

        if ($existing) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        Enrollment::create([
            'user_id'   => $user->id,
            'course_id' => $course->id,
            'status'    => 'active',
            'progress'  => 0,
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Successfully enrolled in ' . $course->title);
    }

    public function updateProgress(Request $request, Enrollment $enrollment)
    {
        if ($enrollment->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $status = $request->progress == 100 ? 'completed' : 'active';

        $enrollment->update([
            'progress' => $request->progress,
            'status'   => $status,
        ]);

        return back()->with('success', 'Progress updated.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && $enrollment->user_id !== $user->id) {
            abort(403);
        }

        $enrollment->delete();

        return redirect()->route('enrollments.index')->with('success', 'Enrollment removed.');
    }
}
