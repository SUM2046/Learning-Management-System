<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\User;
use App\Mail\PaymentReceiptMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestPaymentApprovalEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:test-approval-email {email} {--payment-id= : Specific payment ID to test}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test payment approval email by sending to a specific email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $paymentId = $this->option('payment-id');
        
        // Get a sample payment for testing
        if ($paymentId) {
            $payment = Payment::with(['student.user', 'enrollment.degree', 'studentCourse.course'])
                ->find($paymentId);
        } else {
            $payment = Payment::with(['student.user', 'enrollment.degree', 'studentCourse.course'])
                ->where('status', 'completed')
                ->first();
        }
        
        if (!$payment) {
            $this->error('No payments found in the database. Please create some payments first.');
            return;
        }
        
        try {
            Mail::to($email)->send(new PaymentReceiptMail($payment));
            $this->info("Payment approval email sent to: {$email}");
            $this->info("Payment ID: {$payment->payment_id}");
            $this->info("Student: {$payment->student->user->name}");
            $this->info("Amount: $" . number_format($payment->total_amount, 2));
            $this->info('Email sent successfully! Check your inbox.');
            
        } catch (\Exception $e) {
            $this->error("Failed to send email: {$e->getMessage()}");
            $this->error("Make sure your mail configuration is correct in .env file");
        }
    }
}


