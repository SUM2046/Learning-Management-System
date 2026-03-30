<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TimetableLesson;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\TimetableAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the teacher dashboard
     */
    public function index()
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            abort(403, 'Teacher profile not found.');
        }

        // Get today's lessons
        $todayLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->whereDate('created_at', today())
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->with(['course', 'lesson', 'slot'])
            ->orderBy('created_at')
            ->get();

        // Get upcoming lessons (next 7 days)
        $upcomingLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->where('status', 'scheduled')
            ->whereBetween('created_at', [now(), now()->addDays(7)])
            ->with(['course', 'lesson', 'slot'])
            ->orderBy('created_at')
            ->limit(5)
            ->get();

        // Get recent lessons (last 7 days)
        $recentLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->whereBetween('created_at', [now()->subDays(7), now()])
            ->with(['course', 'lesson', 'slot'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get teacher's courses
        $courses = $teacher->courses()->with(['enrollments'])->get();

        // Calculate statistics
        $totalStudents = $courses->sum(function ($course) {
            return $course->enrollments->count();
        });

        $totalLessons = TimetableLesson::where('teacher_id', $teacher->id)->count();
        $completedLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->where('status', 'completed')->count();
        $cancelledLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->where('status', 'cancelled')->count();

        // Get pending assignments to grade
        $pendingAssignments = Assignment::whereHas('course', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->whereHas('submissions', function($query) {
            $query->whereNull('grade');
        })->with(['course', 'submissions'])->get();

        // Get attendance statistics for today
        $todayAttendance = TimetableAttendance::whereHas('timetableLesson', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->whereDate('created_at', today())->get();

        $attendanceStats = [
            'total' => $todayAttendance->count(),
            'present' => $todayAttendance->where('status', 'present')->count(),
            'absent' => $todayAttendance->where('status', 'absent')->count(),
            'late' => $todayAttendance->where('status', 'late')->count(),
        ];

        return view('teacher.dashboard', compact(
            'teacher',
            'courses',
            'totalStudents',
            'todayLessons',
            'upcomingLessons',
            'recentLessons',
            'totalLessons',
            'completedLessons',
            'cancelledLessons',
            'pendingAssignments',
            'attendanceStats'
        ));
    }
}
