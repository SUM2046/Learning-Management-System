<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Course;
use App\Models\Student;
use App\Models\ExamSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use ZipArchive;

class ExamController extends Controller
{
    /**
     * Display a listing of exams
     */
    public function index(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 20, 50, 100]) ? $perPage : 10;
        
        $exams = Exam::where('teacher_id', $teacher->id)
            ->with(['course', 'submissions'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('teacher.exams.index', compact('exams', 'perPage'));
    }

    /**
     * Show the form for creating a new exam
     */
    public function create()
    {
        $teacher = Auth::user()->teacher;
        $courses = $teacher->courses()->get();
        
        return view('teacher.exams.create', compact('courses'));
    }

    /**
     * Store a newly created exam
     */
    public function store(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:physical,online',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'duration_minutes' => 'nullable|integer|min:1|max:480', // Max 8 hours
            'max_points' => 'nullable|numeric|min:1|max:1000',
            'location' => 'required_if:type,physical|nullable|string|max:255',
            'exam_file' => 'required_if:type,online|nullable|file|mimes:pdf|max:10240', // 10MB max
            'instructions' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $exam = new Exam();
        $exam->course_id = $request->course_id;
        $exam->teacher_id = $teacher->id;
        $exam->title = $request->title;
        $exam->description = $request->description;
        $exam->type = $request->type;
        $exam->start_time = $request->start_time;
        $exam->end_time = $request->end_time;
        $exam->duration_minutes = $request->duration_minutes;
        $exam->max_points = $request->max_points ?? 100;
        $exam->location = $request->location;
        $exam->instructions = $request->instructions;
        $exam->status = $request->status;

        // Handle file upload for online exams
        if ($request->type === 'online' && $request->hasFile('exam_file')) {
            $file = $request->file('exam_file');
            $filename = 'exam_' . time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('exams', $filename, 'public');
            $exam->file_path = $path;
        }

        $exam->save();

        // Create exam submissions for all enrolled students
        $this->createExamSubmissions($exam);

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam created successfully.');
    }

    /**
     * Display the specified exam
     */
    public function show(Exam $exam)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this exam
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this exam.');
        }

        $exam->load(['course', 'submissions.student.user']);
        
        return view('teacher.exams.show', compact('exam'));
    }

    /**
     * Show the form for editing the exam
     */
    public function edit(Exam $exam)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this exam
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to edit this exam.');
        }

        // Don't allow editing if exam has started
        if ($exam->hasStarted()) {
            return redirect()->route('teacher.exams.show', $exam)
                ->with('error', 'Cannot edit exam that has already started.');
        }

        $courses = $teacher->courses()->get();
        
        return view('teacher.exams.edit', compact('exam', 'courses'));
    }

    /**
     * Update the specified exam
     */
    public function update(Request $request, Exam $exam)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this exam
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to edit this exam.');
        }

        // Don't allow editing if exam has started
        if ($exam->hasStarted()) {
            return redirect()->route('teacher.exams.show', $exam)
                ->with('error', 'Cannot edit exam that has already started.');
        }

        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:physical,online',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'duration_minutes' => 'nullable|integer|min:1|max:480',
            'max_points' => 'nullable|numeric|min:1|max:1000',
            'location' => 'required_if:type,physical|nullable|string|max:255',
            'exam_file' => 'nullable|file|mimes:pdf|max:10240',
            'instructions' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $exam->course_id = $request->course_id;
        $exam->title = $request->title;
        $exam->description = $request->description;
        $exam->type = $request->type;
        $exam->start_time = $request->start_time;
        $exam->end_time = $request->end_time;
        $exam->duration_minutes = $request->duration_minutes;
        $exam->max_points = $request->max_points ?? 100;
        $exam->location = $request->location;
        $exam->instructions = $request->instructions;
        $exam->status = $request->status;

        // Handle file upload for online exams
        if ($request->type === 'online' && $request->hasFile('exam_file')) {
            // Delete old file if exists
            if ($exam->file_path && Storage::disk('public')->exists($exam->file_path)) {
                Storage::disk('public')->delete($exam->file_path);
            }
            
            $file = $request->file('exam_file');
            $filename = 'exam_' . time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('exams', $filename, 'public');
            $exam->file_path = $path;
        }

        $exam->save();

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam updated successfully.');
    }

    /**
     * Remove the specified exam
     */
    public function destroy(Exam $exam)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this exam
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to delete this exam.');
        }

        // Don't allow deletion if exam has started
        if ($exam->hasStarted()) {
            return redirect()->route('teacher.exams.index')
                ->with('error', 'Cannot delete exam that has already started.');
        }

        // Delete file if exists
        if ($exam->file_path && Storage::disk('public')->exists($exam->file_path)) {
            Storage::disk('public')->delete($exam->file_path);
        }

        $exam->delete();

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam deleted successfully.');
    }

    /**
     * View all submissions for an exam
     */
    public function submissions(Request $request, Exam $exam)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this exam
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view submissions for this exam.');
        }

        $perPage = $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 20, 50, 100]) ? $perPage : 15;

        $submissions = $exam->submissions()
            ->with(['student.user'])
            ->orderBy('submitted_at', 'desc')
            ->paginate($perPage);

        return view('teacher.exams.submissions', compact('exam', 'submissions', 'perPage'));
    }

    /**
     * Download student list template for bulk grading
     */
    public function downloadStudentList(Exam $exam)
    {
        $teacher = Auth::user()->teacher;
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to download student list for this exam.');
        }

        // Get all submissions for this exam
        $submissions = $exam->submissions()
            ->with(['student.user'])
            ->get();

        // Get all students enrolled in batches that have this course
        $enrolledStudents = collect();
        
        // Find all batches that have this course
        $batchesWithCourse = \DB::table('batch_courses')
            ->where('course_id', $exam->course_id)
            ->where('is_active', true)
            ->pluck('batch_id');

        if ($batchesWithCourse->isNotEmpty()) {
            // Get all students enrolled in these batches
            $studentEnrollments = \App\Models\StudentEnrollment::whereIn('batch_id', $batchesWithCourse)
                ->whereIn('status', ['active', 'enrolled', 'in_progress', 'completed'])
                ->with(['student.user'])
                ->get();

            foreach ($studentEnrollments as $enrollment) {
                $enrolledStudents->push($enrollment->student);
            }
        }

        $studentData = collect();
        
        // Add students who have already submitted
        foreach ($submissions as $submission) {
            $studentData->push([
                'student_id' => $submission->student->student_id ?? 'N/A',
                'student_name' => $submission->student->user->name ?? 'N/A',
                'email' => $submission->student->user->email ?? 'N/A',
                'grade' => $submission->grade ?? '',
                'feedback' => $submission->feedback ?? '',
                'status' => $submission->status ?? 'pending',
                'submitted_at' => $submission->submitted_at ? $submission->submitted_at->format('Y-m-d H:i') : '',
                'has_submitted' => true
            ]);
        }

        // Add enrolled students who haven't submitted yet
        if ($enrolledStudents->isNotEmpty()) {
            $submittedStudentIds = $submissions->pluck('student_id')->toArray();
            foreach ($enrolledStudents as $student) {
                if (!in_array($student->id, $submittedStudentIds)) {
                    $studentData->push([
                        'student_id' => $student->student_id ?? 'N/A',
                        'student_name' => $student->user->name ?? 'N/A',
                        'email' => $student->user->email ?? 'N/A',
                        'grade' => '',
                        'feedback' => '',
                        'status' => 'absent', // Mark as absent by default
                        'submitted_at' => '',
                        'has_submitted' => false
                    ]);
                }
            }
        }

        $filename = "exam_student_list_{$exam->title}_" . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new class($studentData, $exam) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping {
            private $studentData;
            private $exam;
            
            public function __construct($studentData, $exam) {
                $this->studentData = $studentData;
                $this->exam = $exam;
            }
            
            public function collection() {
                return $this->studentData;
            }
            
            public function headings(): array {
                return [
                    'Student ID',
                    'Student Name',
                    'Email',
                    'Grade (out of ' . ($this->exam->max_points ?? 100) . ')',
                    'Feedback',
                    'Status (submitted/graded/pending/absent)',
                    'Submitted At'
                ];
            }
            
            public function map($student): array {
                return [
                    $student['student_id'],
                    $student['student_name'],
                    $student['email'],
                    $student['grade'],
                    $student['feedback'],
                    $student['status'],
                    $student['submitted_at']
                ];
            }
        }, $filename);
    }

    /**
     * Bulk upload exam marks
     */
    public function bulkUploadMarks(Request $request, Exam $exam)
    {
        $teacher = Auth::user()->teacher;
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to upload marks for this exam.');
        }

        $validator = Validator::make($request->all(), [
            'bulk_file' => 'required|file|mimes:xlsx,xls',
            'bulk_feedback' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $file = $request->file('bulk_file');
            $data = Excel::toArray(new class {}, $file);
            
            if (empty($data) || empty($data[0])) {
                return redirect()->back()
                    ->with('error', 'The uploaded file is empty or invalid.');
            }

            $rows = $data[0];
            $header = array_shift($rows); // Remove header row
            
            $processed = 0;
            $errors = [];

            foreach ($rows as $index => $row) {
                try {
                    $studentId = $row[0] ?? null;
                    $grade = $row[3] ?? null; // Grade column
                    $feedback = $row[4] ?? $request->bulk_feedback; // Feedback column
                    $status = $row[5] ?? null; // Status column
                    
                    // Force status to 'graded' when grade is provided, or 'absent' if no grade
                    if (!empty($grade)) {
                        $status = 'graded';
                    } elseif (empty($grade) && empty($status)) {
                        $status = 'absent';
                    }

                    if (!$studentId) {
                        continue; // Skip empty rows
                    }

                    // Find student by student_id
                    $student = Student::where('student_id', $studentId)->first();
                    if (!$student) {
                        $errors[] = "Row " . ($index + 2) . ": Student with ID '{$studentId}' not found.";
                        continue;
                    }

                    // Find submission
                    $submission = $exam->submissions()
                        ->where('student_id', $student->id)
                        ->first();

                    if (!$submission) {
                        $errors[] = "Row " . ($index + 2) . ": No submission found for student '{$studentId}'.";
                        continue;
                    }

                    // Update submission with direct assignment
                    $submission->grade = $grade;
                    $submission->feedback = $feedback;
                    $submission->status = $status;
                    $submission->graded_at = now();
                    $submission->max_points = $exam->max_points ?? 100;
                    
                    // Calculate final grade
                    if (method_exists($submission, 'calculateFinalGrade')) {
                        $submission->final_grade = $submission->calculateFinalGrade();
                    }
                    
                    $submission->save();
                    
                    $processed++;

                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            $message = "Successfully processed {$processed} submissions.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode('; ', $errors);
            }

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error processing file: ' . $e->getMessage());
        }
    }

    /**
     * Download all exam submissions as ZIP
     */
    public function downloadAllSubmissions(Exam $exam)
    {
        $teacher = Auth::user()->teacher;
        
        if ($exam->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to download submissions for this exam.');
        }

        $submissions = $exam->submissions()
            ->whereNotNull('file_path')
            ->with(['student.user'])
            ->get();

        if ($submissions->isEmpty()) {
            return redirect()->back()
                ->with('error', 'No file submissions found for this exam.');
        }

        $zip = new ZipArchive();
        $zipFilename = "exam_submissions_{$exam->title}_" . now()->format('Y-m-d') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFilename);

        // Create temp directory if it doesn't exist
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        if ($zip->open($zipPath, ZipArchive::CREATE) !== TRUE) {
            return redirect()->back()
                ->with('error', 'Cannot create ZIP file.');
        }

        $filesAdded = 0;
        foreach ($submissions as $submission) {
            if ($submission->file_path && Storage::disk('public')->exists($submission->file_path)) {
                $filePath = Storage::disk('public')->path($submission->file_path);
                $studentName = $submission->student->user->name ?? 'Unknown';
                $studentId = $submission->student->student_id ?? 'Unknown';
                $extension = pathinfo($submission->file_path, PATHINFO_EXTENSION);
                $fileName = "{$studentId}_{$studentName}.{$extension}";
                
                // Clean filename for ZIP compatibility
                $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                
                if ($zip->addFile($filePath, $fileName)) {
                    $filesAdded++;
                }
            }
        }

        $zip->close();

        // Check if any files were actually added to the ZIP
        if ($filesAdded === 0) {
            // Clean up empty ZIP file
            if (file_exists($zipPath)) {
                unlink($zipPath);
            }
            return redirect()->back()
                ->with('error', 'No valid exam submission files found to download.');
        }

        // Verify ZIP file exists and has content before attempting download
        if (!file_exists($zipPath) || filesize($zipPath) === 0) {
            return redirect()->back()
                ->with('error', 'Failed to create ZIP file with exam submissions.');
        }

        return response()->download($zipPath, $zipFilename)->deleteFileAfterSend(true);
    }

    /**
     * Create exam submissions for all enrolled students
     */
    private function createExamSubmissions(Exam $exam)
    {
        // Find all batches that have this course
        $batchesWithCourse = \DB::table('batch_courses')
            ->where('course_id', $exam->course_id)
            ->where('is_active', true)
            ->pluck('batch_id');

        if ($batchesWithCourse->isNotEmpty()) {
            // Get all students enrolled in these batches
            $studentEnrollments = \App\Models\StudentEnrollment::whereIn('batch_id', $batchesWithCourse)
                ->whereIn('status', ['active', 'enrolled', 'in_progress', 'completed'])
                ->get();

            foreach ($studentEnrollments as $enrollment) {
                ExamSubmission::create([
                    'exam_id' => $exam->id,
                    'student_id' => $enrollment->student_id,
                    'status' => 'pending',
                    'max_points' => $exam->max_points,
                    'submission_type' => $exam->type,
                ]);
            }
        }
    }
}
