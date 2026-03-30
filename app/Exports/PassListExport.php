<?php

namespace App\Exports;

use App\Models\Student;
use App\Models\Degree;
use App\Models\Semester;
use App\Models\CourseDegreeSemester;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PassListExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $params;

    public function __construct($params)
    {
        $this->params = $params;
    }

    public function collection()
    {
        $degree = Degree::findOrFail($this->params['degree_id']);
        
        $query = Student::whereHas('studentEnrollments', function($q) use ($degree) {
            $q->whereHas('batch', function($batchQuery) use ($degree) {
                $batchQuery->where('degree_id', $degree->id);
            });
        });

        if (isset($this->params['batch_id']) && $this->params['batch_id']) {
            $query->whereHas('studentEnrollments', function($q) {
                $q->where('batch_id', $this->params['batch_id']);
            });
        }

        return $query->with(['user', 'studentEnrollments.batch'])->get();
    }

    public function headings(): array
    {
        $headings = [
            'Student ID',
            'Student Name',
            'Email',
            'Batch',
            'Degree',
        ];

        if ($this->params['type'] === 'semester') {
            $headings[] = 'Semester GPA';
            $headings[] = 'Semester Credits';
            $headings[] = 'Earned Credits';
        } elseif ($this->params['type'] === 'year') {
            $headings[] = 'Year GPA';
            $headings[] = 'Year Credits';
            $headings[] = 'Earned Credits';
        } else {
            $headings[] = 'Degree GPA';
            $headings[] = 'Total Credits';
            $headings[] = 'Earned Credits';
        }

        $headings[] = 'Status';
        $headings[] = 'Pass/Fail';

        return $headings;
    }

    public function map($student): array
    {
        $row = [
            $student->student_id ?? 'N/A',
            $student->user->name ?? 'N/A',
            $student->user->email ?? 'N/A',
            $student->studentEnrollments->first()->batch->batch_id ?? 'N/A',
            $student->studentEnrollments->first()->batch->degree->name ?? 'N/A',
        ];

        // Calculate GPA and credits based on type
        $gpa = 0;
        $totalCredits = 0;
        $earnedCredits = 0;

        if ($this->params['type'] === 'semester') {
            $result = $this->calculateSemesterResult($student);
            $gpa = $result['gpa'];
            $totalCredits = $result['total_credits'];
            $earnedCredits = $result['earned_credits'];
        } elseif ($this->params['type'] === 'year') {
            $result = $this->calculateYearResult($student);
            $gpa = $result['gpa'];
            $totalCredits = $result['total_credits'];
            $earnedCredits = $result['earned_credits'];
        } else {
            $result = $this->calculateDegreeResult($student);
            $gpa = $result['gpa'];
            $totalCredits = $result['total_credits'];
            $earnedCredits = $result['earned_credits'];
        }

        $row[] = number_format($gpa, 2);
        $row[] = $totalCredits;
        $row[] = $earnedCredits;
        $row[] = $gpa >= 2.0 ? 'Pass' : 'Fail';
        $row[] = $gpa >= 2.0 ? 'PASS' : 'FAIL';

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 25,
            'C' => 30,
            'D' => 20,
            'E' => 25,
            'F' => 15,
            'G' => 15,
            'H' => 15,
            'I' => 15,
            'J' => 15,
        ];
    }

    private function calculateSemesterResult(Student $student)
    {
        $degree = Degree::findOrFail($this->params['degree_id']);
        $semester = Semester::findOrFail($this->params['semester_id']);

        $courses = CourseDegreeSemester::where('degree_id', $degree->id)
            ->where('semester_id', $semester->id)
            ->with('course')
            ->get()
            ->pluck('course');

        $totalCredits = 0;
        $totalGPACredits = 0;
        $totalEarnedCredits = 0;
        $totalEarnedGPACredits = 0;

        foreach ($courses as $course) {
            $courseResult = $this->calculateCourseResult($student, $course);
            
            $totalCredits += $course->credits;
            $totalGPACredits += min($course->credits, 4);
            
            if ($courseResult['passed']) {
                $totalEarnedCredits += $course->credits;
                $totalEarnedGPACredits += min($course->credits, 4);
            }
        }

        $gpa = $totalGPACredits > 0 ? ($totalEarnedGPACredits / $totalGPACredits) * 4.0 : 0;
        $gpa = min($gpa, 4.0);

        return [
            'gpa' => $gpa,
            'total_credits' => $totalCredits,
            'earned_credits' => $totalEarnedCredits
        ];
    }

    private function calculateYearResult(Student $student)
    {
        $degree = Degree::findOrFail($this->params['degree_id']);
        $year = $this->params['year'];

        $semesters = Semester::where('degree_id', $degree->id)
            ->where(function($query) use ($year) {
                // Assuming year 1 = semesters 1,2; year 2 = semesters 3,4; etc.
                $startSemester = ($year - 1) * 2 + 1;
                $endSemester = $year * 2;
                $query->whereBetween('semester_number', [$startSemester, $endSemester]);
            })
            ->get();
        
        $courses = CourseDegreeSemester::where('degree_id', $degree->id)
            ->whereIn('semester_id', $semesters->pluck('id'))
            ->with('course')
            ->get()
            ->pluck('course');

        $totalCredits = 0;
        $totalGPACredits = 0;
        $totalEarnedCredits = 0;
        $totalEarnedGPACredits = 0;

        foreach ($courses as $course) {
            $courseResult = $this->calculateCourseResult($student, $course);
            
            $totalCredits += $course->credits;
            $totalGPACredits += min($course->credits, 4);
            
            if ($courseResult['passed']) {
                $totalEarnedCredits += $course->credits;
                $totalEarnedGPACredits += min($course->credits, 4);
            }
        }

        $gpa = $totalGPACredits > 0 ? ($totalEarnedGPACredits / $totalGPACredits) * 4.0 : 0;
        $gpa = min($gpa, 4.0);

        return [
            'gpa' => $gpa,
            'total_credits' => $totalCredits,
            'earned_credits' => $totalEarnedCredits
        ];
    }

    private function calculateDegreeResult(Student $student)
    {
        $degree = Degree::findOrFail($this->params['degree_id']);

        $courses = CourseDegreeSemester::where('degree_id', $degree->id)
            ->with('course')
            ->get()
            ->pluck('course');

        $totalCredits = 0;
        $totalGPACredits = 0;
        $totalEarnedCredits = 0;
        $totalEarnedGPACredits = 0;

        foreach ($courses as $course) {
            $courseResult = $this->calculateCourseResult($student, $course);
            
            $totalCredits += $course->credits;
            $totalGPACredits += min($course->credits, 4);
            
            if ($courseResult['passed']) {
                $totalEarnedCredits += $course->credits;
                $totalEarnedGPACredits += min($course->credits, 4);
            }
        }

        $gpa = $totalGPACredits > 0 ? ($totalEarnedGPACredits / $totalGPACredits) * 4.0 : 0;
        $gpa = min($gpa, 4.0);

        return [
            'gpa' => $gpa,
            'total_credits' => $totalCredits,
            'earned_credits' => $totalEarnedCredits
        ];
    }

    private function calculateCourseResult(Student $student, $course)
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
            } else {
                $assignmentPoints += $assignment->max_points;
            }
        }
        
        // Calculate exam marks (60% weight)
        foreach ($exams as $exam) {
            $submission = $exam->submissions()->where('student_id', $student->id)->first();
            if ($submission && $submission->isGraded()) {
                $examPoints += $exam->max_points;
                $examEarned += $submission->final_grade;
            } else {
                $examPoints += $exam->max_points;
            }
        }
        
        // Calculate weighted total
        $assignmentMarks = $assignmentPoints > 0 ? ($assignmentEarned / $assignmentPoints) * 40 : 0;
        $examMarks = $examPoints > 0 ? ($examEarned / $examPoints) * 60 : 0;
        $totalPercentage = $assignmentMarks + $examMarks;
        
        return [
            'passed' => $totalPercentage >= 50
        ];
    }
}

