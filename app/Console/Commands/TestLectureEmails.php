<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\User;
use App\Mail\LectureStartMail;
use App\Mail\LectureEndMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestLectureEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lectures:test-emails {email} {--type=start : Type of email (start, end)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test lecture email notifications by sending to a specific email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $type = $this->option('type');
        
        // Get a sample lesson for testing
        $lesson = TimetableLesson::with([
            'timetable.batch.students.user',
            'course',
            'teacher.user',
            'slot'
        ])->first();
        
        if (!$lesson) {
            $this->error('No lessons found in the database. Please create some lessons first.');
            return;
        }
        
        try {
            if ($type === 'start') {
                Mail::to($email)->send(new LectureStartMail($lesson));
                $this->info("Lecture start email sent to: {$email}");
            } elseif ($type === 'end') {
                Mail::to($email)->send(new LectureEndMail($lesson));
                $this->info("Lecture end email sent to: {$email}");
            } else {
                $this->error('Invalid type. Use "start" or "end"');
                return;
            }
            
            $this->info('Email sent successfully! Check your inbox.');
            
        } catch (\Exception $e) {
            $this->error("Failed to send email: {$e->getMessage()}");
            $this->error("Make sure your mail configuration is correct in .env file");
        }
    }
}


