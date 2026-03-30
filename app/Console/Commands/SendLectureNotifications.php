<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\Student;
use App\Mail\LectureStartMail;
use App\Mail\LectureEndMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendLectureNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lectures:send-notifications {--type=both : Type of notification (start, end, both)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notifications for lecture start and end times';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        
        if ($type === 'start' || $type === 'both') {
            $this->sendStartNotifications();
        }
        
        if ($type === 'end' || $type === 'both') {
            $this->sendEndNotifications();
        }
        
        $this->info('Lecture notifications processed successfully!');
    }

    /**
     * Send lecture start notifications
     */
    private function sendStartNotifications()
    {
        $this->info('Checking for lectures starting soon...');
        
        $now = Carbon::now();
        $currentDay = $now->format('l'); // Monday, Tuesday, etc.
        $currentTime = $now->format('H:i:s');
        
        // Get lessons starting in the next 15 minutes
        $upcomingLessons = TimetableLesson::with([
            'timetable.batch.students.user',
            'course',
            'teacher.user',
            'slot'
        ])
        ->where('status', 'scheduled')
        ->whereHas('slot', function($query) use ($currentDay, $currentTime) {
            $next15Minutes = Carbon::now()->addMinutes(15)->format('H:i:s');
            
            $query->where('day_of_week', $currentDay)
                  ->whereTime('start_time', '>', $currentTime)
                  ->whereTime('start_time', '<=', $next15Minutes);
        })
        ->get();

        $this->info("Found {$upcomingLessons->count()} lessons starting soon");

        foreach ($upcomingLessons as $lesson) {
            $this->sendLessonStartEmails($lesson);
        }
        
        $this->info("Processed start notifications for {$upcomingLessons->count()} lessons");
    }

    /**
     * Send lecture end notifications
     */
    private function sendEndNotifications()
    {
        $this->info('Checking for lectures that just ended...');
        
        $now = Carbon::now();
        $currentDay = $now->format('l');
        $currentTime = $now->format('H:i:s');
        
        // Get lessons that just ended (within last 5 minutes)
        $endedLessons = TimetableLesson::with([
            'timetable.batch.students.user',
            'course',
            'teacher.user',
            'slot'
        ])
        ->where('status', 'ongoing')
        ->whereHas('slot', function($query) use ($currentDay, $currentTime) {
            $last5Minutes = Carbon::now()->subMinutes(5)->format('H:i:s');
            
            $query->where('day_of_week', $currentDay)
                  ->whereTime('end_time', '>=', $last5Minutes)
                  ->whereTime('end_time', '<=', $currentTime);
        })
        ->get();

        $this->info("Found {$endedLessons->count()} lessons that just ended");

        foreach ($endedLessons as $lesson) {
            $this->sendLessonEndEmails($lesson);
            
            // Update lesson status to completed
            $lesson->update([
                'status' => 'completed',
                'actual_end_time' => now()
            ]);
        }
        
        $this->info("Processed end notifications for {$endedLessons->count()} lessons");
    }

    /**
     * Send start notification emails to students
     */
    private function sendLessonStartEmails(TimetableLesson $lesson)
    {
        try {
            $students = $lesson->timetable->batch->students;
            $emailCount = 0;
            
            foreach ($students as $student) {
                if ($student->user && $student->user->email) {
                    // Check if email notifications are enabled (default to true if not set)
                    $emailEnabled = $student->user->email_notifications ?? true;
                    
                    if ($emailEnabled) {
                        try {
                            Mail::to($student->user->email)->send(new LectureStartMail($lesson));
                            $emailCount++;
                            $this->line("Sent start notification to: {$student->user->email}");
                        } catch (\Exception $e) {
                            $this->error("Failed to send start notification to {$student->user->email}: {$e->getMessage()}");
                        }
                    }
                }
            }
            
            $this->info("Sent {$emailCount} start notification emails for lesson: " . ($lesson->course->title ?? 'Unknown Course'));
        } catch (\Exception $e) {
            $this->error("Error processing start notifications for lesson: {$e->getMessage()}");
        }
    }

    /**
     * Send end notification emails to students
     */
    private function sendLessonEndEmails(TimetableLesson $lesson)
    {
        try {
            $students = $lesson->timetable->batch->students;
            $emailCount = 0;
            
            foreach ($students as $student) {
                if ($student->user && $student->user->email) {
                    // Check if email notifications are enabled (default to true if not set)
                    $emailEnabled = $student->user->email_notifications ?? true;
                    
                    if ($emailEnabled) {
                        try {
                            Mail::to($student->user->email)->send(new LectureEndMail($lesson));
                            $emailCount++;
                            $this->line("Sent end notification to: {$student->user->email}");
                        } catch (\Exception $e) {
                            $this->error("Failed to send end notification to {$student->user->email}: {$e->getMessage()}");
                        }
                    }
                }
            }
            
            $this->info("Sent {$emailCount} end notification emails for lesson: " . ($lesson->course->title ?? 'Unknown Course'));
        } catch (\Exception $e) {
            $this->error("Error processing end notifications for lesson: {$e->getMessage()}");
        }
    }
}