<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Degree;
use App\Models\Semester;
use App\Models\Batch;
use App\Models\Course;
use App\Models\StudentSemesterResult;
use App\Models\CourseDegreeSemester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PassListExport;

class ResultsController extends Controller
{
    /**
     * Display results dashboard
     */
    public function index()
    {
        $degrees = Degree::with(['batches', 'semesters'])->get();
        $semesters = Semester::all();
        
        return view('admin.results.index', compact('degrees', 'semesters'));
    }

    /**
     * Generate semester results
     */
    public function generateSemesterResults(Request $request)
    {
        $request->validate([
            'degree_id' => 'required|exists:degrees,id',
            'semester_id' => 'required|exists:semesters,id',
            'batch_id' => 'nullable|exists:batches,id'
        ]);

        $degree = Degree::findOrFail($request->degree_id);
        $semester = Semester::findOrFail($request->semester_id);
        
        // Debug: Log the request data
        \Log::info('Generate Semester Results Request:', $request->all());
        
        // Get courses for this semester and degree
        $courses = CourseDegreeSemester::where('degree_id', $degree->id)
            ->where('semester_id', $semester->id)
            ->with('course')
            ->get()
            ->pluck('course');

        \Log::info('Courses found:', ['count' => $courses->count(), 'courses' => $courses->pluck('title')]);

        if ($courses->isEmpty()) {
            return redirect()->back()->with('error', 'No courses found for this semester and degree combination. Please ensure courses are assigned to this semester.');
        }

        // Get students from batches
        $query = Student::whereHas('studentEnrollments', function($q) use ($degree) {
            $q->whereHas('batch', function($batchQuery) use ($degree) {
                $batchQuery->where('degree_id', $degree->id);
            });
        });

        if ($request->batch_id) {
            $query->whereHas('studentEnrollments', function($q) use ($request) {
                $q->where('batch_id', $request->batch_id);
            });
        }

        $students = $query->with(['user', 'studentEnrollments.batch'])->get();
        
        \Log::info('Students found:', ['count' => $students->count(), 'students' => $students->pluck('student_id')]);

        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No students found for this degree. Please ensure students are enrolled in batches for this degree.');
        }

        $results = [];
        $totalCredits = 0;
        $totalGPACredits = 0;
        $totalEarnedCredits = 0;
        $totalEarnedGPACredits = 0;

        foreach ($students as $student) {
            $studentResults = [];
            $studentTotalCredits = 0;
            $studentGPACredits = 0;
            $studentEarnedCredits = 0;
            $studentEarnedGPACredits = 0;

            foreach ($courses as $course) {
                $courseResult = $this->calculateCourseResult($student, $course);
                $studentResults[] = $courseResult;
                
                $studentTotalCredits += $course->credits;
                $studentGPACredits += min($course->credits, 4); // Max 4 GPA credits per course
                
                if ($courseResult['passed']) {
                    $studentEarnedCredits += $course->credits;
                    $studentEarnedGPACredits += min($course->credits, 4);
                }
            }

            // Calculate GPA using the correct formula: GPA = Σ(GPV × Credits) / Total Credits
            $totalGPAWeighted = 0;
            $totalCreditsForGPA = 0;
            
            foreach ($studentResults as $courseResult) {
                $courseCredits = $courseResult['course']->credits;
                $totalGPAWeighted += $courseResult['gpa'] * $courseCredits;
                $totalCreditsForGPA += $courseCredits;
            }
            
            $semesterGPA = $totalCreditsForGPA > 0 ? ($totalGPAWeighted / $totalCreditsForGPA) : 0;
            $semesterGPA = round($semesterGPA, 2); // Round to second decimal place

            $results[$student->id] = [
                'student' => $student,
                'courses' => $studentResults,
                'total_credits' => $studentTotalCredits,
                'earned_credits' => $studentEarnedCredits,
                'gpa_credits' => $studentGPACredits,
                'earned_gpa_credits' => $studentEarnedGPACredits,
                'semester_gpa' => $semesterGPA,
                'passed' => $semesterGPA >= 2.0
            ];

            $totalCredits += $studentTotalCredits;
            $totalGPACredits += $studentGPACredits;
            $totalEarnedCredits += $studentEarnedCredits;
            $totalEarnedGPACredits += $studentEarnedGPACredits;
        }

