<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $stats = [
                'total_students'     => User::where('role', 'student')->count(),
                'total_instructors'  => User::where('role', 'instructor')->count(),
                'total_courses'      => Course::count(),
                'total_enrollments'  => Enrollment::count(),
                'published_courses'  => Course::where('status', 'published')->count(),
                'active_enrollments' => Enrollment::where('status', 'active')->count(),
            ];
            $recent_courses     = Course::with('instructor')->latest()->take(5)->get();
            $recent_enrollments = Enrollment::with(['user', 'course'])->latest()->take(5)->get();

            return view('dashboard.admin', compact('stats', 'recent_courses', 'recent_enrollments'));
        }

        if ($user->isInstructor()) {
            $my_courses   = Course::where('instructor_id', $user->id)->withCount('enrollments')->get();
            $total_students = Enrollment::whereHas('course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            })->distinct('user_id')->count('user_id');

            return view('dashboard.instructor', compact('my_courses', 'total_students'));
        }

        // Student
        $enrollments      = $user->enrollments()->with('course.instructor')->get();
        $available_courses = Course::published()
                                   ->whereNotIn('id', $enrollments->pluck('course_id'))
                                   ->with('instructor')
                                   ->take(6)
                                   ->get();

        return view('dashboard.student', compact('enrollments', 'available_courses'));
    }
}
