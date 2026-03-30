<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Console\Command;

class TestPaymentApprovalWorkflow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:test-approval-workflow';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the payment approval workflow by creating a test payment';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if there are any pending payments
        $pendingCount = Payment::where('status', 'pending')->count();
        
        if ($pendingCount > 0) {
            $this->info("Found {$pendingCount} pending payments ready for approval.");
            $this->info("You can test the approval workflow at: /admin/payments/pending-approvals");
            
            // Show pending payments
            $pendingPayments = Payment::where('status', 'pending')
                ->with(['student.user'])
                ->limit(5)
                ->get();
                
            $this->table(
                ['Payment ID', 'Student', 'Amount', 'Method', 'Created'],
                $pendingPayments->map(function($payment) {
                    return [
                        $payment->payment_id,
                        $payment->student->user->name ?? 'N/A',
                        '$' . number_format($payment->total_amount, 2),
                        ucfirst(str_replace('_', ' ', $payment->payment_method)),
                        $payment->created_at->format('M j, Y g:i A')
                    ];
                })
            );
        } else {
            $this->warn('No pending payments found.');
            $this->info('To test the approval workflow:');
            $this->info('1. Create a payment with status "pending"');
            $this->info('2. Visit /admin/payments/pending-approvals');
            $this->info('3. Test the approve/reject buttons');
        }
        
        // Check if routes are working
        $this->info("\nChecking routes...");
        $routes = [
            'admin.payments.pending-approvals' => '/admin/payments/pending-approvals',
            'admin.payments.approve-slip' => '/admin/payments/{payment}/approve-slip',
            'admin.payments.reject-slip' => '/admin/payments/{payment}/reject-slip',
        ];
        
        foreach ($routes as $name => $path) {
            if (\Route::has($name)) {
                $this->info("✅ Route '{$name}' exists: {$path}");
            } else {
                $this->error("❌ Route '{$name}' not found");
            }
        }
    }
}


