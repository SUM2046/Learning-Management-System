<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'student_id',
        'enrollment_id',
        'student_course_id',
        'payment_type',
        'payment_method',
        'amount',
        'discount_amount',
        'late_fee',
        'total_amount',
        'status',
        'payment_date',
        'due_date',
        'reference_number',
        'transaction_id',
        'description',
        'notes',
        'receipt_path',
        'processed_by',
        'slip_path',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'late_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_date' => 'date',
        'due_date' => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            if (empty($payment->payment_id)) {
                $payment->payment_id = static::generatePaymentId();
            }
        });
    }

    /**
     * Get the student that owns the payment
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the enrollment that owns the payment
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class, 'enrollment_id');
    }

    /**
     * Get the student course that owns the payment
     */
    public function studentCourse(): BelongsTo
    {
        return $this->belongsTo(StudentCourse::class, 'student_course_id');
    }

    /**
     * Get the user who processed the payment
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Get the user who approved the payment
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Generate unique payment ID
     */
    public static function generatePaymentId()
    {
        $year = date('Y');
        $lastPayment = static::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $lastPayment ? 
            (int)substr($lastPayment->payment_id, -3) + 1 : 1;

        return 'PAY-' . $year . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get payment status badge color
     */
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'completed' => 'success',
            'failed' => 'danger',
            'refunded' => 'info',
            'cancelled' => 'secondary',
            default => 'secondary'
        };
    }

    /**
     * Get payment method badge color
     */
    public function getMethodBadgeColorAttribute()
    {
        return match($this->payment_method) {
            'cash' => 'success',
            'bank_transfer' => 'primary',
            'credit_card' => 'info',
            'debit_card' => 'info',
            'online' => 'warning',
            'check' => 'secondary',
            'other' => 'dark',
            default => 'secondary'
        };
    }

    /**
     * Check if payment is overdue
     */
    public function isOverdue()
    {
        return $this->due_date && $this->due_date < now() && $this->status !== 'completed';
    }

    /**
     * Calculate days overdue
     */
    public function getDaysOverdueAttribute()
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        return round(now()->diffInDays($this->due_date));
    }

    /**
     * Scope for completed payments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for overdue payments
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->where('status', '!=', 'completed');
    }

    /**
     * Scope for payments by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * Scope for payments by student
     */
    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope for payments by enrollment
     */
    public function scopeByEnrollment($query, $enrollmentId)
    {
        return $query->where('enrollment_id', $enrollmentId);
    }

    /**
     * Scope for payments pending approval
     */
    public function scopePendingApproval($query)
    {
        return $query->where('status', 'pending_approval');
    }

    /**
     * Approve payment slip
     */
    public function approveSlip($approvedBy, $notes = null)
    {
        $this->update([
            'status' => 'completed',
            'payment_date' => now(),
            'approved_by' => $approvedBy,
            'approved_at' => now(),
            'notes' => $notes,
        ]);

        // Update enrollment or course payment amounts
        $this->updatePaymentAmounts();
        
        // Generate and send receipt
        $this->generateAndSendReceipt();
    }

    /**
     * Reject payment slip
     */
    public function rejectSlip($rejectedBy, $reason)
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $rejectedBy,
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    /**
     * Update payment amounts in related models
     */
    private function updatePaymentAmounts()
    {
        if ($this->enrollment_id) {
            $enrollment = StudentEnrollment::find($this->enrollment_id);
            if ($enrollment) {
                $enrollment->update([
                    'paid_amount' => $enrollment->paid_amount + $this->amount,
                    'remaining_amount' => max(0, $enrollment->remaining_amount - $this->amount),
                ]);
            }
        }

        if ($this->student_course_id) {
            $studentCourse = StudentCourse::find($this->student_course_id);
            if ($studentCourse) {
                $studentCourse->update([
                    'paid_amount' => $studentCourse->paid_amount + $this->amount,
                    'remaining_amount' => max(0, $studentCourse->remaining_amount - $this->amount),
                ]);
            }
        }
    }

    /**
     * Check if payment has slip uploaded
     */
    public function hasSlip()
    {
        return !is_null($this->slip_path);
    }

    /**
     * Check if payment is pending approval
     */
    public function isPendingApproval()
    {
        return $this->status === 'pending_approval';
    }

    /**
     * Generate and send payment receipt
     */
    public function generateAndSendReceipt()
    {
        try {
            // Generate receipt PDF
            $this->generateReceiptPDF();
            
            // Send receipt email
            \Mail::to($this->student->user->email)->send(new \App\Mail\PaymentReceiptMail($this));
            
        } catch (\Exception $e) {
            \Log::error('Failed to generate/send receipt for payment ' . $this->payment_id . ': ' . $e->getMessage());
        }
    }

    /**
     * Generate receipt PDF
     */
    private function generateReceiptPDF()
    {
        // This would typically use a PDF library like DomPDF or similar
        // For now, we'll just mark that a receipt should be generated
        // In a real implementation, you would generate the PDF and store it
        
        $receiptPath = 'receipts/receipt_' . $this->payment_id . '_' . time() . '.pdf';
        
        // Update the payment with receipt path
        $this->update(['receipt_path' => $receiptPath]);
    }
}