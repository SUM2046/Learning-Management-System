<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\TimetableAttendance;
use App\Models\TimetableLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display student's attendance overview
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Get attendance statistics
        $attendanceStats = $student->getAttendanceStats();

        // Get recent attendance records
        $recentAttendance = $student->timetableAttendances()
            ->with(['timetableLesson.course', 'timetableLesson.teacher', 'timetableLesson.slot'])
            ->orderBy('marked_at', 'desc')
            ->limit(20)
            ->get();

        // Get attendance by course
        $attendanceByCourse = $this->getAttendanceByCourse($student);

        // Get monthly attendance trend
        $monthlyTrend = $this->getMonthlyAttendanceTrend($student);

        return view('student.attendance.index', compact(
            'attendanceStats',
            'recentAttendance',
            'attendanceByCourse',
            'monthlyTrend'
        ));
    }

    /**
     * Show attendance for a specific course
     */
    public function courseAttendance(Request $request)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $courseId = $request->get('course_id');
        
        if (!$courseId) {
            return redirect()->route('student.attendance.index');
        }

        // Check if student is enrolled in this course
        $studentCourse = $student->activeCourses()->where('course_id', $courseId)->first();
        
        if (!$studentCourse) {
            abort(403, 'You are not enrolled in this course.');
        }

        $course = $studentCourse->course;

        // Get attendance records for this course
        $attendanceRecords = $student->timetableAttendances()
            ->whereHas('timetableLesson', function($query) use ($courseId) {
                $query->where('course_id', $courseId);
            })
            ->with(['timetableLesson.teacher', 'timetableLesson.slot'])
            ->orderBy('marked_at', 'desc')
            ->get();

        // Calculate course-specific attendance stats
        $courseStats = $this->calculateCourseAttendanceStats($attendanceRecords);

        return view('student.attendance.course', compact(
            'course',
            'attendanceRecords',
            'courseStats'
        ));
    }

    /**
     * Get attendance by course
     */
    private function getAttendanceByCourse($student)
    {
        $courseIds = $student->activeCourses()->pluck('course_id');
        
        $attendanceByCourse = collect();
        
        foreach ($courseIds as $courseId) {
            $course = \App\Models\Course::find($courseId);
            
            $attendanceRecords = $student->timetableAttendances()
                ->whereHas('timetableLesson', function($query) use ($courseId) {
                    $query->where('course_id', $courseId);
                })
                ->get();

            $totalLessons = $attendanceRecords->count();
            $presentCount = $attendanceRecords->where('status', 'present')->count();
            $absentCount = $attendanceRecords->where('status', 'absent')->count();
            $lateCount = $attendanceRecords->where('status', 'late')->count();
            $excusedCount = $attendanceRecords->where('status', 'excused')->count();
            
            $attendancePercentage = $totalLessons > 0 ? round(($presentCount / $totalLessons) * 100, 2) : 0;

            $attendanceByCourse->push([
                'course' => $course,
                'total_lessons' => $totalLessons,
                'present' => $presentCount,
                'absent' => $absentCount,
                'late' => $lateCount,
                'excused' => $excusedCount,
                'attendance_percentage' => $attendancePercentage,
            ]);
        }

        return $attendanceByCourse;
    }

    /**
     * Get monthly attendance trend
     */
    private function getMonthlyAttendanceTrend($student)
    {
        $trend = collect();
        
        // Get last 6 months
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $startOfMonth = $month->copy()->startOfMonth();
            $endOfMonth = $month->copy()->endOfMonth();
            
            $monthlyAttendance = $student->timetableAttendances()
                ->whereBetween('marked_at', [$startOfMonth, $endOfMonth])
                ->get();

            $totalLessons = $monthlyAttendance->count();
            $presentCount = $monthlyAttendance->where('status', 'present')->count();
            $absentCount = $monthlyAttendance->where('status', 'absent')->count();
            $attendancePercentage = $totalLessons > 0 ? round(($presentCount / $totalLessons) * 100, 2) : 0;

            $trend->push([
                'month' => $month->format('M Y'),
                'total_lessons' => $totalLessons,
                'present' => $presentCount,
                'absent' => $absentCount,
                'attendance_percentage' => $attendancePercentage,
            ]);
        }

        return $trend;
    }

    /**
     * Calculate course-specific attendance statistics
     */
    private function calculateCourseAttendanceStats($attendanceRecords)
    {
        $totalLessons = $attendanceRecords->count();
        $presentCount = $attendanceRecords->where('status', 'present')->count();
        $absentCount = $attendanceRecords->where('status', 'absent')->count();
        $lateCount = $attendanceRecords->where('status', 'late')->count();
        $excusedCount = $attendanceRecords->where('status', 'excused')->count();
        
        $attendancePercentage = $totalLessons > 0 ? round(($presentCount / $totalLessons) * 100, 2) : 0;

        return [
            'total_lessons' => $totalLessons,
            'present' => $presentCount,
            'absent' => $absentCount,
            'late' => $lateCount,
            'excused' => $excusedCount,
            'attendance_percentage' => $attendancePercentage,
        ];
    }

    /**
     * Get attendance calendar data
     */
    public function getCalendarData(Request $request)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return response()->json(['error' => 'Student profile not found.'], 400);
        }

        $startDate = $request->get('start', now()->startOfMonth());
        $endDate = $request->get('end', now()->endOfMonth());

        $attendanceRecords = $student->timetableAttendances()
            ->whereBetween('marked_at', [$startDate, $endDate])
            ->with(['timetableLesson.course', 'timetableLesson.slot'])
            ->get();

        $calendarData = $attendanceRecords->map(function($attendance) {
            return [
                'id' => $attendance->id,
                'title' => $attendance->timetableLesson->course->title,
                'start' => $attendance->marked_at->format('Y-m-d H:i:s'),
                'end' => $attendance->marked_at->addMinutes(60)->format('Y-m-d H:i:s'),
                'status' => $attendance->status,
                'color' => $this->getStatusColor($attendance->status),
                'extendedProps' => [
                    'course' => $attendance->timetableLesson->course->title,
                    'teacher' => $attendance->timetableLesson->teacher->user->name ?? 'N/A',
                    'notes' => $attendance->notes,
                ]
            ];
        });

        return response()->json($calendarData);
    }

    /**
     * Get status color for calendar
     */
    private function getStatusColor($status)
    {
        return match($status) {
            'present' => '#28a745',
            'absent' => '#dc3545',
            'late' => '#ffc107',
            'excused' => '#17a2b8',
            default => '#6c757d'
        };
    }
}

