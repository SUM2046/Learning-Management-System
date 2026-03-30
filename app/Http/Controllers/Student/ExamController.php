<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Exam;
use App\Models\ExamSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    /**
     * Display student's exams
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $courseIds = $student->activeCourses()->pluck('course_id');
        
        $exams = Exam::whereIn('course_id', $courseIds)
            ->where('status', 'published')
            ->with(['course', 'teacher'])
            ->orderBy('start_time')
            ->get();

        // Get student's submissions for these exams
        $submissions = ExamSubmission::where('student_id', $student->id)
            ->whereHas('exam', function($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds);
            })
            ->get()
            ->keyBy('exam_id');

        // Add submission data to exams
        $exams = $exams->map(function($exam) use ($submissions) {
            $submission = $submissions->get($exam->id);
            
            return [
                'exam' => $exam,
                'submission' => $submission,
                'is_submitted' => $submission ? true : false,
                'is_graded' => $submission && $submission->isGraded(),
                'can_take' => now() >= $exam->start_time && now() <= $exam->end_time && !$submission,
            ];
        });

        return view('student.exams.index', compact('exams'));
    }

    /**
     * Show exam details
     */
    public function show(Exam $exam)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this course
        $studentCourse = $student->activeCourses()->where('course_id', $exam->course_id)->first();
        
        if (!$studentCourse) {
            abort(403, 'You are not enrolled in this course.');
        }

        // Get student's submission for this exam
        $submission = ExamSubmission::where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->first();

        // Check if exam time is valid
        $canTakeExam = false;
        $timeStatus = '';
        
        if (now() < $exam->start_time) {
            $timeStatus = 'not_started';
        } elseif (now() > $exam->end_time) {
            $timeStatus = 'ended';
        } elseif ($submission) {
            $timeStatus = 'submitted';
        } else {
            $timeStatus = 'available';
            $canTakeExam = true;
        }

        return view('student.exams.show', compact('exam', 'submission', 'canTakeExam', 'timeStatus'));
    }

    /**
     * Submit exam
     */
    public function submit(Request $request, Exam $exam)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this course
        $studentCourse = $student->activeCourses()->where('course_id', $exam->course_id)->first();
        
        if (!$studentCourse) {
            abort(403, 'You are not enrolled in this course.');
        }

        // Check if exam is still open
        if (now() < $exam->start_time) {
            return redirect()->back()->with('error', 'Exam has not started yet.');
        }

        if (now() > $exam->end_time) {
            return redirect()->back()->with('error', 'Exam submission deadline has passed.');
        }

        // Check if student already submitted
        $existingSubmission = ExamSubmission::where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->first();

        if ($existingSubmission) {
            return redirect()->back()->with('error', 'You have already submitted this exam.');
        }

        $request->validate([
            'answers' => 'required|array',
        ]);

        // Calculate score (simplified - adjust based on your exam structure)
        $totalQuestions = count($request->answers);
        $correctAnswers = 0;
        
        // Simple scoring logic - adjust based on your requirements
        foreach ($request->answers as $questionId => $answer) {
            // Add your scoring logic here
            // For now, we'll just count answers
        }

        $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * $exam->max_points : 0;

        ExamSubmission::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'answers' => json_encode($request->answers),
            'score' => $score,
            'max_points' => $exam->max_points,
            'submitted_at' => now(),
            'status' => 'submitted',
        ]);

        return redirect()->route('student.exams.result', $exam)
            ->with('success', 'Exam submitted successfully!');
    }

    /**
     * Show exam result
     */
    public function result(Exam $exam)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this course
        $studentCourse = $student->activeCourses()->where('course_id', $exam->course_id)->first();
        
        if (!$studentCourse) {
            abort(403, 'You are not enrolled in this course.');
        }

        // Get student's submission for this exam
        $submission = ExamSubmission::where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->first();

        if (!$submission) {
            return redirect()->route('student.exams.show', $exam)
                ->with('error', 'You have not submitted this exam yet.');
        }

        return view('student.exams.result', compact('exam', 'submission'));
    }
}
