<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestEmailSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:test-system {email} {--type=all : Type of email to test (all, lecture-start, lecture-end, lecture-cancelled, payment-receipt)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the entire email system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $type = $this->option('type');
        
        $this->info("Testing email system for: {$email}");
        $this->info("Email type: {$type}");
        
        // Test basic mail configuration
        $this->testMailConfiguration();
        
        // Test specific email types
        if ($type === 'all' || $type === 'lecture-start') {
            $this->testLectureStartEmail($email);
        }
        
        if ($type === 'all' || $type === 'lecture-end') {
            $this->testLectureEndEmail($email);
        }
        
        if ($type === 'all' || $type === 'lecture-cancelled') {
            $this->testLectureCancelledEmail($email);
        }
        
        if ($type === 'all' || $type === 'payment-receipt') {
            $this->testPaymentReceiptEmail($email);
        }
        
        $this->info('Email system test completed!');
    }
    
    private function testMailConfiguration()
    {
        $this->info("\n=== Testing Mail Configuration ===");
        
        $config = config('mail');
        $this->table(
            ['Setting', 'Value'],
            [
                ['Driver', $config['default']],
                ['Host', $config['mailers'][$config['default']]['host'] ?? 'N/A'],
                ['Port', $config['mailers'][$config['default']]['port'] ?? 'N/A'],
                ['Encryption', $config['mailers'][$config['default']]['encryption'] ?? 'N/A'],
                ['From Address', $config['from']['address'] ?? 'N/A'],
                ['From Name', $config['from']['name'] ?? 'N/A'],
            ]
        );
        
        // Test basic mail sending
        try {
            Mail::raw('Test email from LMS system', function($message) {
                $message->to('test@example.com')->subject('LMS Email Test');
            });
            $this->info('✅ Basic mail configuration is working');
        } catch (\Exception $e) {
            $this->error('❌ Basic mail configuration failed: ' . $e->getMessage());
        }
    }
    
    private function testLectureStartEmail($email)
    {
        $this->info("\n=== Testing Lecture Start Email ===");
        
        try {
            // Get a sample lesson
            $lesson = \App\Models\TimetableLesson::with([
                'timetable.batch.students.user',
                'course',
                'teacher.user',
                'slot'
            ])->first();
            
            if (!$lesson) {
                $this->warn('No lessons found. Creating a test lesson...');
                $lesson = $this->createTestLesson();
            }
            
            Mail::to($email)->send(new \App\Mail\LectureStartMail($lesson));
            $this->info('✅ Lecture start email sent successfully');
            
        } catch (\Exception $e) {
            $this->error('❌ Lecture start email failed: ' . $e->getMessage());
            Log::error('Lecture start email test failed: ' . $e->getMessage());
        }
    }
    
    private function testLectureEndEmail($email)
    {
        $this->info("\n=== Testing Lecture End Email ===");
        
        try {
            // Get a sample lesson
            $lesson = \App\Models\TimetableLesson::with([
                'timetable.batch.students.user',
                'course',
                'teacher.user',
                'slot'
            ])->first();
            
            if (!$lesson) {
                $this->warn('No lessons found. Creating a test lesson...');
                $lesson = $this->createTestLesson();
            }
            
            Mail::to($email)->send(new \App\Mail\LectureEndMail($lesson));
            $this->info('✅ Lecture end email sent successfully');
            
        } catch (\Exception $e) {
            $this->error('❌ Lecture end email failed: ' . $e->getMessage());
            Log::error('Lecture end email test failed: ' . $e->getMessage());
        }
    }
    
    private function testLectureCancelledEmail($email)
    {
        $this->info("\n=== Testing Lecture Cancelled Email ===");
        
        try {
            // Get a sample lesson
            $lesson = \App\Models\TimetableLesson::with([
                'timetable.batch.students.user',
                'course',
                'teacher.user',
                'slot'
            ])->first();
            
            if (!$lesson) {
                $this->warn('No lessons found. Creating a test lesson...');
                $lesson = $this->createTestLesson();
            }
            
            Mail::to($email)->send(new \App\Mail\LectureCancelledMail($lesson, 'Test cancellation reason'));
            $this->info('✅ Lecture cancelled email sent successfully');
            
        } catch (\Exception $e) {
            $this->error('❌ Lecture cancelled email failed: ' . $e->getMessage());
            Log::error('Lecture cancelled email test failed: ' . $e->getMessage());
        }
    }
    
    private function testPaymentReceiptEmail($email)
    {
        $this->info("\n=== Testing Payment Receipt Email ===");
        
        try {
            // Get a sample payment
            $payment = \App\Models\Payment::with(['student.user', 'enrollment.degree', 'studentCourse.course'])->first();
            
            if (!$payment) {
                $this->warn('No payments found. Creating a test payment...');
                $payment = $this->createTestPayment();
            }
            
            Mail::to($email)->send(new \App\Mail\PaymentReceiptMail($payment));
            $this->info('✅ Payment receipt email sent successfully');
            
        } catch (\Exception $e) {
            $this->error('❌ Payment receipt email failed: ' . $e->getMessage());
            Log::error('Payment receipt email test failed: ' . $e->getMessage());
        }
    }
    
    private function createTestLesson()
    {
        // Create a minimal test lesson for email testing
        $course = \App\Models\Course::first();
        $teacher = \App\Models\Teacher::first();
        $timetable = \App\Models\Timetable::first();
        
        if (!$course || !$teacher || !$timetable) {
            throw new \Exception('Required data not found. Please create courses, teachers, and timetables first.');
        }
        
        return (object) [
            'id' => 999,
            'course' => $course,
            'teacher' => $teacher,
            'timetable' => $timetable,
            'slot' => (object) [
                'start_time' => '09:00:00',
                'end_time' => '10:00:00',
                'day_of_week' => 'Monday'
            ],
            'status' => 'scheduled',
            'lesson_type' => 'lecture',
            'delivery_mode' => 'physical',
            'room' => 'Room 101',
            'created_at' => now(),
            'updated_at' => now()
        ];
    }
    
    private function createTestPayment()
    {
        // Create a minimal test payment for email testing
        $student = \App\Models\Student::first();
        
        if (!$student) {
            throw new \Exception('No students found. Please create students first.');
        }
        
        return (object) [
            'id' => 999,
            'payment_id' => 'TEST-' . time(),
            'student' => $student,
            'amount' => 100.00,
            'total_amount' => 100.00,
            'payment_method' => 'bank_transfer',
            'payment_type' => 'tuition_fee',
            'status' => 'completed',
            'payment_date' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }
}


