<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\StudentCourse;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\TimetableLesson;
use App\Models\TimetableAttendance;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Get student's active enrollments
        $activeEnrollments = $student->activeEnrollments()->with(['degree', 'batch'])->get();
        
        // Get student's active courses
        $activeCourses = $student->activeCourses()->with('course')->get();
        
        // Get upcoming assignments (next 7 days)
        $upcomingAssignments = $this->getUpcomingAssignments($student);
        
        // Get upcoming exams (next 7 days)
        $upcomingExams = $this->getUpcomingExams($student);
        
        // Get recent grades
        $recentGrades = $this->getRecentGrades($student);
        
        // Get attendance summary
        $attendanceStats = $student->getAttendanceStats();
        
        // Ensure all keys are present
        $attendanceStats = array_merge([
            'total' => 0,
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'excused' => 0,
            'attendance_percentage' => 0
        ], $attendanceStats);
        
        // Get payment summary
        $paymentStats = $this->getPaymentStats($student);
        
        // Get today's classes
        $todayClasses = $this->getTodayClasses($student);
        
        // Get student's attendance records for today's classes
        $attendanceRecords = TimetableAttendance::where('student_id', $student->id)
            ->whereIn('timetable_lesson_id', $todayClasses->pluck('id'))
            ->pluck('timetable_lesson_id')
            ->toArray();
        
        // Check if student has pending enrollment
        $pendingEnrollment = $student->studentEnrollments()->where('status', 'pending')->first();

        return view('student.dashboard', compact(
            'student',
            'activeEnrollments',
            'activeCourses',
            'upcomingAssignments',
            'upcomingExams',
            'recentGrades',
            'attendanceStats',
            'paymentStats',
            'todayClasses',
            'attendanceRecords',
            'pendingEnrollment'
        ));
    }

    /**
     * Handle enrollment request
     */
    public function requestEnrollment(Request $request)
    {
        $student = Auth::user()->student;
        
        $request->validate([
            'enrollment_id' => 'required|exists:student_enrollments,id'
        ]);

        $enrollment = StudentEnrollment::findOrFail($request->enrollment_id);
        
        // Check if enrollment belongs to student
        if ($enrollment->student_id !== $student->id) {
            return redirect()->back()->with('error', 'Unauthorized enrollment request.');
        }

        // Update enrollment status to pending
        $enrollment->update(['status' => 'pending']);

        return redirect()->back()->with('success', 'Enrollment request submitted successfully. Please wait for admin approval.');
    }

    /**
     * Get upcoming assignments for student
     */
    private function getUpcomingAssignments($student)
    {
        // Get course IDs from student courses
        $courseIds = $student->studentCourses()->pluck('course_id');
        
        if ($courseIds->isEmpty()) {
            return collect([]);
        }
        
        return Assignment::whereIn('course_id', $courseIds)
            ->where('status', 'published')
            ->where('due_date', '>=', now())
            ->with('course')
            ->orderBy('due_date', 'asc')
            ->take(7)
            ->get();
    }

    /**
     * Get upcoming exams for student
     */
    private function getUpcomingExams($student)
    {
        $courseIds = $student->studentCourses()->pluck('course_id');
        
        if ($courseIds->isEmpty()) {
            return collect([]);
        }
        
        return Exam::whereIn('course_id', $courseIds)
            ->where('status', 'published')
            ->where('start_time', '>=', now())
            ->with('course')
            ->orderBy('start_time', 'asc')
            ->take(7)
            ->get();
    }

    /**
     * Get recent grades for student
     */
    private function getRecentGrades($student)
    {
        $submissions = $student->submissions()
            ->whereHas('assignment', function($query) {
                $query->where('status', 'published');
            })
            ->whereNotNull('final_grade')
            ->with(['assignment.course'])
            ->orderBy('graded_at', 'desc')
            ->limit(5)
            ->get();

        return $submissions->map(function($submission) {
            return [
                'type' => 'assignment',
                'item' => $submission->assignment,
                'grade' => $submission->final_grade,
                'max_points' => $submission->max_points,
                'percentage' => $submission->getGradePercentage(),
                'letter' => $submission->getGradeLetter(),
                'graded_at' => $submission->graded_at,
            ];
        });
    }

    /**
     * Get payment statistics for student
     */
    private function getPaymentStats($student)
    {
        $totalPaid = $student->payments()->where('status', 'completed')->sum('amount');
        $totalDue = $student->total_due;
        $pendingPayments = $student->payments()->where('status', 'pending')->count();
        $overduePayments = $student->payments()->overdue()->count();

        return [
            'total_paid' => $totalPaid,
            'total_due' => $totalDue,
            'pending_payments' => $pendingPayments,
            'overdue_payments' => $overduePayments,
            'payment_percentage' => $totalDue > 0 ? round(($totalPaid / ($totalPaid + $totalDue)) * 100, 2) : 100
        ];
    }

    /**
     * Get today's classes for student
     */
    private function getTodayClasses($student)
    {
        $batchIds = $student->studentEnrollments()->pluck('batch_id')->toArray();
        
        return TimetableLesson::whereHas('timetable', function($query) use ($batchIds) {
                $query->whereIn('batch_id', $batchIds)
                      ->where('status', 'active');
            })
            ->whereDate('actual_start_time', today())
            ->orWhere(function($query) use ($batchIds) {
                $query->whereHas('timetable', function($q) use ($batchIds) {
                    $q->whereIn('batch_id', $batchIds)
                      ->where('status', 'active');
                })
                ->whereNull('actual_start_time')
                ->whereHas('slot', function($slotQuery) {
                    $slotQuery->whereDate('start_time', today());
                });
            })
            ->with(['course', 'teacher', 'slot', 'timetable'])
            ->orderBy('actual_start_time')
            ->get();
    }
}