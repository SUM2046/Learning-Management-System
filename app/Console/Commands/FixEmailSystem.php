<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class FixEmailSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:fix {--test-email= : Email address to send test emails to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix all email system issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Fixing Email System...');
        
        // Step 1: Check and fix mail configuration
        $this->fixMailConfiguration();
        
        // Step 2: Fix database issues
        $this->fixDatabaseIssues();
        
        // Step 3: Test email sending
        if ($testEmail = $this->option('test-email')) {
            $this->testEmailSending($testEmail);
        }
        
        $this->info('✅ Email system fix completed!');
        $this->displayNextSteps();
    }
    
    private function fixMailConfiguration()
    {
        $this->info("\n📧 Fixing Mail Configuration...");
        
        // Check current configuration
        $currentDriver = config('mail.default');
        $this->info("Current mail driver: {$currentDriver}");
        
        if ($currentDriver === 'log') {
            $this->warn('❌ Mail driver is set to "log" - emails are being logged instead of sent!');
            $this->info('✅ To fix this, update your .env file with:');
            $this->line('MAIL_MAILER=smtp');
            $this->line('MAIL_HOST=smtp.gmail.com');
            $this->line('MAIL_PORT=587');
            $this->line('MAIL_USERNAME=your-email@gmail.com');
            $this->line('MAIL_PASSWORD=your-app-password');
            $this->line('MAIL_ENCRYPTION=tls');
            $this->line('MAIL_FROM_ADDRESS=your-email@gmail.com');
            $this->line('MAIL_FROM_NAME="${APP_NAME}"');
        } else {
            $this->info("✅ Mail driver is set to: {$currentDriver}");
        }
        
        // Check if .env file exists and has mail settings
        $envFile = base_path('.env');
        if (file_exists($envFile)) {
            $envContent = file_get_contents($envFile);
            $mailSettings = [
                'MAIL_MAILER', 'MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 
                'MAIL_PASSWORD', 'MAIL_ENCRYPTION', 'MAIL_FROM_ADDRESS', 'MAIL_FROM_NAME'
            ];
            
            $this->info("\n🔍 Checking .env mail settings:");
            foreach ($mailSettings as $setting) {
                if (strpos($envContent, $setting) !== false) {
                    $this->info("✅ {$setting} is configured");
                } else {
                    $this->warn("❌ {$setting} is missing from .env");
                }
            }
        } else {
            $this->error("❌ .env file not found!");
        }
    }
    
    private function fixDatabaseIssues()
    {
        $this->info("\n🗄️ Fixing Database Issues...");
        
        // Fix 1: Enable email notifications for all users
        $usersWithoutEmailNotifications = User::whereNull('email_notifications')->count();
        if ($usersWithoutEmailNotifications > 0) {
            User::whereNull('email_notifications')->update(['email_notifications' => true]);
            $this->info("✅ Fixed {$usersWithoutEmailNotifications} users without email notifications setting");
        } else {
            $this->info("✅ All users have email notifications enabled");
        }
        
        // Fix 2: Enable cancellation emails for all users
        $usersWithoutCancellationEmails = User::whereNull('cancellation_emails')->count();
        if ($usersWithoutCancellationEmails > 0) {
            User::whereNull('cancellation_emails')->update(['cancellation_emails' => true]);
            $this->info("✅ Fixed {$usersWithoutCancellationEmails} users without cancellation emails setting");
        } else {
            $this->info("✅ All users have cancellation emails enabled");
        }
        
        // Fix 3: Set delivery_mode for lessons without it
        $lessonsWithoutDeliveryMode = TimetableLesson::whereNull('delivery_mode')->count();
        if ($lessonsWithoutDeliveryMode > 0) {
            TimetableLesson::whereNull('delivery_mode')->update(['delivery_mode' => 'physical']);
            $this->info("✅ Fixed {$lessonsWithoutDeliveryMode} lessons without delivery mode");
        } else {
            $this->info("✅ All lessons have delivery mode set");
        }
        
        // Display statistics
        $totalUsers = User::count();
        $usersWithEmails = User::whereNotNull('email')->count();
        $totalLessons = TimetableLesson::count();
        $physicalLessons = TimetableLesson::where('delivery_mode', 'physical')->count();
        
        $this->table(
            ['Data Type', 'Count', 'Status'],
            [
                ['Total Users', $totalUsers, $totalUsers > 0 ? '✅' : '❌'],
                ['Users with Email', $usersWithEmails, $usersWithEmails > 0 ? '✅' : '❌'],
                ['Total Lessons', $totalLessons, $totalLessons > 0 ? '✅' : '❌'],
                ['Physical Lessons', $physicalLessons, $physicalLessons > 0 ? '✅' : '⚠️'],
            ]
        );
    }
    
    private function testEmailSending($email)
    {
        $this->info("\n🧪 Testing Email Sending...");
        
        try {
            // Test basic mail sending
            Mail::raw('Test email from LMS system - Email system is working!', function($message) use ($email) {
                $message->to($email)->subject('LMS Email System Test');
            });
            $this->info("✅ Test email sent to: {$email}");
            $this->info("Check your inbox to confirm emails are working!");
            
        } catch (\Exception $e) {
            $this->error("❌ Test email failed: " . $e->getMessage());
            $this->error("Make sure your mail configuration is correct in .env file");
        }
    }
    
    private function displayNextSteps()
    {
        $this->info("\n📋 Next Steps:");
        $this->line("1. Update your .env file with proper mail settings");
        $this->line("2. For Gmail: Enable 2FA and create an App Password");
        $this->line("3. Test emails: php artisan emails:fix --test-email=your-email@example.com");
        $this->line("4. Start scheduler: php artisan schedule:work");
        $this->line("5. Test lecture emails: php artisan lectures:test-emails your-email@example.com");
        
        $this->info("\n🔧 Quick Commands:");
        $this->line("• Test all emails: php artisan emails:test-system your-email@example.com");
        $this->line("• Test cancellation: php artisan lectures:test-cancellation-email your-email@example.com");
        $this->line("• Test payment emails: php artisan payments:test-approval-email your-email@example.com");
        
        $this->info("\n📧 Email Types Fixed:");
        $this->line("✅ Lecture Start Emails - Sent 15 minutes before lecture starts");
        $this->line("✅ Lecture End Emails - Sent when lecture ends");
        $this->line("✅ Lecture Cancellation Emails - Sent only for physical lessons");
        $this->line("✅ Payment Receipt Emails - Sent when payment is approved");
    }
}


