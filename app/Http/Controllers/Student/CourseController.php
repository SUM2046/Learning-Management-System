<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentCourse;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\ExamSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display student's enrolled courses
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $courses = $student->activeCourses()
            ->with(['course.teacher', 'course.assignments', 'course.exams'])
            ->get();

        // Add additional course data
        $courses = $courses->map(function($studentCourse) use ($student) {
            $course = $studentCourse->course;
            
            // Get assignment submissions for this course
            $assignmentSubmissions = Submission::where('student_id', $student->id)
                ->whereHas('assignment', function($query) use ($course) {
                    $query->where('course_id', $course->id);
                })
                ->get();

            // Get exam submissions for this course
            $examSubmissions = ExamSubmission::where('student_id', $student->id)
                ->whereHas('exam', function($query) use ($course) {
                    $query->where('course_id', $course->id);
                })
                ->get();

            // Calculate course progress
            $totalAssignments = $course->assignments()->where('status', 'published')->count();
            $submittedAssignments = $assignmentSubmissions->count();
            $gradedAssignments = $assignmentSubmissions->whereNotNull('final_grade')->count();
            
            $totalExams = $course->exams()->where('status', 'published')->count();
            $submittedExams = $examSubmissions->count();
            $gradedExams = $examSubmissions->whereNotNull('final_grade')->count();

            // Calculate overall course grade
            $courseGrade = $this->calculateCourseGrade($student, $course);

            return [
                'student_course' => $studentCourse,
                'course' => $course,
                'assignment_submissions' => $assignmentSubmissions,
                'exam_submissions' => $examSubmissions,
                'total_assignments' => $totalAssignments,
                'submitted_assignments' => $submittedAssignments,
                'graded_assignments' => $gradedAssignments,
                'total_exams' => $totalExams,
                'submitted_exams' => $submittedExams,
                'graded_exams' => $gradedExams,
                'course_grade' => $courseGrade,
                'progress_percentage' => $this->calculateProgressPercentage($totalAssignments, $totalExams, $submittedAssignments, $submittedExams)
            ];
        });

        return view('student.courses.index', compact('courses'));
    }

    /**
     * Show all lessons from all enrolled courses
     */
    public function lessons()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Get all lessons from courses the student is enrolled in
        $studentCourseIds = $student->activeCourses()->pluck('course_id');
        
        $lessons = \App\Models\Lesson::whereHas('module', function($query) use ($studentCourseIds) {
                $query->whereIn('course_id', $studentCourseIds);
            })
            ->with(['module.course', 'module'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Get courses with lessons for filter dropdown
        $courses = \App\Models\Course::whereIn('id', $studentCourseIds)
            ->whereHas('lessons')
            ->with('teacher')
            ->get();

        return view('student.courses.lessons', compact('lessons', 'courses'));
    }

    /**
     * Show course details
     */
    public function show(Course $course)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this course
        $studentCourse = $student->activeCourses()->where('course_id', $course->id)->first();
        
        if (!$studentCourse) {
            abort(403, 'You are not enrolled in this course.');
        }

        // Get course assignments
        $assignments = $course->assignments()
            ->where('status', 'published')
            ->orderBy('due_date')
            ->get();

        // Get course exams
        $exams = $course->exams()
            ->where('status', 'published')
            ->orderBy('start_time')
            ->get();

        // Get student's submissions for this course
        $assignmentSubmissions = Submission::where('student_id', $student->id)
            ->whereHas('assignment', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->get()
            ->keyBy('assignment_id');

        $examSubmissions = ExamSubmission::where('student_id', $student->id)
            ->whereHas('exam', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->get()
            ->keyBy('exam_id');

        // Calculate course grade
        $courseGrade = $this->calculateCourseGrade($student, $course);

        return view('student.courses.show', compact(
            'course',
            'studentCourse',
            'assignments',
            'exams',
            'assignmentSubmissions',
            'examSubmissions',
            'courseGrade'
        ));
    }

    /**
     * Calculate course grade for student
     */
    private function calculateCourseGrade($student, $course)
    {
        $assignments = $course->assignments()
            ->where('status', 'published')
            ->get();

        $exams = $course->exams()
            ->where('status', 'published')
            ->get();

        $assignmentPoints = 0;
        $assignmentEarned = 0;
        $examPoints = 0;
        $examEarned = 0;

        // Process assignments (40 marks total)
        foreach ($assignments as $assignment) {
            $submission = $assignment->submissions()
                ->where('student_id', $student->id)
                ->first();
            
            if ($submission && $submission->isGraded()) {
                $assignmentPoints += $assignment->max_points;
                $assignmentEarned += $submission->final_grade;
            } else {
                $assignmentPoints += $assignment->max_points;
            }
        }

        // Process exams (60 marks total)
        foreach ($exams as $exam) {
            $submission = $exam->submissions()
                ->where('student_id', $student->id)
                ->first();
            
            if ($submission && $submission->isGraded()) {
                $examPoints += $exam->max_points;
                $examEarned += $submission->final_grade;
            } else {
                $examPoints += $exam->max_points;
            }
        }

        // Calculate weighted course grade (60 from exams + 40 from assignments = 100)
        $assignmentMarks = $assignmentPoints > 0 ? ($assignmentEarned / $assignmentPoints) * 40 : 0;
        $examMarks = $examPoints > 0 ? ($examEarned / $examPoints) * 60 : 0;
        $overallPercentage = $assignmentMarks + $examMarks;
        $overallGPA = $this->calculateGPAFromPercentage($overallPercentage);
        
        return [
            'assignment_marks' => $assignmentMarks,
            'exam_marks' => $examMarks,
            'total_marks' => $overallPercentage,
            'overall_percentage' => $overallPercentage,
            'overall_gpa' => $overallGPA,
            'overall_letter' => $this->getLetterFromPercentage($overallPercentage),
            'passed' => $overallPercentage >= 25,
        ];
    }

    /**
     * Calculate progress percentage
     */
    private function calculateProgressPercentage($totalAssignments, $totalExams, $submittedAssignments, $submittedExams)
    {
        $totalItems = $totalAssignments + $totalExams;
        $submittedItems = $submittedAssignments + $submittedExams;
        
        return $totalItems > 0 ? round(($submittedItems / $totalItems) * 100, 2) : 0;
    }

    /**
     * Calculate GPA from percentage using the specified scale
     */
    private function calculateGPAFromPercentage($percentage)
    {
        if ($percentage >= 85) return 4.00;  // A+
        if ($percentage >= 70) return 4.00;  // A
        if ($percentage >= 65) return 3.70;  // A-
        if ($percentage >= 60) return 3.30;  // B+
        if ($percentage >= 55) return 3.00;  // B
        if ($percentage >= 50) return 2.70;  // B-
        if ($percentage >= 45) return 2.30;  // C+
        if ($percentage >= 40) return 2.00;  // C
        if ($percentage >= 35) return 1.70;  // C-
        if ($percentage >= 30) return 1.30;  // D+
        if ($percentage >= 25) return 1.00;  // D
        
        return 0.00;  // E
    }

    /**
     * Get letter grade from percentage using the specified scale
     */
    private function getLetterFromPercentage($percentage)
    {
        if ($percentage >= 85) return 'A+';
        if ($percentage >= 70) return 'A';
        if ($percentage >= 65) return 'A-';
        if ($percentage >= 60) return 'B+';
        if ($percentage >= 55) return 'B';
        if ($percentage >= 50) return 'B-';
        if ($percentage >= 45) return 'C+';
        if ($percentage >= 40) return 'C';
        if ($percentage >= 35) return 'C-';
        if ($percentage >= 30) return 'D+';
        if ($percentage >= 25) return 'D';
        
        return 'E';
    }
}

