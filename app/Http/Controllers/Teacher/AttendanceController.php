<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TimetableAttendance;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display attendance overview
     */
    public function index()
    {
        $teacher = Auth::user()->teacher;
        
        $courses = $teacher->courses()->with(['studentCourses.student.user'])->get();
        
        $attendanceStats = [];
        foreach ($courses as $course) {
            $totalStudents = $course->studentCourses->count();
            $totalLessons = $course->timetableLessons()->where('teacher_id', $teacher->id)->count();
            
            $attendanceStats[$course->id] = [
                'course' => $course,
                'total_students' => $totalStudents,
                'total_lessons' => $totalLessons,
                'average_attendance' => $this->calculateCourseAttendancePercentage($course, $teacher),
            ];
        }
        
        return view('teacher.attendance.index', compact('attendanceStats'));
    }

    /**
     * Display attendance for a specific course
     */
    public function courseAttendance(Course $course)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this course
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view attendance for this course.');
        }

        $students = $course->studentCourses()
            ->with(['student.user'])
            ->where('status', 'active')
            ->get();

        $lessons = $course->timetableLessons()
            ->where('teacher_id', $teacher->id)
            ->orderBy('created_at')
            ->get();

        $attendanceData = [];
        foreach ($students as $enrollment) {
            $studentAttendance = [];
            $totalLessons = 0;
            $presentLessons = 0;
            
            foreach ($lessons as $lesson) {
                $attendance = TimetableAttendance::where('timetable_lesson_id', $lesson->id)
                    ->where('student_id', $enrollment->student_id)
                    ->first();
                
                if ($attendance) {
                    $totalLessons++;
                    if ($attendance->status === 'present') {
                        $presentLessons++;
                    }
                    $studentAttendance[$lesson->id] = $attendance;
                }
            }
            
            $attendanceData[$enrollment->student_id] = [
                'student' => $enrollment->student,
                'attendance' => $studentAttendance,
                'total_lessons' => $totalLessons,
                'present_lessons' => $presentLessons,
                'attendance_percentage' => $totalLessons > 0 ? round(($presentLessons / $totalLessons) * 100, 2) : 0,
            ];
        }

    // Convert attendance data array into a Collection so blade can use Collection methods
    $attendanceData = collect($attendanceData);

    return view('teacher.attendance.course', compact('course', 'students', 'lessons', 'attendanceData'));
    }

    /**
     * Display attendance for a specific student
     */
    public function studentAttendance(Student $student)
    {
        $teacher = Auth::user()->teacher;
        
        $courses = $teacher->courses()
            ->whereHas('enrollments', function($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->get();

        $attendanceData = [];
        foreach ($courses as $course) {
            $lessons = $course->timetableLessons()
                ->where('teacher_id', $teacher->id)
                ->orderBy('created_at')
                ->get();

            $courseAttendance = [];
            $totalLessons = 0;
            $presentLessons = 0;
            
            foreach ($lessons as $lesson) {
                $attendance = TimetableAttendance::where('timetable_lesson_id', $lesson->id)
                    ->where('student_id', $student->id)
                    ->first();
                
                if ($attendance) {
                    $totalLessons++;
                    if ($attendance->status === 'present') {
                        $presentLessons++;
                    }
                    $courseAttendance[$lesson->id] = $attendance;
                }
            }
            
            $attendanceData[$course->id] = [
                'course' => $course,
                'attendance' => $courseAttendance,
                'total_lessons' => $totalLessons,
                'present_lessons' => $presentLessons,
                'attendance_percentage' => $totalLessons > 0 ? round(($presentLessons / $totalLessons) * 100, 2) : 0,
            ];
        }

    // Convert attendance data array into a Collection for consistency
    $attendanceData = collect($attendanceData);

    return view('teacher.attendance.student', compact('student', 'attendanceData'));
    }

    /**
     * Calculate course attendance percentage
     */
    private function calculateCourseAttendancePercentage(Course $course, $teacher)
    {
        $lessons = $course->timetableLessons()
            ->where('teacher_id', $teacher->id)
            ->get();

        $totalAttendanceRecords = 0;
        $presentRecords = 0;

        foreach ($lessons as $lesson) {
            $attendanceRecords = TimetableAttendance::where('timetable_lesson_id', $lesson->id)->get();
            $totalAttendanceRecords += $attendanceRecords->count();
            $presentRecords += $attendanceRecords->where('status', 'present')->count();
        }

        return $totalAttendanceRecords > 0 ? round(($presentRecords / $totalAttendanceRecords) * 100, 2) : 0;
    }
}

