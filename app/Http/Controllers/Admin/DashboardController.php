<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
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
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Basic Statistics
        $stats = [
            'total_users' => User::count(),
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_courses' => Course::count(),
            'total_batches' => Batch::count(),
            'active_enrollments' => StudentEnrollment::where('status', 'active')->count(),
            'total_enrollments' => StudentEnrollment::count(),
            'pending_enrollments' => StudentEnrollment::where('status', 'pending')->count(),
        ];

        // User Distribution
        $usersByRole = User::select('role', DB::raw('count(*) as count'))
            ->groupBy('role')
            ->get();

        // Financial Statistics
        $financialStats = [
            'total_revenue' => Payment::where('status', 'completed')->sum('total_amount'),
            'pending_payments' => Payment::where('status', 'pending')->sum('total_amount'),
            'overdue_payments' => Payment::overdue()->sum('total_amount'),
            'this_month_revenue' => Payment::where('status', 'completed')
                ->whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('total_amount'),
            'completed_payment_count' => Payment::where('status', 'completed')->count(),
            'pending_payment_count' => Payment::where('status', 'pending')->count(),
        ];

        // Monthly Enrollment Trend (Last 6 months)
        $enrollmentTrend = StudentEnrollment::select(
            DB::raw('DATE_FORMAT(enrollment_date, "%Y-%m") as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('enrollment_date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Monthly Revenue Trend (Last 6 months)
        $revenueTrend = Payment::select(
            DB::raw('DATE_FORMAT(payment_date, "%Y-%m") as month'),
            DB::raw('SUM(total_amount) as revenue')
        )
        ->where('status', 'completed')
        ->where('payment_date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Attendance Statistics
        $attendanceStats = [
            'total_records' => TimetableAttendance::count(),
            'present' => TimetableAttendance::where('status', 'present')->count(),
            'absent' => TimetableAttendance::where('status', 'absent')->count(),
            'late' => TimetableAttendance::where('status', 'late')->count(),
        ];

        $attendanceStats['present_percentage'] = $attendanceStats['total_records'] > 0 
            ? round(($attendanceStats['present'] / $attendanceStats['total_records']) * 100, 2) 
            : 0;

        // Course Statistics
        $courseStats = [
            'published' => Course::where('status', 'published')->count(),
            'draft' => Course::where('status', 'draft')->count(),
            'total_assignments' => Assignment::count(),
            'total_exams' => Exam::count(),
        ];

        // Recent Activities
        $recentEnrollments = StudentEnrollment::with(['student.user', 'batch', 'degree'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentPayments = Payment::with(['student.user'])
            ->where('status', 'completed')
            ->orderBy('payment_date', 'desc')
            ->limit(5)
            ->get();

        // Top Performing Students (by average grade)
        $topStudents = Student::with('user')
            ->get()
            ->map(function ($student) {
                $avgGrade = Submission::where('student_id', $student->id)
                    ->whereNotNull('grade')
                    ->avg('grade');
                return [
                    'student' => $student,
                    'avg_grade' => $avgGrade,
                ];
            })
            ->filter(function ($item) {
                return $item['avg_grade'] !== null;
            })
            ->sortByDesc('avg_grade')
            ->take(5);

        // Enrollment Status Distribution
        $enrollmentsByStatus = StudentEnrollment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Courses by Status
        $coursesByStatus = Course::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'usersByRole',
            'financialStats',
            'enrollmentTrend',
            'revenueTrend',
            'attendanceStats',
            'courseStats',
            'recentEnrollments',
            'recentPayments',
            'topStudents',
            'enrollmentsByStatus',
            'coursesByStatus'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
