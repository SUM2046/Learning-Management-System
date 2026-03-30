<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Batch;
use App\Models\StudentEnrollment;
use App\Models\Payment;
use App\Models\TimetableAttendance;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\ExamSubmission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index()
    {
        // Overall statistics
        $stats = [
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_courses' => Course::count(),
            'total_batches' => Batch::count(),
            'active_enrollments' => StudentEnrollment::where('status', 'active')->count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('total_amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'overdue_payments' => Payment::overdue()->count(),
        ];

        return view('admin.reports.index', compact('stats'));
    }

    /**
     * Display enrollment report
     */
    public function enrollments(Request $request)
    {
        $query = StudentEnrollment::with(['student.user', 'batch', 'degree']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('enrollment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('enrollment_date', '<=', $request->date_to);
        }

        $enrollments = $query->orderBy('enrollment_date', 'desc')->paginate(20);

        // Statistics
        $enrollmentStats = [
            'total' => StudentEnrollment::count(),
            'active' => StudentEnrollment::where('status', 'active')->count(),
            'pending' => StudentEnrollment::where('status', 'pending')->count(),
            'completed' => StudentEnrollment::where('status', 'completed')->count(),
            'suspended' => StudentEnrollment::where('status', 'suspended')->count(),
            'this_month' => StudentEnrollment::whereMonth('enrollment_date', now()->month)->count(),
        ];

        // Enrollments by batch
        $enrollmentsByBatch = Batch::withCount('studentEnrollments')
            ->orderBy('student_enrollments_count', 'desc')
            ->get();

        // Monthly trend (last 6 months)
        $monthlyTrend = StudentEnrollment::select(
            DB::raw('DATE_FORMAT(enrollment_date, "%Y-%m") as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('enrollment_date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $batches = Batch::all();

        return view('admin.reports.enrollments', compact(
            'enrollments',
            'enrollmentStats',
            'enrollmentsByBatch',
            'monthlyTrend',
            'batches'
        ));
    }

    /**
     * Display payment report
     */
    public function payments(Request $request)
    {
        $query = Payment::with(['student.user', 'enrollment']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        $payments = $query->orderBy('payment_date', 'desc')->paginate(20);

        // Payment statistics
        $paymentStats = [
            'total_revenue' => Payment::where('status', 'completed')->sum('total_amount'),
            'pending_amount' => Payment::where('status', 'pending')->sum('total_amount'),
            'overdue_amount' => Payment::overdue()->sum('total_amount'),
            'completed_count' => Payment::where('status', 'completed')->count(),
            'pending_count' => Payment::where('status', 'pending')->count(),
            'overdue_count' => Payment::overdue()->count(),
            'this_month_revenue' => Payment::where('status', 'completed')
                ->whereMonth('payment_date', now()->month)
                ->sum('total_amount'),
        ];

        // Revenue by payment method
        $revenueByMethod = Payment::select('payment_method', DB::raw('SUM(total_amount) as total'))
            ->where('status', 'completed')
            ->groupBy('payment_method')
            ->get();

        // Monthly revenue trend (last 6 months)
        $monthlyRevenue = Payment::select(
            DB::raw('DATE_FORMAT(payment_date, "%Y-%m") as month'),
            DB::raw('SUM(total_amount) as revenue')
        )
        ->where('status', 'completed')
        ->where('payment_date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        return view('admin.reports.payments', compact(
            'payments',
            'paymentStats',
            'revenueByMethod',
            'monthlyRevenue'
        ));
    }

    /**
     * Display attendance report
     */
    public function attendance(Request $request)
    {
        // Overall attendance statistics
        $attendanceStats = [
            'total_records' => TimetableAttendance::count(),
            'present' => TimetableAttendance::where('status', 'present')->count(),
            'absent' => TimetableAttendance::where('status', 'absent')->count(),
            'late' => TimetableAttendance::where('status', 'late')->count(),
            'excused' => TimetableAttendance::where('status', 'excused')->count(),
        ];

        $attendanceStats['present_percentage'] = $attendanceStats['total_records'] > 0 
            ? round(($attendanceStats['present'] / $attendanceStats['total_records']) * 100, 2) 
            : 0;

        // Attendance by batch
        $attendanceByBatch = Batch::with(['studentEnrollments.student'])
            ->get()
            ->map(function ($batch) {
                $students = $batch->studentEnrollments->pluck('student.id');
                $totalRecords = TimetableAttendance::whereIn('student_id', $students)->count();
                $presentRecords = TimetableAttendance::whereIn('student_id', $students)
                    ->where('status', 'present')->count();
                
                return [
                    'batch' => $batch,
                    'total_records' => $totalRecords,
                    'present_records' => $presentRecords,
                    'attendance_percentage' => $totalRecords > 0 
                        ? round(($presentRecords / $totalRecords) * 100, 2) 
                        : 0,
                ];
            });

        // Students with low attendance (below 75%)
        $lowAttendanceStudents = Student::with('user')
            ->get()
            ->map(function ($student) {
                $stats = $student->getAttendanceStats();
                return [
                    'student' => $student,
                    'stats' => $stats,
                ];
            })
            ->filter(function ($item) {
                return $item['stats']['attendance_percentage'] < 75 && $item['stats']['total'] > 0;
            })
            ->sortBy(function ($item) {
                return $item['stats']['attendance_percentage'];
            });

        // Weekly attendance trend (last 4 weeks)
        $weeklyTrend = TimetableAttendance::select(
            DB::raw('YEARWEEK(marked_at) as week'),
            DB::raw('SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present'),
            DB::raw('SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent'),
            DB::raw('COUNT(*) as total')
        )
        ->where('marked_at', '>=', now()->subWeeks(4))
        ->groupBy('week')
        ->orderBy('week')
        ->get();

        $batches = Batch::all();

        return view('admin.reports.attendance', compact(
            'attendanceStats',
            'attendanceByBatch',
            'lowAttendanceStudents',
            'weeklyTrend',
            'batches'
        ));
    }

    /**
     * Display course performance report
     */
    public function courses(Request $request)
    {
        $query = Course::with(['teacher.user', 'studentCourses', 'assignments', 'exams']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        $courses = $query->get()->map(function ($course) {
            $enrollmentCount = $course->studentCourses()->where('status', 'active')->count();
            $assignmentCount = $course->assignments()->count();
            $examCount = $course->exams()->count();
            
            $totalSubmissions = Submission::whereHas('assignment', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->count();
            
            $gradedSubmissions = Submission::whereHas('assignment', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->whereNotNull('grade')->count();
            
            $averageGrade = Submission::whereHas('assignment', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->whereNotNull('grade')->avg('grade');

            return [
                'course' => $course,
                'enrollment_count' => $enrollmentCount,
                'assignment_count' => $assignmentCount,
                'exam_count' => $examCount,
                'total_submissions' => $totalSubmissions,
                'graded_submissions' => $gradedSubmissions,
                'average_grade' => $averageGrade ? round($averageGrade, 2) : null,
            ];
        });

        $teachers = Teacher::with('user')->get();

        return view('admin.reports.courses', compact('courses', 'teachers'));
    }

    /**
     * Display student performance report
     */
    public function students(Request $request)
    {
        $query = Student::with(['user', 'batch']);

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        $students = $query->get()->map(function ($student) {
            $totalSubmissions = $student->submissions()->count();
            $gradedSubmissions = $student->submissions()->whereNotNull('grade')->count();
            $averageGrade = $student->submissions()->whereNotNull('grade')->avg('grade');
            $attendanceStats = $student->getAttendanceStats();
            
            $totalPaid = $student->payments()->where('status', 'completed')->sum('total_amount');
            $totalDue = $student->studentEnrollments()->sum('total_fee') - $totalPaid;

            return [
                'student' => $student,
                'total_submissions' => $totalSubmissions,
                'graded_submissions' => $gradedSubmissions,
                'average_grade' => $averageGrade ? round($averageGrade, 2) : null,
                'attendance_percentage' => $attendanceStats['attendance_percentage'],
                'total_paid' => $totalPaid,
                'total_due' => max(0, $totalDue),
            ];
        });

        $batches = Batch::all();

        return view('admin.reports.students', compact('students', 'batches'));
    }

    /**
     * Display teacher performance report
     */
    public function teachers(Request $request)
    {
        $teachers = Teacher::with(['user', 'courses'])->get()->map(function ($teacher) {
            $courseCount = $teacher->courses()->count();
            $studentCount = $teacher->courses()->withCount('studentCourses')->get()->sum('student_courses_count');
            
            $assignmentCount = Assignment::where('teacher_id', $teacher->id)->count();
            $examCount = Exam::where('teacher_id', $teacher->id)->count();
            
            $totalSubmissions = Submission::whereHas('assignment', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })->count();
            
            $gradedSubmissions = Submission::whereHas('assignment', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })->whereNotNull('grade')->count();
            
            $pendingSubmissions = $totalSubmissions - $gradedSubmissions;

            return [
                'teacher' => $teacher,
                'course_count' => $courseCount,
                'student_count' => $studentCount,
                'assignment_count' => $assignmentCount,
                'exam_count' => $examCount,
                'total_submissions' => $totalSubmissions,
                'graded_submissions' => $gradedSubmissions,
                'pending_submissions' => $pendingSubmissions,
            ];
        });

        return view('admin.reports.teachers', compact('teachers'));
    }

    /**
     * Export report data
     */
    public function export(Request $request, $type)
    {
        // This can be expanded to export reports to Excel/PDF
        // For now, we'll return a JSON response
        
        $data = match($type) {
            'enrollments' => StudentEnrollment::with(['student.user', 'batch', 'degree'])->get(),
            'payments' => Payment::with(['student.user'])->get(),
            'attendance' => TimetableAttendance::with(['student.user', 'timetableLesson'])->get(),
            default => [],
        };

        return response()->json($data);
    }
}



