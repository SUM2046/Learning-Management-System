<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\User;
use App\Mail\LectureCancelledMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestLectureCancellationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lectures:test-cancellation-email {email} {--lesson-id= : Specific lesson ID to test}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test lecture cancellation email by sending to a specific email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $lessonId = $this->option('lesson-id');
        
        // Get a sample lesson for testing
        if ($lessonId) {
            $lesson = TimetableLesson::with([
                'timetable.batch.students.user',
                'course',
                'teacher.user',
                'slot'
            ])->find($lessonId);
        } else {
            $lesson = TimetableLesson::with([
                'timetable.batch.students.user',
                'course',
                'teacher.user',
                'slot'
            ])->where('delivery_mode', 'physical')->first();
        }
        
        if (!$lesson) {
            $this->error('No physical lessons found in the database. Please create some lessons first.');
            return;
        }
        
        $this->info("Testing cancellation email for lesson: " . ($lesson->course->title ?? 'Unknown Course'));
        $this->info("Delivery mode: " . ($lesson->delivery_mode ?? 'Not set'));
        $this->info("Teacher: " . ($lesson->teacher->user->name ?? 'Unknown Teacher'));
        
        try {
            Mail::to($email)->send(new LectureCancelledMail($lesson, 'Test cancellation reason - this is a test email'));
            $this->info("Lecture cancellation email sent to: {$email}");
            $this->info('Email sent successfully! Check your inbox.');
            
        } catch (\Exception $e) {
            $this->error("Failed to send email: {$e->getMessage()}");
            $this->error("Make sure your mail configuration is correct in .env file");
        }
    }
}


