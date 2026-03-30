<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\User;
use App\Mail\LectureStartMail;
use App\Mail\LectureEndMail;
use App\Mail\LectureCancelledMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class DebugEmailSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:debug {email} {--type=all : Type of email to test (all, start, end, cancelled)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Debug and test the email system with detailed output';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $type = $this->option('type');
        
        $this->info("🔍 Debugging email system for: {$email}");
        $this->info("📧 Email type: {$type}");
        
        // Check mail configuration
        $this->checkMailConfiguration();
        
        // Check database data
        $this->checkDatabaseData();
        
        // Test specific email types
        if ($type === 'all' || $type === 'start') {
            $this->testLectureStartEmail($email);
        }
        
        if ($type === 'all' || $type === 'end') {
            $this->testLectureEndEmail($email);
        }
        
        if ($type === 'all' || $type === 'cancelled') {
            $this->testLectureCancelledEmail($email);
        }
        
        $this->info('✅ Email system debug completed!');
    }
    
    private function checkMailConfiguration()
    {
        $this->info("\n=== 📧 Mail Configuration Check ===");
        
        $config = config('mail');
        $this->table(
            ['Setting', 'Value', 'Status'],
            [
                ['Driver', $config['default'], $this->getStatusIcon($config['default'] !== 'log')],
                ['Host', $config['mailers'][$config['default']]['host'] ?? 'N/A', $this->getStatusIcon(isset($config['mailers'][$config['default']]['host']))],
                ['Port', $config['mailers'][$config['default']]['port'] ?? 'N/A', $this->getStatusIcon(isset($config['mailers'][$config['default']]['port']))],
                ['Encryption', $config['mailers'][$config['default']]['encryption'] ?? 'N/A', $this->getStatusIcon(isset($config['mailers'][$config['default']]['encryption']))],
                ['From Address', $config['from']['address'] ?? 'N/A', $this->getStatusIcon($config['from']['address'] !== 'hello@example.com')],
                ['From Name', $config['from']['name'] ?? 'N/A', $this->getStatusIcon($config['from']['name'] !== 'Example')],
            ]
        );
        
        // Check environment variables
        $this->info("\n=== 🔧 Environment Variables ===");
        $envVars = [
            'MAIL_MAILER' => env('MAIL_MAILER'),
            'MAIL_HOST' => env('MAIL_HOST'),
            'MAIL_PORT' => env('MAIL_PORT'),
            'MAIL_USERNAME' => env('MAIL_USERNAME'),
            'MAIL_PASSWORD' => env('MAIL_PASSWORD'),
            'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION'),
            'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS'),
            'MAIL_FROM_NAME' => env('MAIL_FROM_NAME'),
        ];
        
        foreach ($envVars as $key => $value) {
            $status = $value ? '✅' : '❌';
            $displayValue = $key === 'MAIL_PASSWORD' ? (empty($value) ? 'Not set' : '***hidden***') : ($value ?: 'Not set');
            $this->line("{$status} {$key}: {$displayValue}");
        }
    }
    
    private function checkDatabaseData()
    {
        $this->info("\n=== 🗄️ Database Data Check ===");
        
        // Check for lessons
        $lessonCount = TimetableLesson::count();
        $this->line("📚 Total TimetableLessons: {$lessonCount}");
        
        if ($lessonCount > 0) {
            $lesson = TimetableLesson::with(['course', 'teacher.user', 'slot', 'timetable.batch.students.user'])->first();
            
            $this->line("📖 Sample Lesson Details:");
            $this->line("   - ID: {$lesson->id}");
            $this->line("   - Course: " . ($lesson->course->title ?? 'N/A'));
            $this->line("   - Teacher: " . ($lesson->teacher->user->name ?? 'N/A'));
            $this->line("   - Status: {$lesson->status}");
            $this->line("   - Students Count: " . ($lesson->timetable->batch->students->count() ?? 0));
            
            // Check student emails
            $studentsWithEmails = $lesson->timetable->batch->students->filter(function($student) {
                return $student->user && $student->user->email;
            });
            $this->line("   - Students with emails: {$studentsWithEmails->count()}");
        } else {
            $this->warn("⚠️ No lessons found in database!");
        }
        
        // Check for users
        $userCount = User::count();
        $this->line("👥 Total Users: {$userCount}");
    }
    
    private function testLectureStartEmail($email)
    {
        $this->info("\n=== 🚀 Testing Lecture Start Email ===");
        
        try {
            $lesson = TimetableLesson::with([
                'timetable.batch.students.user',
                'course',
                'teacher.user',
                'slot'
            ])->first();
            
            if (!$lesson) {
                $this->error('❌ No lessons found. Please create some lessons first.');
                return;
            }
            
            $this->line("📧 Sending lecture start email to: {$email}");
            $this->line("📚 Using lesson: " . ($lesson->course->title ?? 'Unknown Course'));
            
            Mail::to($email)->send(new LectureStartMail($lesson));
            $this->info('✅ Lecture start email sent successfully!');
            
        } catch (\Exception $e) {
            $this->error('❌ Lecture start email failed: ' . $e->getMessage());
            $this->error('📍 File: ' . $e->getFile() . ':' . $e->getLine());
            Log::error('Lecture start email test failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
    private function testLectureEndEmail($email)
    {
        $this->info("\n=== 🏁 Testing Lecture End Email ===");
        
        try {
            $lesson = TimetableLesson::with([
                'timetable.batch.students.user',
                'course',
                'teacher.user',
                'slot'
            ])->first();
            
            if (!$lesson) {
                $this->error('❌ No lessons found. Please create some lessons first.');
                return;
            }
            
            $this->line("📧 Sending lecture end email to: {$email}");
            $this->line("📚 Using lesson: " . ($lesson->course->title ?? 'Unknown Course'));
            
            Mail::to($email)->send(new LectureEndMail($lesson));
            $this->info('✅ Lecture end email sent successfully!');
            
        } catch (\Exception $e) {
            $this->error('❌ Lecture end email failed: ' . $e->getMessage());
            $this->error('📍 File: ' . $e->getFile() . ':' . $e->getLine());
            Log::error('Lecture end email test failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
    private function testLectureCancelledEmail($email)
    {
        $this->info("\n=== ❌ Testing Lecture Cancelled Email ===");
        
        try {
            $lesson = TimetableLesson::with([
                'timetable.batch.students.user',
                'course',
                'teacher.user',
                'slot'
            ])->first();
            
            if (!$lesson) {
                $this->error('❌ No lessons found. Please create some lessons first.');
                return;
            }
            
            $this->line("📧 Sending lecture cancelled email to: {$email}");
            $this->line("📚 Using lesson: " . ($lesson->course->title ?? 'Unknown Course'));
            
            Mail::to($email)->send(new LectureCancelledMail($lesson, 'Test cancellation reason'));
            $this->info('✅ Lecture cancelled email sent successfully!');
            
        } catch (\Exception $e) {
            $this->error('❌ Lecture cancelled email failed: ' . $e->getMessage());
            $this->error('📍 File: ' . $e->getFile() . ':' . $e->getLine());
            Log::error('Lecture cancelled email test failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
    private function getStatusIcon($condition)
    {
        return $condition ? '✅' : '❌';
    }
}