        // Calculate overall GPA using the correct formula
        $overallGPA = 0;
        if ($totalGPACredits > 0) {
            $overallGPAWeighted = 0;
            $overallTotalCreditsForGPA = 0;
            foreach ($results as $studentResult) {
                foreach ($studentResult['courses'] as $courseResult) {
                    $overallGPAWeighted += $courseResult['gpa'] * $courseResult['course']->credits;
                    $overallTotalCreditsForGPA += $courseResult['course']->credits;
                }
            }
            if ($overallTotalCreditsForGPA > 0) {
                $overallGPA = $overallGPAWeighted / $overallTotalCreditsForGPA;
            }
        }
        $overallGPA = round($overallGPA, 2);

        $batch = $request->batch_id ? Batch::find($request->batch_id) : null;
        
        return view('admin.results.semester', compact(
            'degree', 'semester', 'batch', 'courses', 'students', 'results', 
            'totalCredits', 'totalEarnedCredits', 'overallGPA'
        ));
    }

    /**
     * Generate year results
     */
    public function generateYearResults(Request $request)
    {
        $request->validate([
            'degree_id' => 'required|exists:degrees,id',
            'year' => 'required|integer|min:1|max:4',
            'batch_id' => 'nullable|exists:batches,id'
        ]);

        $degree = Degree::findOrFail($request->degree_id);
        $year = $request->year;

        // Get all semesters for this degree (assuming year is based on semester_number)
        $semesters = Semester::where('degree_id', $degree->id)
            ->where(function($query) use ($year) {
                // Assuming year 1 = semesters 1,2; year 2 = semesters 3,4; etc.
                $startSemester = ($year - 1) * 2 + 1;
                $endSemester = $year * 2;
                $query->whereBetween('semester_number', [$startSemester, $endSemester]);
            })
            ->get();
        
        if ($semesters->isEmpty()) {
            return redirect()->back()->with('error', 'No semesters found for year ' . $year . ' in degree ' . $degree->name . '. Please ensure semesters are properly configured.');
        }

        // Get courses for all semesters in this year
        $courses = CourseDegreeSemester::where('degree_id', $degree->id)
            ->whereIn('semester_id', $semesters->pluck('id'))
            ->with(['course', 'semester'])
            ->get()
            ->groupBy('semester_id');

        if ($courses->isEmpty()) {
            return redirect()->back()->with('error', 'No courses found for year ' . $year . ' in degree ' . $degree->name . '. Please ensure courses are assigned to semesters.');
        }

        // Get students
        $query = Student::whereHas('studentEnrollments', function($q) use ($degree) {
            $q->whereHas('batch', function($batchQuery) use ($degree) {
                $batchQuery->where('degree_id', $degree->id);
            });
        });

        if ($request->batch_id) {
            $query->whereHas('studentEnrollments', function($q) use ($request) {
                $q->where('batch_id', $request->batch_id);
            });
        }

        $students = $query->with(['user', 'studentEnrollments.batch'])->get();

        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No students found for this degree. Please ensure students are enrolled in batches for this degree.');
        }

        $results = [];
        foreach ($students as $student) {
            $yearResults = [];
            $totalCredits = 0;
            $totalGPACredits = 0;
            $totalEarnedCredits = 0;
            $totalEarnedGPACredits = 0;

            foreach ($semesters as $semester) {
                $semesterCourses = $courses->get($semester->id, collect());
                $semesterResults = [];
                $semesterCredits = 0;
                $semesterGPACredits = 0;
                $semesterEarnedCredits = 0;
                $semesterEarnedGPACredits = 0;

                foreach ($semesterCourses as $courseSemester) {
                    $course = $courseSemester->course;
                    $courseResult = $this->calculateCourseResult($student, $course);
                    $semesterResults[] = $courseResult;
                    
                    $semesterCredits += $course->credits;
                    $semesterGPACredits += min($course->credits, 4);
                    
                    if ($courseResult['passed']) {
                        $semesterEarnedCredits += $course->credits;
                        $semesterEarnedGPACredits += min($course->credits, 4);
                    }
                }

                // Calculate GPA using the correct formula: GPA = Σ(GPV × Credits) / Total Credits
                $totalGPAWeighted = 0;
                $totalCreditsForGPA = 0;
                
                foreach ($semesterResults as $courseResult) {
                    $courseCredits = $courseResult['course']->credits;
                    $totalGPAWeighted += $courseResult['gpa'] * $courseCredits;
                    $totalCreditsForGPA += $courseCredits;
                }
                
                $semesterGPA = $totalCreditsForGPA > 0 ? ($totalGPAWeighted / $totalCreditsForGPA) : 0;
                $semesterGPA = round($semesterGPA, 2); // Round to second decimal place

                $yearResults[] = [
                    'semester' => $semester,
                    'courses' => $semesterResults,
                    'credits' => $semesterCredits,
                    'earned_credits' => $semesterEarnedCredits,
                    'gpa_credits' => $semesterGPACredits,
                    'earned_gpa_credits' => $semesterEarnedGPACredits,
                    'gpa' => $semesterGPA,
                    'passed' => $semesterGPA >= 2.0
                ];

                $totalCredits += $semesterCredits;
                $totalGPACredits += $semesterGPACredits;
                $totalEarnedCredits += $semesterEarnedCredits;
                $totalEarnedGPACredits += $semesterEarnedGPACredits;
            }

            // Calculate weighted year GPA using the correct formula: GPA = Σ(GPV × Credits) / Total Credits
            $yearTotalGPAWeighted = 0;
            $yearTotalCreditsForGPA = 0;
            
            foreach ($yearResults as $semesterResult) {
                foreach ($semesterResult['courses'] as $courseResult) {
                    $courseCredits = $courseResult['course']->credits;
                    $yearTotalGPAWeighted += $courseResult['gpa'] * $courseCredits;
                    $yearTotalCreditsForGPA += $courseCredits;
                }
            }
            
            $yearGPA = $yearTotalCreditsForGPA > 0 ? ($yearTotalGPAWeighted / $yearTotalCreditsForGPA) : 0;
            $yearGPA = round($yearGPA, 2); // Round to second decimal place

            $results[$student->id] = [
                'student' => $student,
                'semesters' => $yearResults,
                'total_credits' => $totalCredits,
                'earned_credits' => $totalEarnedCredits,
                'gpa_credits' => $totalGPACredits,
                'earned_gpa_credits' => $totalEarnedGPACredits,
                'year_gpa' => $yearGPA,
                'passed' => $yearGPA >= 2.0
            ];
        }

        $batch = $request->batch_id ? Batch::find($request->batch_id) : null;
        
        return view('admin.results.year', compact('degree', 'year', 'batch', 'semesters', 'courses', 'results'));
    }

    /**
     * Generate degree results
     */
    public function generateDegreeResults(Request $request)
    {
        $request->validate([
            'degree_id' => 'required|exists:degrees,id',
            'batch_id' => 'nullable|exists:batches,id'
        ]);

        $degree = Degree::findOrFail($request->degree_id);

        // Get all courses for this degree
        $courses = CourseDegreeSemester::where('degree_id', $degree->id)
            ->with(['course', 'semester'])
            ->get()
            ->groupBy('semester_id');

        if ($courses->isEmpty()) {
            return redirect()->back()->with('error', 'No courses found for this degree. Please ensure courses are assigned to semesters for this degree.');
        }

        // Get students
        $query = Student::whereHas('studentEnrollments', function($q) use ($degree) {
            $q->whereHas('batch', function($batchQuery) use ($degree) {
                $batchQuery->where('degree_id', $degree->id);
            });
        });

        if ($request->batch_id) {
            $query->whereHas('studentEnrollments', function($q) use ($request) {
                $q->where('batch_id', $request->batch_id);
            });
        }

        $students = $query->with(['user', 'studentEnrollments.batch'])->get();

        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No students found for this degree. Please ensure students are enrolled in batches for this degree.');
        }

        $results = [];
        foreach ($students as $student) {
            $degreeResults = [];
            $totalCredits = 0;
            $totalGPACredits = 0;
            $totalEarnedCredits = 0;
            $totalEarnedGPACredits = 0;

            foreach ($courses as $semesterId => $semesterCourses) {
                $semester = $semesterCourses->first()->semester;
                $semesterResults = [];
                $semesterCredits = 0;
                $semesterGPACredits = 0;
                $semesterEarnedCredits = 0;
                $semesterEarnedGPACredits = 0;

                foreach ($semesterCourses as $courseSemester) {
                    $course = $courseSemester->course;
                    $courseResult = $this->calculateCourseResult($student, $course);
                    $semesterResults[] = $courseResult;
                    
                    $semesterCredits += $course->credits;
                    $semesterGPACredits += min($course->credits, 4);
                    
                    if ($courseResult['passed']) {
                        $semesterEarnedCredits += $course->credits;
                        $semesterEarnedGPACredits += min($course->credits, 4);
                    }
                }

                // Calculate GPA using the correct formula: GPA = Σ(GPV × Credits) / Total Credits
                $totalGPAWeighted = 0;
                $totalCreditsForGPA = 0;
                
                foreach ($semesterResults as $courseResult) {
                    if ($courseResult['total_percentage'] > 0) { // Only include courses with submissions
                        $courseCredits = $courseResult['course']->credits;
                        $totalGPAWeighted += $courseResult['gpa'] * $courseCredits;
                        $totalCreditsForGPA += $courseCredits;
                    }
                }
                
                $semesterGPA = $totalCreditsForGPA > 0 ? ($totalGPAWeighted / $totalCreditsForGPA) : 0;
                $semesterGPA = round($semesterGPA, 2); // Round to second decimal place

                $degreeResults[] = [
                    'semester' => $semester,
                    'courses' => $semesterResults,
                    'credits' => $semesterCredits,
                    'earned_credits' => $semesterEarnedCredits,
                    'gpa_credits' => $semesterGPACredits,
                    'earned_gpa_credits' => $semesterEarnedGPACredits,
                    'gpa' => $semesterGPA,
                    'passed' => $semesterGPA >= 2.0
                ];

                $totalCredits += $semesterCredits;
                $totalGPACredits += $semesterGPACredits;
                $totalEarnedCredits += $semesterEarnedCredits;
                $totalEarnedGPACredits += $semesterEarnedGPACredits;
            }

            // Calculate weighted degree GPA using the correct formula: GPA = Σ(GPV × Credits) / Total Credits
            $degreeTotalGPAWeighted = 0;
            $degreeTotalCreditsForGPA = 0;
            $passedCourses = 0;
            $totalCourses = 0;
            
            foreach ($degreeResults as $semesterResult) {
                foreach ($semesterResult['courses'] as $courseResult) {
                    $totalCourses++;
                    $courseCredits = $courseResult['course']->credits;
                    $degreeTotalGPAWeighted += $courseResult['gpa'] * $courseCredits;
                    $degreeTotalCreditsForGPA += $courseCredits;
                    
                    if ($courseResult['passed']) {
                        $passedCourses++;
                    }
                }
            }
            
            $degreeGPA = $degreeTotalCreditsForGPA > 0 ? ($degreeTotalGPAWeighted / $degreeTotalCreditsForGPA) : 0;
            $degreeGPA = round($degreeGPA, 2); // Round to second decimal place
            
            // Determine if student passed based on actual course performance
            $degreePassed = $totalCourses > 0 && ($passedCourses / $totalCourses) >= 0.5; // Pass if 50% or more courses passed

            $results[$student->id] = [
                'student' => $student,
                'semesters' => $degreeResults,
                'total_credits' => $totalCredits,
                'earned_credits' => $totalEarnedCredits,
                'gpa_credits' => $totalGPACredits,
                'earned_gpa_credits' => $totalEarnedGPACredits,
                'degree_gpa' => $degreeGPA,
                'passed' => $degreePassed,
                'passed_courses' => $passedCourses,
                'total_courses' => $totalCourses
            ];
        }

        $batch = $request->batch_id ? Batch::find($request->batch_id) : null;
        
        return view('admin.results.degree', compact('degree', 'batch', 'courses', 'results'));
    }

    /**
     * Download pass list as Excel
     */
    public function downloadPassList(Request $request)
    {
        $request->validate([
            'degree_id' => 'required|exists:degrees,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'year' => 'nullable|integer',
            'batch_id' => 'nullable|exists:batches,id'
        ]);

        $degree = Degree::findOrFail($request->degree_id);
        
        // Determine the type based on what parameters are provided
        $type = 'degree'; // default
        if ($request->semester_id) {
            $type = 'semester';
        } elseif ($request->year) {
            $type = 'year';
        }
        
        $filename = "Pass_List_{$type}_{$degree->name}_" . date('Y-m-d') . ".xlsx";
        
        $params = [
            'type' => $type,
            'degree_id' => $request->degree_id,
            'semester_id' => $request->semester_id,
            'year' => $request->year,
            'batch_id' => $request->batch_id,
        ];
        
        return Excel::download(new PassListExport($params), $filename);
    }

    /**
     * Get student details for AJAX modal
     */
    public function studentDetails(Degree $degree, $semester, Student $student)
    {
        try {
            // Get student's batch
            $batch = $student->studentEnrollments->first()->batch ?? null;
            
            // Handle semester parameter - it could be an ID or a Semester model
            if (is_numeric($semester)) {
                $semester = Semester::find($semester);
            }
            
            if (!$semester || $semester->id == 0) {
            // Degree results
            $courses = CourseDegreeSemester::where('degree_id', $degree->id)
                ->with(['course', 'semester'])
                ->get()
                ->groupBy('semester_id');
                
            $semesterResults = [];
            $totalPassedCourses = 0;
            $totalCourses = 0;
            $degreeTotalGPAWeighted = 0;
            $degreeTotalWeight = 0;
            
            foreach ($courses as $semesterId => $semesterCourses) {
                $sem = $semesterCourses->first()->semester;
                $semesterCredits = 0;
                $semesterGPACredits = 0;
                $semesterEarnedCredits = 0;
                $semesterEarnedGPACredits = 0;
                $semesterPassedCourses = 0;
                $semesterTotalCourses = 0;
                $semesterGPAWeighted = 0;
                $semesterWeight = 0;
                
                foreach ($semesterCourses as $courseSemester) {
                    $course = $courseSemester->course;
                    $courseResult = $this->calculateCourseResult($student, $course);
                    
                    $semesterTotalCourses++;
                    $totalCourses++;
                    
                    $semesterCredits += $course->credits;
                    $semesterGPACredits += min($course->credits, 4);
                    
                    if ($courseResult['passed']) {
                        $semesterEarnedCredits += $course->credits;
                        $semesterEarnedGPACredits += min($course->credits, 4);
                        $semesterPassedCourses++;
                        $totalPassedCourses++;
                    }
                    
                    // Calculate GPA based on actual course grades using correct formula
                    $courseCredits = $course->credits;
                    $semesterGPAWeighted += $courseResult['gpa'] * $courseCredits;
                    $semesterWeight += $courseCredits;
                    $degreeTotalGPAWeighted += $courseResult['gpa'] * $courseCredits;
                    $degreeTotalWeight += $courseCredits;
                }
                
                $semesterGPA = $semesterWeight > 0 ? ($semesterGPAWeighted / $semesterWeight) : 0;
                $semesterGPA = round($semesterGPA, 2); // Round to second decimal place
                $semesterPassed = $semesterTotalCourses > 0 && ($semesterPassedCourses / $semesterTotalCourses) >= 0.5;
                
                $semesterResults[$sem->name] = [
                    'semester' => $sem,
                    'total_credits' => $semesterCredits,
                    'earned_credits' => $semesterEarnedCredits,
                    'semester_gpa' => $semesterGPA,
                    'passed' => $semesterPassed,
                    'passed_courses' => $semesterPassedCourses,
                    'total_courses' => $semesterTotalCourses
                ];
            }
            
            $degreeGPA = $degreeTotalWeight > 0 ? ($degreeTotalGPAWeighted / $degreeTotalWeight) : 0;
            $degreeGPA = round($degreeGPA, 2); // Round to second decimal place
            $degreePassed = $totalCourses > 0 && ($totalPassedCourses / $totalCourses) >= 0.5;
            
            return response()->json([
                'student' => $student->load('user'),
                'batch' => $batch,
                'degree' => $degree,
                'semester_results' => $semesterResults,
                'total_credits' => collect($semesterResults)->sum('total_credits'),
                'degree_gpa' => $degreeGPA,
                'passed' => $degreePassed,
                'passed_courses' => $totalPassedCourses,
                'total_courses' => $totalCourses
            ]);
        } else {
            // Semester results
            $courses = CourseDegreeSemester::where('degree_id', $degree->id)
                ->where('semester_id', $semester->id)
                ->with('course')
                ->get()
                ->pluck('course');
                
            $courseResults = [];
            $totalCredits = 0;
            $totalGPACredits = 0;
            $totalEarnedCredits = 0;
            $totalEarnedGPACredits = 0;
            
            $totalGPAWeighted = 0;
            $totalWeight = 0;
            $passedCourses = 0;
            $totalCourses = 0;
            
            foreach ($courses as $course) {
                $courseResult = $this->calculateCourseResult($student, $course);
                $courseResults[$course->id] = [
                    'course' => $course,
                    'grade' => $courseResult['total_percentage'],
                    'percentage' => $courseResult['total_percentage'],
                    'gpa' => $courseResult['gpa'],
                    'passed' => $courseResult['passed']
                ];
                
                $totalCourses++;
                $totalCredits += $course->credits;
                $totalGPACredits += min($course->credits, 4);
                
                if ($courseResult['passed']) {
                    $totalEarnedCredits += $course->credits;
                    $totalEarnedGPACredits += min($course->credits, 4);
                    $passedCourses++;
                }
                
                // Calculate GPA based on actual course grades using correct formula
                if ($courseResult['total_percentage'] > 0) {
                    $courseCredits = $course->credits;
                    $totalGPAWeighted += $courseResult['gpa'] * $courseCredits;
                    $totalWeight += $courseCredits;
                }
            }
            
            $semesterGPA = $totalWeight > 0 ? ($totalGPAWeighted / $totalWeight) : 0;
            $semesterGPA = round($semesterGPA, 2); // Round to second decimal place
            $semesterPassed = $totalCourses > 0 && ($passedCourses / $totalCourses) >= 0.5;
            
            return response()->json([
                'student' => $student->load('user'),
                'batch' => $batch,
                'degree' => $degree,
                'semester' => $semester,
                'course_results' => $courseResults,
                'total_credits' => $totalCredits,
                'semester_gpa' => $semesterGPA,
                'passed' => $semesterPassed,
                'passed_courses' => $passedCourses,
                'total_courses' => $totalCourses
            ]);
        }
        } catch (\Exception $e) {
            \Log::error('Error in studentDetails: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to load student details',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculate course result for a student
     */
    private function calculateCourseResult(Student $student, Course $course)
    {
        $assignments = $course->assignments()->where('status', 'published')->get();
        $exams = $course->exams()->where('status', 'published')->get();
        
        $assignmentPoints = 0;
        $assignmentEarned = 0;
        $examPoints = 0;
        $examEarned = 0;
        
        // Calculate assignment marks (40% weight)
        foreach ($assignments as $assignment) {
            $submission = $assignment->submissions()->where('student_id', $student->id)->first();
            
            if ($submission && $submission->isGraded()) {
                $assignmentPoints += $assignment->max_points;
                $assignmentEarned += $submission->final_grade;
            }
        }
        
        // Calculate exam marks (60% weight)
        foreach ($exams as $exam) {
            $submission = $exam->submissions()->where('student_id', $student->id)->first();
            
            if ($submission && $submission->isGraded()) {
                $examPoints += $exam->max_points;
                $examEarned += $submission->final_grade;
            }
        }
        
        // Calculate weighted total - only if there are submissions
        $assignmentMarks = 0;
        $examMarks = 0;
        
        if ($assignmentPoints > 0) {
            $assignmentMarks = ($assignmentEarned / $assignmentPoints) * 40;
        }
        
        if ($examPoints > 0) {
            $examMarks = ($examEarned / $examPoints) * 60;
        }
        
        $totalPercentage = $assignmentMarks + $examMarks;
        
        // Calculate GPA
        $gpa = $this->calculateGPAFromPercentage($totalPercentage);
        $letter = $this->getLetterFromPercentage($totalPercentage);
        
        return [
            'course' => $course,
            'assignment_marks' => $assignmentMarks,
            'exam_marks' => $examMarks,
            'total_percentage' => $totalPercentage,
            'gpa' => $gpa,
            'letter' => $letter,
            'passed' => $totalPercentage >= 25
        ];
    }

    /**
     * Calculate GPA from percentage using the specified grading system
     * Based on the provided grading table:
     * 85-100: A+, 4.00 GPV
     * 70-84: A, 4.00 GPV  
     * 65-69: A-, 3.70 GPV
     * 60-64: B+, 3.30 GPV
     * 55-59: B, 3.00 GPV
     * 50-54: B-, 2.70 GPV
     * 45-49: C+, 2.30 GPV
     * 40-44: C, 2.00 GPV
     * 35-39: C-, 1.70 GPV
     * 30-34: D+, 1.30 GPV
     * 25-29: D, 1.00 GPV
     * 0-24: E, 0.00 GPV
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


