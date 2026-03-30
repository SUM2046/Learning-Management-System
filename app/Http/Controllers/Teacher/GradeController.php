<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\ExamSubmission;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\CourseDegreeSemester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    /**
     * Display grades overview
     */
    public function index()
    {
        $teacher = Auth::user()->teacher;
        
        // Get courses assigned to teacher through batches
        $courses = $this->getTeacherCourses($teacher);
        
        $gradeStats = collect();
        foreach ($courses as $course) {
            $assignments = $course->assignments()->where('teacher_id', $teacher->id)->get();
            $exams = $course->exams()->where('teacher_id', $teacher->id)->get();
            
            $totalAssignments = $assignments->count();
            $gradedAssignments = $assignments->where('status', 'published')->count();
            $totalExams = $exams->count();
            
            // Get students enrolled in batches that have this course
            $enrolledStudents = $this->getEnrolledStudentsForCourse($course);
            
            $gradeStats->push([
                'course_id' => $course->id,
                'course_name' => $course->title,
                'course_code' => $course->code ?? 'N/A',
                'credits' => $course->credits ?? 0,
                'total_assignments' => $totalAssignments,
                'graded_assignments' => $gradedAssignments,
                'total_exams' => $totalExams,
                'total_students' => $enrolledStudents->count(),
                'average_grade' => $this->calculateCourseAverageGrade($course),
                'gpa' => $this->calculateCourseGPA($course),
            ]);
        }
        
        return view('teacher.grades.index', compact('gradeStats'));
    }

    /**
     * Display grades for a specific course
     */
    public function courseGrades(Course $course, Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this course
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view grades for this course.');
        }

        $assignments = $course->assignments()
            ->where('teacher_id', $teacher->id)
            ->where('status', 'published')
            ->orderBy('due_date')
            ->get();

        $exams = $course->exams()
            ->where('teacher_id', $teacher->id)
            ->where('status', 'published')
            ->orderBy('start_time')
            ->get();

        // Get students enrolled in batches that have this course
        $enrolledStudents = $this->getEnrolledStudentsForCourse($course);
        
        // Also get students who have submissions for this course (fallback)
        $studentsWithSubmissions = collect();
        $assignmentSubmissions = Submission::whereHas('assignment', function($query) use ($course) {
            $query->where('course_id', $course->id);
        })->with('student.user')->get();
        
        $examSubmissions = ExamSubmission::whereHas('exam', function($query) use ($course) {
            $query->where('course_id', $course->id);
        })->with('student.user')->get();
        
        foreach ($assignmentSubmissions as $submission) {
            $studentsWithSubmissions->push($submission->student);
        }
        
        foreach ($examSubmissions as $submission) {
            $studentsWithSubmissions->push($submission->student);
        }
        
        // Combine both lists and remove duplicates by student ID
        $allStudents = $enrolledStudents->merge($studentsWithSubmissions)->unique('id');
        
        // Additional deduplication by user email to catch same person with different student records
        $uniqueStudents = collect();
        $seenEmails = [];
        
        foreach ($allStudents as $student) {
            $email = $student->user->email ?? '';
            if (!in_array($email, $seenEmails) && !empty($email)) {
                $seenEmails[] = $email;
                $uniqueStudents->push($student);
            } elseif (empty($email)) {
                // If no email, keep by student ID only
                if (!$uniqueStudents->contains('id', $student->id)) {
                    $uniqueStudents->push($student);
                }
            }
        }
        
        $allStudents = $uniqueStudents;

        $gradeData = [];
        foreach ($allStudents as $student) {
            $studentGrades = [];
            
            // Process assignments (40 marks total)
            $assignmentPoints = 0;
            $assignmentEarned = 0;
            foreach ($assignments as $assignment) {
                $submission = $assignment->submissions()
                    ->where('student_id', $student->id)
                    ->first();
                
                if ($submission && $submission->isGraded()) {
                    $studentGrades[$assignment->id] = [
                        'type' => 'assignment',
                        'item' => $assignment,
                        'submission' => $submission,
                        'grade' => $submission->final_grade,
                        'percentage' => $submission->getGradePercentage(),
                        'letter' => $submission->getGradeLetter(),
                        'gpa' => $submission->getGradePointValue(),
                    ];
                    $assignmentPoints += $assignment->max_points;
                    $assignmentEarned += $submission->final_grade;
                } else {
                    $studentGrades[$assignment->id] = [
                        'type' => 'assignment',
                        'item' => $assignment,
                        'submission' => $submission,
                        'grade' => null,
                        'percentage' => null,
                        'letter' => 'N/A',
                        'gpa' => 0,
                    ];
                    $assignmentPoints += $assignment->max_points;
                }
            }

            // Process exams (60 marks total)
            $examPoints = 0;
            $examEarned = 0;
            foreach ($exams as $exam) {
                $submission = $exam->submissions()
                    ->where('student_id', $student->id)
                    ->first();
                
                if ($submission && $submission->isGraded()) {
                    $studentGrades[$exam->id] = [
                        'type' => 'exam',
                        'item' => $exam,
                        'submission' => $submission,
                        'grade' => $submission->final_grade,
                        'percentage' => $submission->getGradePercentage(),
                        'letter' => $submission->getGradeLetter(),
                        'gpa' => $submission->getGradePointValue(),
                    ];
                    $examPoints += $exam->max_points;
                    $examEarned += $submission->final_grade;
                } else {
                    $studentGrades[$exam->id] = [
                        'type' => 'exam',
                        'item' => $exam,
                        'submission' => $submission,
                        'grade' => null,
                        'percentage' => null,
                        'letter' => 'N/A',
                        'gpa' => 0,
                    ];
                    $examPoints += $exam->max_points;
                }
            }
            
            // Calculate weighted course grade (60 from exams + 40 from assignments = 100)
            $assignmentMarks = $assignmentPoints > 0 ? ($assignmentEarned / $assignmentPoints) * 40 : 0;
            $examMarks = $examPoints > 0 ? ($examEarned / $examPoints) * 60 : 0;
            $overallPercentage = $assignmentMarks + $examMarks;
            $overallGPA = $this->calculateGPAFromPercentage($overallPercentage);
            
            $gradeData[$student->id] = [
                'student' => $student,
                'grades' => $studentGrades,
                'assignment_marks' => $assignmentMarks,
                'exam_marks' => $examMarks,
                'total_marks' => $overallPercentage,
                'overall_percentage' => $overallPercentage,
                'overall_gpa' => $overallGPA,
                'overall_letter' => $this->getLetterFromPercentage($overallPercentage),
                'course_credits' => $course->credits ?? 0,
                'gpa_credits' => min($course->credits ?? 0, 4), // Max 4 credits for GPA
                'passed' => $overallPercentage >= 25,
            ];
        }

        // Apply search filter if provided
        $search = $request->get('search');
        if ($search) {
            $gradeData = collect($gradeData)->filter(function ($data) use ($search) {
                $studentName = strtolower($data['student']->user->name ?? '');
                $studentId = strtolower($data['student']->student_id ?? '');
                $searchTerm = strtolower($search);
                
                return strpos($studentName, $searchTerm) !== false || 
                       strpos($studentId, $searchTerm) !== false;
            })->toArray();
        }

        // Convert to collection for pagination
        $gradeDataCollection = collect($gradeData);
        
        // Get pagination parameters
        $perPage = $request->get('per_page', 10);
        $currentPage = $request->get('page', 1);
        
        // Manual pagination
        $total = $gradeDataCollection->count();
        $offset = ($currentPage - 1) * $perPage;
        $paginatedData = $gradeDataCollection->slice($offset, $perPage)->toArray();
        
        // Create paginator instance
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedData,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => 'page',
            ]
        );
        
        // Add query parameters to pagination links
        $paginator->appends($request->query());

        return view('teacher.grades.course', compact('course', 'assignments', 'exams', 'gradeData', 'paginator', 'search'));
    }

    /**
     * Get detailed grade breakdown for a student
     */
    public function studentDetails(Course $course, Student $student)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this course
        if ($course->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view grades for this course.');
        }

        // Load the user relationship to avoid undefined errors
        $student->load('user');

        $assignments = $course->assignments()
            ->where('teacher_id', $teacher->id)
            ->where('status', 'published')
            ->orderBy('due_date')
            ->get();

        $exams = $course->exams()
            ->where('teacher_id', $teacher->id)
            ->where('status', 'published')
            ->orderBy('start_time')
            ->get();

        $assignmentGrades = [];
        $examGrades = [];
        
        $assignmentPoints = 0;
        $assignmentEarned = 0;
        $examPoints = 0;
        $examEarned = 0;

        // Process assignments
        foreach ($assignments as $assignment) {
            $submission = $assignment->submissions()
                ->where('student_id', $student->id)
                ->first();
            
            $grade = null;
            $percentage = null;
            $letter = 'N/A';
            $gpa = 0;
            
            if ($submission && $submission->isGraded()) {
                $grade = $submission->final_grade;
                $percentage = $submission->getGradePercentage();
                $letter = $submission->getGradeLetter();
                $gpa = $submission->getGradePointValue();
                $assignmentPoints += $assignment->max_points;
                $assignmentEarned += $submission->final_grade;
            } else {
                $assignmentPoints += $assignment->max_points;
            }
            
            $assignmentGrades[] = [
                'assignment' => $assignment,
                'submission' => $submission,
                'grade' => $grade,
                'percentage' => $percentage,
                'letter' => $letter,
                'gpa' => $gpa,
                'max_points' => $assignment->max_points,
            ];
        }

        // Process exams
        foreach ($exams as $exam) {
            $submission = $exam->submissions()
                ->where('student_id', $student->id)
                ->first();
            
            $grade = null;
            $percentage = null;
            $letter = 'N/A';
            $gpa = 0;
            
            if ($submission && $submission->isGraded()) {
                $grade = $submission->final_grade;
                $percentage = $submission->getGradePercentage();
                $letter = $submission->getGradeLetter();
                $gpa = $submission->getGradePointValue();
                $examPoints += $exam->max_points;
                $examEarned += $submission->final_grade;
            } else {
                $examPoints += $exam->max_points;
            }
            
            $examGrades[] = [
                'exam' => $exam,
                'submission' => $submission,
                'grade' => $grade,
                'percentage' => $percentage,
                'letter' => $letter,
                'gpa' => $gpa,
                'max_points' => $exam->max_points,
            ];
        }
        
        // Calculate weighted totals
        $assignmentMarks = $assignmentPoints > 0 ? ($assignmentEarned / $assignmentPoints) * 40 : 0;
        $examMarks = $examPoints > 0 ? ($examEarned / $examPoints) * 60 : 0;
        $overallPercentage = $assignmentMarks + $examMarks;
        $overallGPA = $this->calculateGPAFromPercentage($overallPercentage);
        $overallLetter = $this->getLetterFromPercentage($overallPercentage);

        return response()->json([
            'student' => $student,
            'course' => $course,
            'assignmentGrades' => $assignmentGrades,
            'examGrades' => $examGrades,
            'assignmentMarks' => $assignmentMarks,
            'examMarks' => $examMarks,
            'overallPercentage' => $overallPercentage,
            'overallGPA' => $overallGPA,
            'overallLetter' => $overallLetter,
            'passed' => $overallPercentage >= 25,
        ]);
    }

    /**
     * Calculate semester GPA for a student
     */
    public function calculateSemesterGPA(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'semester_id' => 'required|exists:semesters,id',
            'degree_id' => 'required|exists:degrees,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        
        // Get student enrollment
        $enrollment = StudentEnrollment::where('student_id', $student->id)
            ->where('degree_id', $request->degree_id)
            ->first();

        if (!$enrollment) {
            return response()->json(['error' => 'Student not enrolled in this degree'], 400);
        }

        // Get courses for this semester and degree
        $courses = CourseDegreeSemester::where('degree_id', $request->degree_id)
            ->where('semester_id', $request->semester_id)
            ->with('course')
            ->get()
            ->pluck('course');

        $totalCredits = 0;
        $totalGradePoints = 0;
        $courseResults = [];
        $repeatCourses = [];
        
        foreach ($courses as $course) {
            // Check if teacher teaches this course
            if ($course->teacher_id !== $teacher->id) {
                continue;
            }

            $courseGrade = $this->calculateCourseGradeForStudent($student, $course);
            
            if ($courseGrade['percentage'] >= 25) {
                // Student passed
                $courseCredits = $course->credits ?? 0;
                $gpaCredits = min($courseCredits, 4); // Max 4 credits for GPA
                $gpaPoints = $courseGrade['gpa'] * $gpaCredits;
                
                $totalCredits += $courseCredits;
                $totalGradePoints += $gpaPoints;
                
                $courseResults[] = [
                    'course' => $course,
                    'percentage' => $courseGrade['percentage'],
                    'letter' => $courseGrade['letter'],
                    'gpa' => $courseGrade['gpa'],
                    'credits' => $courseCredits,
                    'gpa_credits' => $gpaCredits,
                    'status' => 'Pass',
                ];
            } else {
                // Student failed - needs to repeat
                $repeatCourses[] = [
                    'course' => $course,
                    'percentage' => $courseGrade['percentage'],
                    'letter' => $courseGrade['letter'],
                    'gpa' => $courseGrade['gpa'],
                    'status' => 'Fail - Repeat Required',
                ];
            }
        }
        
        $semesterGPA = $totalCredits > 0 ? $totalGradePoints / $totalCredits : 0;
        
        // Determine semester progression
        $canProceed = $semesterGPA >= 2.0 && empty($repeatCourses);
        $semesterStatus = $canProceed ? 'Can Proceed to Next Semester' : 'Must Repeat Semester';
        
        return response()->json([
            'student' => $student,
            'semester_gpa' => round($semesterGPA, 2),
            'total_credits' => $totalCredits,
            'total_grade_points' => round($totalGradePoints, 2),
            'course_results' => $courseResults,
            'repeat_courses' => $repeatCourses,
            'semester_status' => $semesterStatus,
            'can_proceed' => $canProceed,
        ]);
    }

    /**
     * Save semester results to database
     */
    public function saveSemesterResults(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'semester_id' => 'required|exists:semesters,id',
            'degree_id' => 'required|exists:degrees,id',
            'results' => 'required|array',
        ]);

        $student = Student::findOrFail($request->student_id);
        
        // Save each course result
        foreach ($request->results as $result) {
            DB::table('student_semester_results')->updateOrInsert([
                'student_id' => $student->id,
                'course_id' => $result['course_id'],
                'semester_id' => $request->semester_id,
                'degree_id' => $request->degree_id,
            ], [
                'percentage' => $result['percentage'],
                'letter_grade' => $result['letter'],
                'gpa_points' => $result['gpa'],
                'credits_earned' => $result['credits'],
                'status' => $result['status'], // Pass/Fail
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json(['message' => 'Semester results saved successfully']);
    }

    /**
     * Get courses assigned to teacher through batches
     */
    private function getTeacherCourses($teacher)
    {
        // Find all batches that have courses assigned to this teacher
        $batchesWithCourses = DB::table('batch_courses')
            ->join('courses', 'batch_courses.course_id', '=', 'courses.id')
            ->where('courses.teacher_id', $teacher->id)
            ->where('batch_courses.is_active', true)
            ->distinct()
            ->pluck('courses.id');

        // Also get courses that have assignments or exams created by this teacher
        $coursesWithContent = Course::where('teacher_id', $teacher->id)
            ->where(function($query) {
                $query->whereHas('assignments')
                      ->orWhereHas('exams');
            })
            ->pluck('id');

        // Combine both lists and remove duplicates
        $allCourseIds = $batchesWithCourses->merge($coursesWithContent)->unique();

        return Course::whereIn('id', $allCourseIds)->get();
    }

    /**
     * Get students enrolled in batches that have this course
     */
    private function getEnrolledStudentsForCourse(Course $course)
    {
        // Find all batches that have this course
        $batchesWithCourse = DB::table('batch_courses')
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->pluck('batch_id');

        if ($batchesWithCourse->isEmpty()) {
            return collect();
        }

        // Get all students enrolled in these batches
        $studentEnrollments = StudentEnrollment::whereIn('batch_id', $batchesWithCourse)
            ->whereIn('status', ['active', 'enrolled', 'in_progress', 'completed'])
            ->with(['student.user'])
            ->get();

        $students = $studentEnrollments->pluck('student');

        return $students;
    }

    /**
     * Calculate course grade for a specific student
     * Course total: 60 marks from exams + 40 marks from assignments = 100 marks
     */
    private function calculateCourseGradeForStudent(Student $student, Course $course)
    {
        $assignments = $course->assignments()
            ->where('teacher_id', $course->teacher_id)
            ->where('status', 'published')
            ->get();

        $exams = $course->exams()
            ->where('teacher_id', $course->teacher_id)
            ->where('status', 'published')
            ->get();

        $assignmentPoints = 0;
        $assignmentEarned = 0;
        $examPoints = 0;
        $examEarned = 0;
        
        // Process assignments (40 marks total)
        if ($assignments->count() > 0) {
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
            
            // Scale assignment marks to 40
            if ($assignmentPoints > 0) {
                $assignmentEarned = ($assignmentEarned / $assignmentPoints) * 40;
            }
        }

        // Process exams (60 marks total)
        if ($exams->count() > 0) {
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
            
            // Scale exam marks to 60
            if ($examPoints > 0) {
                $examEarned = ($examEarned / $examPoints) * 60;
            }
        }
        
        // Calculate total course grade (out of 100)
        $totalEarned = $assignmentEarned + $examEarned;
        $percentage = $totalEarned; // Already out of 100
        $gpa = $this->calculateGPAFromPercentage($percentage);
        $letter = $this->getLetterFromPercentage($percentage);
        
        return [
            'percentage' => $percentage,
            'gpa' => $gpa,
            'letter' => $letter,
            'assignment_marks' => $assignmentEarned,
            'exam_marks' => $examEarned,
            'total_marks' => $totalEarned,
        ];
    }

    /**
     * Calculate course average grade
     * Course total: 60 marks from exams + 40 marks from assignments = 100 marks
     */
    private function calculateCourseAverageGrade(Course $course)
    {
        $assignments = $course->assignments()
            ->where('status', 'published')
            ->get();
        
        $exams = $course->exams()
            ->where('status', 'published')
            ->get();
        
        $totalAssignmentPoints = 0;
        $totalAssignmentEarned = 0;
        $totalExamPoints = 0;
        $totalExamEarned = 0;
        
        // Process assignments (40 marks total)
        if ($assignments->count() > 0) {
            foreach ($assignments as $assignment) {
                $submissions = $assignment->submissions()->graded()->get();
                
                if ($submissions->count() > 0) {
                    $totalAssignmentPoints += $assignment->max_points * $submissions->count();
                    $totalAssignmentEarned += $submissions->sum('final_grade');
                }
            }
            
            // Scale assignment marks to 40
            if ($totalAssignmentPoints > 0) {
                $totalAssignmentEarned = ($totalAssignmentEarned / $totalAssignmentPoints) * 40;
            }
        }

        // Process exams (60 marks total)
        if ($exams->count() > 0) {
            foreach ($exams as $exam) {
                $submissions = $exam->submissions()->graded()->get();
                
                if ($submissions->count() > 0) {
                    $totalExamPoints += $exam->max_points * $submissions->count();
                    $totalExamEarned += $submissions->sum('final_grade');
                }
            }
            
            // Scale exam marks to 60
            if ($totalExamPoints > 0) {
                $totalExamEarned = ($totalExamEarned / $totalExamPoints) * 60;
            }
        }
        
        // Calculate total course average (out of 100)
        $totalEarned = $totalAssignmentEarned + $totalExamEarned;
        return $totalEarned; // Already out of 100
    }

    /**
     * Calculate course GPA
     */
    private function calculateCourseGPA(Course $course)
    {
        $averageGrade = $this->calculateCourseAverageGrade($course);
        return $this->calculateGPAFromPercentage($averageGrade);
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
