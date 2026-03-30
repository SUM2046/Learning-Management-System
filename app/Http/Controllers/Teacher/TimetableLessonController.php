<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TimetableLesson;
use App\Models\TimetableAttendance;
use App\Models\StudentEnrollment;
use App\Mail\LectureCancelledMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class TimetableLessonController extends Controller
{
    /**
     * Start a timetable lesson
     */
    public function start(TimetableLesson $timetableLesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this lesson
        if ($timetableLesson->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to start this lesson.');
        }

        // Check if lesson can be started
        if ($timetableLesson->status !== 'scheduled') {
            return redirect()->back()
                ->with('error', 'Lesson cannot be started. Current status: ' . $timetableLesson->status);
        }

        $timetableLesson->update([
            'status' => 'ongoing',
            'actual_start_time' => now(),
        ]);

        // Create attendance records for all students in the batch
        $this->createAttendanceRecords($timetableLesson);

        return redirect()->back()
            ->with('success', 'Lesson started successfully.');
    }

    /**
     * End a timetable lesson
     */
    public function end(TimetableLesson $timetableLesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this lesson
        if ($timetableLesson->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to end this lesson.');
        }

        // Check if lesson can be ended
        if ($timetableLesson->status !== 'ongoing') {
            return redirect()->back()
                ->with('error', 'Lesson cannot be ended. Current status: ' . $timetableLesson->status);
        }

        $timetableLesson->update([
            'status' => 'completed',
            'actual_end_time' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Lesson ended successfully.');
    }

    /**
     * Mark a timetable lesson as complete (for non-lecture types)
     */
    public function complete(TimetableLesson $timetableLesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this lesson
        if ($timetableLesson->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to complete this lesson.');
        }

        // Check if lesson can be completed
        if (!in_array($timetableLesson->status, ['scheduled', 'ongoing'])) {
            return redirect()->back()
                ->with('error', 'Lesson cannot be completed. Current status: ' . $timetableLesson->status);
        }

        $timetableLesson->update([
            'status' => 'completed',
            'actual_start_time' => $timetableLesson->actual_start_time ?? now(),
            'actual_end_time' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Lesson marked as completed successfully.');
    }

    /**
     * Cancel a timetable lesson with email notifications
     */
    public function cancel(Request $request, TimetableLesson $timetableLesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this lesson
        if ($timetableLesson->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to cancel this lesson.');
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $timetableLesson->update([
            'status' => 'cancelled',
            'reschedule_reason' => $request->reason,
        ]);

        // Only send email notifications for physical lessons, not online lessons
        if ($timetableLesson->delivery_mode === 'physical') {
            $this->sendCancellationEmails($timetableLesson, $request->reason);
            $message = 'Lesson cancelled successfully. Email notifications sent to students.';
        } else {
            $message = 'Online lesson cancelled successfully. No email notifications sent.';
        }

        return redirect()->back()
            ->with('success', $message);
    }

    /**
     * Show timetable lesson details
     */
    public function show(TimetableLesson $timetableLesson)
    {
        $teacher = Auth::user()->teacher;
        
        // Check if teacher owns this lesson
        if ($timetableLesson->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this lesson.');
        }

        $timetableLesson->load([
            'slot',
            'course',
            'lesson',
            'timetable.batch',
            'attendances.student.user'
        ]);

        // Get all students in the batch for attendance
        $batchStudents = StudentEnrollment::where('batch_id', $timetableLesson->timetable->batch_id)
            ->where('status', 'active')
            ->with('student.user')
            ->get();

        return view('teacher.timetable-lessons.show', compact('timetableLesson', 'batchStudents'));
    }

    /**
     * Send cancellation emails to students
     */
    private function sendCancellationEmails(TimetableLesson $timetableLesson, $reason)
    {
        try {
            // Get all students enrolled in the batch
            $students = StudentEnrollment::where('batch_id', $timetableLesson->timetable->batch_id)
                ->where('status', 'active')
                ->with('student.user')
                ->get();

            $emailCount = 0;
            foreach ($students as $enrollment) {
                if ($enrollment->student->user->email) {
                    // Check if user wants cancellation emails (default to true if not set)
                    $cancellationEmailsEnabled = $enrollment->student->user->cancellation_emails ?? true;
                    
                    if ($cancellationEmailsEnabled) {
                        Mail::to($enrollment->student->user->email)
                            ->send(new LectureCancelledMail($timetableLesson, $reason));
                        $emailCount++;
                    }
                }
            }
            
            \Log::info("Sent {$emailCount} cancellation emails for lesson: " . ($timetableLesson->course->title ?? 'Unknown Course'));
        } catch (\Exception $e) {
            // Log the error but don't fail the cancellation
            \Log::error('Failed to send cancellation emails: ' . $e->getMessage());
        }
    }

    /**
     * Create attendance records for all students in the batch
     */
    private function createAttendanceRecords(TimetableLesson $timetableLesson)
    {
        $batchStudents = StudentEnrollment::where('batch_id', $timetableLesson->timetable->batch_id)
            ->where('status', 'active')
            ->pluck('student_id');

        foreach ($batchStudents as $studentId) {
            TimetableAttendance::firstOrCreate([
                'timetable_lesson_id' => $timetableLesson->id,
                'student_id' => $studentId,
            ], [
                'status' => 'absent', // Default to absent, teacher will mark present
                'marked_at' => null,
            ]);
        }
    }
}

