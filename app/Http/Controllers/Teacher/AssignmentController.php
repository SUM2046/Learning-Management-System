<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class AssignmentController extends Controller
{
    /**
     * Display a listing of assignments
     */
    public function index(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 20, 50, 100]) ? $perPage : 10;
        
        // Debug: Log the per_page value
        \Log::info('Assignment index - per_page from request: ' . $request->get('per_page', 'not set'));
        \Log::info('Assignment index - final per_page: ' . $perPage);
        
        $assignments = Assignment::where('teacher_id', $teacher->id)
            ->with(['course', 'submissions'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('teacher.assignments.index', compact('assignments', 'perPage'));
    }

    /**
     * Show the form for creating a new assignment
     */
    public function create()
    {
        $teacher = Auth::user()->teacher;
        $courses = $teacher->courses()->where('status', 'published')->get();
        
        return view('teacher.assignments.create', compact('courses'));
    }

    /**
     * Store a newly created assignment
     */
    public function store(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after:start_date',
            'max_points' => 'nullable|numeric|min:1|max:1000',
            'status' => 'required|in:draft,published',
            'allow_late_submission' => 'boolean',
            'late_penalty_percentage' => 'nullable|numeric|min:0|max:100',
            'assignment_file' => 'nullable|file|mimes:pdf,doc,docx,txt,zip,rar|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if teacher owns the course
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();

        $assignment = new Assignment($request->all());
        $assignment->teacher_id = $teacher->id;
        $assignment->status = $request->input('status', 'draft');

        // Handle file upload
        if ($request->hasFile('assignment_file')) {
            $file = $request->file('assignment_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('assignments', $filename, 'public');
            $assignment->file_path = $path;
        }

        $assignment->save();

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Assignment created successfully!');
    }

    /**
     * Display the specified assignment
     */
    public function show(Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this assignment.');
        }

        $assignment->load(['course', 'submissions.student']);
        
        return view('teacher.assignments.show', compact('assignment'));
    }

    /**
     * Show the form for editing the specified assignment
     */
    public function edit(Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to edit this assignment.');
        }

        $courses = $teacher->courses()->where('status', 'published')->get();
        
        return view('teacher.assignments.edit', compact('assignment', 'courses'));
    }

    /**
     * Update the specified assignment
     */
    public function update(Request $request, Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to edit this assignment.');
        }

        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after:start_date',
            'max_points' => 'nullable|numeric|min:1|max:1000',
            'status' => 'required|in:draft,published,closed',
            'allow_late_submission' => 'boolean',
            'late_penalty_percentage' => 'nullable|numeric|min:0|max:100',
            'assignment_file' => 'nullable|file|mimes:pdf,doc,docx,txt,zip,rar|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if teacher owns the course
        $course = Course::where('id', $request->course_id)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();

        $assignment->fill($request->all());

        // Handle file upload
        if ($request->hasFile('assignment_file')) {
            // Delete old file if exists
            if ($assignment->file_path) {
                Storage::disk('public')->delete($assignment->file_path);
            }
            
            $file = $request->file('assignment_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('assignments', $filename, 'public');
            $assignment->file_path = $path;
        }

        $assignment->save();

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Assignment updated successfully!');
    }

    /**
     * Remove the specified assignment
     */
    public function destroy(Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to delete this assignment.');
        }

        // Delete file if exists
        if ($assignment->file_path) {
            Storage::disk('public')->delete($assignment->file_path);
        }

        $assignment->delete();

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Assignment deleted successfully!');
    }

    /**
     * Upload assignment file
     */
    public function uploadFile(Request $request, Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to upload files for this assignment.');
        }

        $validator = Validator::make($request->all(), [
            'assignment_file' => 'required|file|mimes:pdf,doc,docx,txt|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        // Delete old file if exists
        if ($assignment->file_path) {
            Storage::disk('public')->delete($assignment->file_path);
        }
        
        $file = $request->file('assignment_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('assignments', $filename, 'public');
        
        $assignment->file_path = $path;
        $assignment->save();

        return redirect()->back()
            ->with('success', 'Assignment file uploaded successfully!');
    }

    /**
     * Download student submission
     */
    public function downloadSubmission(Assignment $assignment, Submission $submission)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to download this submission.');
        }

        // Check if submission belongs to this assignment
        if ($submission->assignment_id !== $assignment->id) {
            abort(404, 'Submission not found for this assignment.');
        }

        if (!$submission->file_path || !Storage::disk('public')->exists($submission->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('public')->download(
            $submission->file_path,
            $submission->student->user->name . '_' . $assignment->title . '.' . pathinfo($submission->file_path, PATHINFO_EXTENSION)
        );
    }

    /**
     * Grade a submission
     */
    public function gradeSubmission(Request $request, Assignment $assignment, Submission $submission)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to grade this submission.');
        }

        // Check if submission belongs to this assignment
        if ($submission->assignment_id !== $assignment->id) {
            abort(404, 'Submission not found for this assignment.');
        }

        $validator = Validator::make($request->all(), [
            'grade' => 'required|numeric|min:0|max:' . $assignment->max_points,
            'feedback' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $submission->grade = $request->grade;
        $submission->max_points = $assignment->max_points;
        $submission->feedback = $request->feedback;
        $submission->status = $request->status ?? 'graded';
        $submission->graded_at = now();
        
        // Calculate late penalty if applicable
        if ($submission->isLate() && $assignment->allowsLateSubmission()) {
            $submission->late_penalty = $assignment->calculateLatePenalty($submission->submitted_at);
        }
        
        $submission->final_grade = $submission->calculateFinalGrade();
        $submission->save();

        return redirect()->back()
            ->with('success', 'Submission graded successfully!');
    }

    /**
     * View all submissions for an assignment
     */
    public function submissions(Request $request, Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view submissions for this assignment.');
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 20, 50, 100]) ? $perPage : 10;
        
        // Debug: Log the per_page value
        \Log::info('Assignment submissions - per_page from request: ' . $request->get('per_page', 'not set'));
        \Log::info('Assignment submissions - final per_page: ' . $perPage);

        $submissions = $assignment->submissions()
            ->with(['student.user'])
            ->orderBy('submitted_at', 'desc')
            ->paginate($perPage);

        return view('teacher.assignments.submissions', compact('assignment', 'submissions', 'perPage'));
    }

    /**
     * Download student list template for bulk grading
     */
    public function downloadStudentList(Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to download student list for this assignment.');
        }

        // Get all students who have submitted assignments (including those who haven't submitted yet)
        $submissions = $assignment->submissions()
            ->with(['student.user'])
            ->get();

        // Get all enrolled students to include those who haven't submitted yet
        // Get all students enrolled in batches that have this course
        $enrolledStudents = collect();
        
        // Find all batches that have this course
        $batchesWithCourse = \DB::table('batch_courses')
            ->where('course_id', $assignment->course_id)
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

        // Create a combined list - prioritize submissions, then add non-submitted students
        $studentData = collect();
        
        // Add students who have submitted
        foreach ($submissions as $submission) {
            $studentData->push([
                'student_id' => $submission->student->student_id ?? 'N/A',
                'student_name' => $submission->student->user->name ?? 'N/A',
                'email' => $submission->student->user->email ?? 'N/A',
                'grade' => $submission->grade ?? '',
                'feedback' => $submission->feedback ?? '',
                'status' => $submission->status ?? 'submitted',
                'submitted_at' => $submission->submitted_at ? $submission->submitted_at->format('Y-m-d H:i') : '',
                'has_submitted' => true
            ]);
        }

        // Add students who haven't submitted yet (if enrollments exist)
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
                        'status' => 'not_submitted',
                        'submitted_at' => '',
                        'has_submitted' => false
                    ]);
                }
            }
        }


        // Create Excel file
        $filename = "student_list_{$assignment->title}_" . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new class($studentData, $assignment) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping {
            private $studentData;
            private $assignment;
            
            public function __construct($studentData, $assignment) {
                $this->studentData = $studentData;
                $this->assignment = $assignment;
            }
            
            public function collection() {
                return $this->studentData;
            }
            
            public function headings(): array {
                return [
                    'Student ID',
                    'Student Name',
                    'Email',
                    'Grade (out of ' . ($this->assignment->max_points ?? 100) . ')',
                    'Feedback',
                    'Status',
                    'Submitted At'
                ];
            }
            
            public function map($student): array {
                return [
                    $student['student_id'],
                    $student['student_name'],
                    $student['email'],
                    $student['grade'], // Pre-fill existing grades
                    $student['feedback'], // Pre-fill existing feedback
                    $student['status'],
                    $student['submitted_at']
                ];
            }
        }, $filename);
    }

    /**
     * Bulk upload marks from Excel/CSV file
     */
    public function bulkUploadMarks(Request $request, Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to upload marks for this assignment.');
        }

        $validator = Validator::make($request->all(), [
            'bulk_file' => 'required|file|mimes:xlsx,xls,csv|max:5120', // 5MB max
            'bulk_feedback' => 'nullable|string|max:1000',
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
                    
                    // Force status to 'graded' when grade is provided
                    if (!empty($grade)) {
                        $status = 'graded';
                    }

                    if (!$studentId || !$grade) {
                        continue; // Skip empty rows
                    }

                    // Find student by student_id
                    $student = \App\Models\Student::where('student_id', $studentId)->first();
                    if (!$student) {
                        $errors[] = "Row " . ($index + 2) . ": Student with ID '{$studentId}' not found.";
                        continue;
                    }

                    // Find submission
                    $submission = $assignment->submissions()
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
                    $submission->max_points = $assignment->max_points ?? 100;
                    
                    // Calculate final grade
                    if (method_exists($submission, 'calculateFinalGrade')) {
                        $submission->final_grade = $submission->calculateFinalGrade();
                    }
                    
                    $submission->save();
                    
                    // Debug: Log the update
                    \Log::info("Updated submission for student {$studentId}: Grade={$submission->grade}, Status={$submission->status}");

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
     * Download all student submissions as ZIP file
     */
    public function downloadAllSubmissions(Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to download submissions for this assignment.');
        }

        $submissions = $assignment->submissions()
            ->with(['student.user'])
            ->whereNotNull('file_path')
            ->get();

        if ($submissions->isEmpty()) {
            return redirect()->back()
                ->with('error', 'No submissions with files found.');
        }

        $zip = new \ZipArchive();
        $zipFilename = "submissions_{$assignment->title}_" . now()->format('Y-m-d_H-i-s') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFilename);

        // Create temp directory if it doesn't exist
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        if ($zip->open($zipPath, \ZipArchive::CREATE) !== TRUE) {
            return redirect()->back()
                ->with('error', 'Cannot create ZIP file.');
        }

        $filesAdded = 0;
        foreach ($submissions as $submission) {
            if ($submission->file_path && Storage::exists($submission->file_path)) {
                $studentName = $submission->student->user->name ?? 'Unknown';
                $studentId = $submission->student->student_id ?? 'Unknown';
                $extension = pathinfo($submission->file_path, PATHINFO_EXTENSION);
                $filename = "{$studentId}_{$studentName}.{$extension}";
                
                // Clean filename for ZIP compatibility
                $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
                
                if ($zip->addFile(Storage::path($submission->file_path), $filename)) {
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
                ->with('error', 'No valid submission files found to download.');
        }

        // Verify ZIP file exists and has content before attempting download
        if (!file_exists($zipPath) || filesize($zipPath) === 0) {
            return redirect()->back()
                ->with('error', 'Failed to create ZIP file with submissions.');
        }

        return response()->download($zipPath, $zipFilename)->deleteFileAfterSend(true);
    }

    /**
     * Test bulk upload with debugging
     */
    public function testBulkUpload(Request $request, Assignment $assignment)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this assignment
        if ($assignment->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to upload marks for this assignment.');
        }

        try {
            $file = $request->file('bulk_file');
            $data = Excel::toArray(new class {}, $file);
            
            // Debug: Log the file data
            \Log::info('Bulk upload file data:', $data);
            
            if (empty($data) || empty($data[0])) {
                return response()->json(['error' => 'The uploaded file is empty or invalid.']);
            }

            $rows = $data[0];
            $header = array_shift($rows); // Remove header row
            
            // Debug: Log header and first few rows
            \Log::info('Header:', $header);
            \Log::info('First few rows:', array_slice($rows, 0, 3));
            
            $processed = 0;
            $errors = [];

            foreach ($rows as $index => $row) {
                try {
                    $studentId = $row[0] ?? null;
                    $grade = $row[3] ?? null; // Grade column
                    $feedback = $row[4] ?? $request->bulk_feedback; // Feedback column
                    $status = $row[5] ?? 'graded'; // Status column

                    \Log::info("Processing row {$index}: StudentId={$studentId}, Grade={$grade}, Feedback={$feedback}, Status={$status}");

                    if (!$studentId || !$grade) {
                        \Log::info("Skipping row {$index}: Missing studentId or grade");
                        continue; // Skip empty rows
                    }

                    // Find student by student_id
                    $student = \App\Models\Student::where('student_id', $studentId)->first();
                    if (!$student) {
                        $errors[] = "Row " . ($index + 2) . ": Student with ID '{$studentId}' not found.";
                        \Log::info("Student not found: {$studentId}");
                        continue;
                    }

                    // Find submission
                    $submission = $assignment->submissions()
                        ->where('student_id', $student->id)
                        ->first();

                    if (!$submission) {
                        $errors[] = "Row " . ($index + 2) . ": No submission found for student '{$studentId}'.";
                        \Log::info("No submission found for student: {$studentId}");
                        continue;
                    }

                    \Log::info("Found submission for student {$studentId}: ID={$submission->id}, Current Grade={$submission->grade}");

                    // Update submission
                    $submission->update([
                        'grade' => $grade,
                        'feedback' => $feedback,
                        'status' => $status,
                        'graded_at' => now(),
                        'max_points' => $assignment->max_points ?? 100,
                    ]);
                    
                    // Verify the update
                    $submission->refresh();
                    \Log::info("After update - Grade: {$submission->grade}, Status: {$submission->status}");

                    $processed++;

                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                    \Log::error("Error processing row {$index}: " . $e->getMessage());
                }
            }

            $message = "Successfully processed {$processed} submissions.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode('; ', $errors);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'processed' => $processed,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            \Log::error('Bulk upload error: ' . $e->getMessage());
            return response()->json(['error' => 'Error processing file: ' . $e->getMessage()]);
        }
    }
}
