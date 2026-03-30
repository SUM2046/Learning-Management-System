<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Student;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\ExamSubmission;
use App\Models\TimetableAttendance;
use App\Models\TimetableLesson;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reports overview
     */
    public function index()
    {
        $teacher = Auth::user()->teacher;
        
        // Overall statistics
        $stats = [
            'total_courses' => $teacher->courses()->count(),
            'total_students' => $teacher->courses()->withCount('studentCourses')->get()->sum('student_courses_count'),
            'total_assignments' => $teacher->assignments()->count(),
            'total_exams' => $teacher->exams()->count(),
            'pending_submissions' => Submission::whereHas('assignment', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })->whereNull('grade')->count(),
            'completed_lessons' => $teacher->timetableLessons()->where('status', 'completed')->count(),
        ];

        // Course performance summary
        $coursePerformance = $teacher->courses()->get()->map(function ($course) {
            $enrollmentCount = $course->studentCourses()->where('status', 'active')->count();
            $assignmentCount = $course->assignments()->count();
            $avgGrade = Submission::whereHas('assignment', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->whereNotNull('grade')->avg('grade');

            return [
                'course' => $course,
                'enrollment_count' => $enrollmentCount,
                'assignment_count' => $assignmentCount,
                'average_grade' => $avgGrade ? round($avgGrade, 2) : null,
            ];
        });

        return view('teacher.reports.index', compact('teacher', 'stats', 'coursePerformance'));
    }

    /**
     * Display attendance reports
     */
    public function attendance(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $query = $teacher->courses()->with(['studentCourses.student.user']);
        
        if ($request->filled('course_id')) {
            $query->where('id', $request->course_id);
        }

        $courses = $query->get();

        // Calculate attendance statistics for each course
        $courseAttendance = $courses->map(function ($course) {
            $studentIds = $course->studentCourses()->where('status', 'active')->pluck('student_id');
            
            $totalRecords = TimetableAttendance::whereHas('timetableLesson', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->whereIn('student_id', $studentIds)->count();
            
            $presentRecords = TimetableAttendance::whereHas('timetableLesson', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->whereIn('student_id', $studentIds)->where('status', 'present')->count();
            
            $absentRecords = TimetableAttendance::whereHas('timetableLesson', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->whereIn('student_id', $studentIds)->where('status', 'absent')->count();

            return [
                'course' => $course,
                'total_records' => $totalRecords,
                'present' => $presentRecords,
                'absent' => $absentRecords,
                'attendance_percentage' => $totalRecords > 0 ? round(($presentRecords / $totalRecords) * 100, 2) : 0,
            ];
        });

        // Get low attendance students for teacher's courses
        $lowAttendanceStudents = collect();
        foreach ($courses as $course) {
            $studentIds = $course->studentCourses()->where('status', 'active')->pluck('student_id');
            
            foreach ($studentIds as $studentId) {
                $student = Student::with('user')->find($studentId);
                if ($student) {
                    $totalLessons = TimetableAttendance::whereHas('timetableLesson', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })->where('student_id', $studentId)->count();
                    
                    $presentLessons = TimetableAttendance::whereHas('timetableLesson', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })->where('student_id', $studentId)->where('status', 'present')->count();
                    
                    $attendancePercentage = $totalLessons > 0 ? round(($presentLessons / $totalLessons) * 100, 2) : 0;
                    
                    if ($attendancePercentage < 75 && $totalLessons > 0) {
                        $lowAttendanceStudents->push([
                            'student' => $student,
                            'course' => $course,
                            'total_lessons' => $totalLessons,
                            'present_lessons' => $presentLessons,
                            'attendance_percentage' => $attendancePercentage,
                        ]);
                    }
                }
            }
        }

        return view('teacher.reports.attendance', compact('courseAttendance', 'lowAttendanceStudents', 'courses'));
    }

    /**
     * Display grade reports
     */
    public function grades(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $query = $teacher->courses()->with(['assignments.submissions', 'exams.submissions']);
        
        if ($request->filled('course_id')) {
            $query->where('id', $request->course_id);
        }

        $courses = $query->get();

        // Calculate grade statistics for each course
        $courseGrades = $courses->map(function ($course) {
            $totalAssignments = $course->assignments()->count();
            $totalExams = $course->exams()->count();
            
            $assignmentSubmissions = Submission::whereHas('assignment', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->count();
            
            $gradedAssignments = Submission::whereHas('assignment', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->whereNotNull('grade')->count();
            
            $avgAssignmentGrade = Submission::whereHas('assignment', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->whereNotNull('grade')->avg('grade');
            
            $examSubmissions = ExamSubmission::whereHas('exam', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->count();
            
            $gradedExams = ExamSubmission::whereHas('exam', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->where('status', 'graded')->count();
            
            $avgExamGrade = ExamSubmission::whereHas('exam', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            })->where('status', 'graded')->avg('grade');

            return [
                'course' => $course,
                'total_assignments' => $totalAssignments,
                'total_exams' => $totalExams,
                'assignment_submissions' => $assignmentSubmissions,
                'graded_assignments' => $gradedAssignments,
                'exam_submissions' => $examSubmissions,
                'graded_exams' => $gradedExams,
                'avg_assignment_grade' => $avgAssignmentGrade ? round($avgAssignmentGrade, 2) : null,
                'avg_exam_grade' => $avgExamGrade ? round($avgExamGrade, 2) : null,
            ];
        });

        return view('teacher.reports.grades', compact('courseGrades', 'courses'));
    }

    /**
     * Display course performance report
     */
    public function coursePerformance(Request $request, Course $course)
    {
        // Verify teacher owns this course
        if ($course->teacher_id !== Auth::user()->teacher->id) {
            abort(403, 'Unauthorized access to this course');
        }

        // Get all students enrolled in this course
        $students = $course->studentCourses()->where('status', 'active')
            ->with('student.user')
            ->get()
            ->map(function ($studentCourse) use ($course) {
                $student = $studentCourse->student;
                
                // Get assignment performance
                $assignmentSubmissions = Submission::where('student_id', $student->id)
                    ->whereHas('assignment', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })->count();
                
                $gradedAssignments = Submission::where('student_id', $student->id)
                    ->whereHas('assignment', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })->whereNotNull('grade')->count();
                
                $avgAssignmentGrade = Submission::where('student_id', $student->id)
                    ->whereHas('assignment', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })->whereNotNull('grade')->avg('grade');
                
                // Get attendance
                $totalLessons = TimetableAttendance::where('student_id', $student->id)
                    ->whereHas('timetableLesson', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })->count();
                
                $presentLessons = TimetableAttendance::where('student_id', $student->id)
                    ->whereHas('timetableLesson', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })->where('status', 'present')->count();
                
                $attendancePercentage = $totalLessons > 0 ? round(($presentLessons / $totalLessons) * 100, 2) : 0;

                return [
                    'student' => $student,
                    'assignment_submissions' => $assignmentSubmissions,
                    'graded_assignments' => $gradedAssignments,
                    'avg_assignment_grade' => $avgAssignmentGrade ? round($avgAssignmentGrade, 2) : null,
                    'total_lessons' => $totalLessons,
                    'present_lessons' => $presentLessons,
                    'attendance_percentage' => $attendancePercentage,
                ];
            });

        return view('teacher.reports.course-performance', compact('course', 'students'));
    }

    /**
     * Display assignment statistics
     */
    public function assignments(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $query = $teacher->assignments()->with(['course', 'submissions']);
        
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $assignments = $query->get()->map(function ($assignment) {
            $totalSubmissions = $assignment->submissions()->count();
            $gradedSubmissions = $assignment->submissions()->whereNotNull('grade')->count();
            $pendingSubmissions = $totalSubmissions - $gradedSubmissions;
            $avgGrade = $assignment->submissions()->whereNotNull('grade')->avg('grade');
            
            $expectedSubmissions = $assignment->course->studentCourses()->where('status', 'active')->count();
            $submissionRate = $expectedSubmissions > 0 ? round(($totalSubmissions / $expectedSubmissions) * 100, 2) : 0;

            return [
                'assignment' => $assignment,
                'total_submissions' => $totalSubmissions,
                'graded_submissions' => $gradedSubmissions,
                'pending_submissions' => $pendingSubmissions,
                'expected_submissions' => $expectedSubmissions,
                'submission_rate' => $submissionRate,
                'avg_grade' => $avgGrade ? round($avgGrade, 2) : null,
            ];
        });

        $courses = $teacher->courses;

        return view('teacher.reports.assignments', compact('assignments', 'courses'));
    }

    /**
     * Display exam statistics
     */
    public function exams(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $query = $teacher->exams()->with(['course', 'submissions']);
        
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $exams = $query->get()->map(function ($exam) {
            $totalSubmissions = $exam->submissions()->count();
            $gradedSubmissions = $exam->submissions()->where('status', 'graded')->count();
            $pendingSubmissions = $exam->submissions()->where('status', 'pending')->count();
            $absentCount = $exam->submissions()->where('status', 'absent')->count();
            $avgGrade = $exam->submissions()->where('status', 'graded')->avg('grade');
            
            $expectedSubmissions = $exam->course->studentCourses()->where('status', 'active')->count();
            $submissionRate = $expectedSubmissions > 0 ? round(($totalSubmissions / $expectedSubmissions) * 100, 2) : 0;

            return [
                'exam' => $exam,
                'total_submissions' => $totalSubmissions,
                'graded_submissions' => $gradedSubmissions,
                'pending_submissions' => $pendingSubmissions,
                'absent_count' => $absentCount,
                'expected_submissions' => $expectedSubmissions,
                'submission_rate' => $submissionRate,
                'avg_grade' => $avgGrade ? round($avgGrade, 2) : null,
            ];
        });

        $courses = $teacher->courses;

        return view('teacher.reports.exams', compact('exams', 'courses'));
    }
}

