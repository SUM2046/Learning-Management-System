<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    /**
     * Display student's assignments
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $courseIds = $student->activeCourses()->pluck('course_id');
        
        $assignments = Assignment::whereIn('course_id', $courseIds)
            ->where('status', 'published')
            ->with(['course', 'teacher'])
            ->orderBy('due_date')
            ->get();

        // Get student's submissions for these assignments
        $submissions = Submission::where('student_id', $student->id)
            ->whereHas('assignment', function($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds);
            })
            ->get()
            ->keyBy('assignment_id');

        // Add submission data to assignments
        $assignments = $assignments->map(function($assignment) use ($submissions) {
            $submission = $submissions->get($assignment->id);
            
            return [
                'assignment' => $assignment,
                'submission' => $submission,
                'is_submitted' => $submission ? true : false,
                'is_graded' => $submission && $submission->isGraded(),
                'is_late' => $submission ? $submission->isLate() : false,
                'days_remaining' => $assignment->due_date > now() ? round($assignment->due_date->diffInDays(now())) : 0,
                'days_overdue' => $assignment->due_date < now() ? round(now()->diffInDays($assignment->due_date)) : 0,
                'is_overdue' => $assignment->due_date < now() && !$submission,
            ];
        });

        return view('student.assignments.index', compact('assignments'));
    }

    /**
     * Show assignment details
     */
    public function show(Assignment $assignment)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this course
        $studentCourse = $student->activeCourses()->where('course_id', $assignment->course_id)->first();
        
        if (!$studentCourse) {
            abort(403, 'You are not enrolled in this course.');
        }

        // Get student's submission for this assignment
        $submission = Submission::where('student_id', $student->id)
            ->where('assignment_id', $assignment->id)
            ->first();

        return view('student.assignments.show', compact('assignment', 'submission'));
    }

    /**
     * Submit assignment
     */
    public function submit(Request $request, Assignment $assignment)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this course
        $studentCourse = $student->activeCourses()->where('course_id', $assignment->course_id)->first();
        
        if (!$studentCourse) {
            abort(403, 'You are not enrolled in this course.');
        }

        // Check if assignment is still open for submission
        if ($assignment->due_date < now()) {
            return redirect()->back()->with('error', 'Assignment submission deadline has passed.');
        }

        $request->validate([
            'content' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        // Check if student already submitted
        $existingSubmission = Submission::where('student_id', $student->id)
            ->where('assignment_id', $assignment->id)
            ->first();

        if ($existingSubmission) {
            return redirect()->back()->with('error', 'You have already submitted this assignment.');
        }

        $submissionData = [
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'content' => $request->content,
            'max_points' => $assignment->max_points,
            'status' => 'submitted',
            'submitted_at' => now(),
            'is_late' => now() > $assignment->due_date,
        ];

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('assignments/submissions', $fileName, 'public');
            $submissionData['file_path'] = $filePath;
        }

        // Calculate late penalty if applicable
        if ($submissionData['is_late']) {
            $latePenalty = $assignment->late_penalty_percentage ?? 0;
            $submissionData['late_penalty'] = $latePenalty;
        }

        Submission::create($submissionData);

        return redirect()->route('student.assignments.show', $assignment)
            ->with('success', 'Assignment submitted successfully!');
    }

    /**
     * Download assignment file
     */
    public function downloadFile(Assignment $assignment)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this course
        $studentCourse = $student->activeCourses()->where('course_id', $assignment->course_id)->first();
        
        if (!$studentCourse) {
            abort(403, 'You are not enrolled in this course.');
        }

        if (!$assignment->file_path) {
            return redirect()->back()->with('error', 'No file available for this assignment.');
        }

        $filePath = storage_path('app/public/' . $assignment->file_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return response()->download($filePath, $assignment->title . '_assignment.pdf');
    }

    /**
     * Download submission file
     */
    public function downloadSubmission(Assignment $assignment, Submission $submission)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if submission belongs to student
        if ($submission->student_id !== $student->id) {
            abort(403, 'Unauthorized access to submission.');
        }

        if (!$submission->file_path) {
            return redirect()->back()->with('error', 'No file available for this submission.');
        }

        $filePath = storage_path('app/public/' . $submission->file_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return response()->download($filePath, $assignment->title . '_submission.pdf');
    }
}

