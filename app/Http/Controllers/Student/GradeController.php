<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Course;
use App\Models\Submission;
use App\Models\ExamSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    /**
     * Display student's grades overview
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Get student's active courses
        $activeCourses = $student->activeCourses()->with('course')->get();

        $courseGrades = collect();
        
        foreach ($activeCourses as $studentCourse) {
            $course = $studentCourse->course;
            
            // Calculate course grade
            $courseGrade = $this->calculateCourseGrade($student, $course);
            
            // Get recent submissions
            $recentSubmissions = $this->getRecentSubmissions($student, $course);
            
            $courseGrades->push([
                'course' => $course,
                'student_course' => $studentCourse,
                'course_grade' => $courseGrade,
                'recent_submissions' => $recentSubmissions,
            ]);
        }

        // Calculate overall GPA
        $overallGPA = $this->calculateOverallGPA($student);

        return view('student.grades.index', compact('courseGrades', 'overallGPA'));
    }

    /**
     * Show grades for a specific course
     */
    public function courseGrades(Course $course)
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

        // Get student's submissions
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

        return view('student.grades.course', compact(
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
     * Get academic transcript
     */
    public function transcript()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Get all completed courses
        $completedCourses = $student->studentCourses()
            ->where('status', 'completed')
            ->with('course')
            ->get();

        // Get all courses with grades
        $allCourses = $student->studentCourses()->with('course')->get();
        
        $transcriptData = collect();
        
        foreach ($allCourses as $studentCourse) {
            $course = $studentCourse->course;
            $courseGrade = $this->calculateCourseGrade($student, $course);
            
            $transcriptData->push([
                'course' => $course,
                'student_course' => $studentCourse,
                'grade' => $courseGrade,
                'semester' => $this->getSemesterForCourse($course),
                'credits' => $course->credits ?? 0,
            ]);
        }

        // Calculate overall statistics
        $overallStats = $this->calculateOverallStats($transcriptData);

        return view('student.grades.transcript', compact('transcriptData', 'overallStats'));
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
        $overallLetter = $this->getLetterFromPercentage($overallPercentage);
        $gradeColor = $this->getGradeColor($overallPercentage);
        
        return [
            'assignment_marks' => $assignmentMarks,
            'exam_marks' => $examMarks,
            'total_marks' => $overallPercentage,
            'overall_percentage' => $overallPercentage,
            'overall_gpa' => $overallGPA,
            'overall_letter' => $overallLetter,
            'grade_color' => $gradeColor,
            'passed' => $overallPercentage >= 25,
        ];
    }

    /**
     * Get recent submissions for a course
     */
    private function getRecentSubmissions($student, $course)
    {
        $assignmentSubmissions = Submission::where('student_id', $student->id)
            ->whereHas('assignment', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->whereNotNull('final_grade')
            ->with('assignment')
            ->orderBy('graded_at', 'desc')
            ->limit(3)
            ->get();

        $examSubmissions = ExamSubmission::where('student_id', $student->id)
            ->whereHas('exam', function($query) use ($course) {
                $query->where('course_id', $course->id);
            })
            ->whereNotNull('final_grade')
            ->with('exam')
            ->orderBy('graded_at', 'desc')
            ->limit(3)
            ->get();

        $recentSubmissions = collect();
        
        foreach ($assignmentSubmissions as $submission) {
            $recentSubmissions->push([
                'type' => 'assignment',
                'item' => $submission->assignment,
                'submission' => $submission,
                'grade' => $submission->final_grade,
                'max_points' => $submission->max_points,
                'percentage' => $submission->getGradePercentage(),
                'letter' => $submission->getGradeLetter(),
                'graded_at' => $submission->graded_at,
            ]);
        }

        foreach ($examSubmissions as $submission) {
            $recentSubmissions->push([
                'type' => 'exam',
                'item' => $submission->exam,
                'submission' => $submission,
                'grade' => $submission->final_grade,
                'max_points' => $submission->max_points,
                'percentage' => $submission->getGradePercentage(),
                'letter' => $submission->getGradeLetter(),
                'graded_at' => $submission->graded_at,
            ]);
        }

        return $recentSubmissions->sortByDesc('graded_at')->take(5);
    }

    /**
     * Calculate overall GPA
     */
    private function calculateOverallGPA($student)
    {
        $activeCourses = $student->activeCourses()->with('course')->get();
        
        $totalCredits = 0;
        $totalGradePoints = 0;
        
        foreach ($activeCourses as $studentCourse) {
            $course = $studentCourse->course;
            $courseGrade = $this->calculateCourseGrade($student, $course);
            
            if ($courseGrade['passed']) {
                $credits = $course->credits ?? 0;
                $gpaCredits = min($credits, 4); // Max 4 credits for GPA
                $gpaPoints = $courseGrade['overall_gpa'] * $gpaCredits;
                
                $totalCredits += $gpaCredits;
                $totalGradePoints += $gpaPoints;
            }
        }
        
        return $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0;
    }

    /**
     * Calculate overall statistics for transcript
     */
    private function calculateOverallStats($transcriptData)
    {
        $totalCredits = 0;
        $totalGradePoints = 0;
        $passedCourses = 0;
        $failedCourses = 0;
        
        foreach ($transcriptData as $data) {
            $credits = $data['credits'];
            $gpaCredits = min($credits, 4);
            
            if ($data['grade']['passed']) {
                $totalCredits += $gpaCredits;
                $totalGradePoints += $data['grade']['overall_gpa'] * $gpaCredits;
                $passedCourses++;
            } else {
                $failedCourses++;
            }
        }
        
        $overallGPA = $totalCredits > 0 ? round($totalGradePoints / $totalCredits, 2) : 0;
        
        return [
            'total_credits' => $totalCredits,
            'total_grade_points' => round($totalGradePoints, 2),
            'overall_gpa' => $overallGPA,
            'passed_courses' => $passedCourses,
            'failed_courses' => $failedCourses,
            'total_courses' => $passedCourses + $failedCourses,
        ];
    }

    /**
     * Get semester for course (placeholder - implement based on your logic)
     */
    private function getSemesterForCourse($course)
    {
        // This is a placeholder - implement based on your semester logic
        return 'Fall 2024';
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

    /**
     * Get grade color based on percentage
     */
    private function getGradeColor($percentage)
    {
        if ($percentage >= 70) return 'success';      // A/A+ - Green
        if ($percentage >= 55) return 'info';         // B/B+ - Blue
        if ($percentage >= 40) return 'warning';      // C/C+ - Yellow
        if ($percentage >= 25) return 'danger';       // D/D+ - Red
        
        return 'secondary';  // E - Gray
    }
}

