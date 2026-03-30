<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Installment extends Model
{
    protected $fillable = [
        'student_enrollment_id',
        'installment_plan_id',
        'installment_number',
        'amount',
        'due_date',
        'paid_date',
        'paid_amount',
        'late_fee',
        'status',
        'notes'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'late_fee' => 'decimal:2',
        'due_date' => 'date',
        'paid_date' => 'date'
    ];

    public function studentEnrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    public function installmentPlan(): BelongsTo
    {
        return $this->belongsTo(InstallmentPlan::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date < now() && $this->status !== 'paid';
    }

    public function getDaysOverdueAttribute(): int
    {
        if (!$this->is_overdue) {
            return 0;
        }
        return round(now()->diffInDays($this->due_date));
    }

    public function getTotalAmountAttribute(): float
    {
        return $this->amount + $this->late_fee;
    }

    public function getRemainingAmountAttribute(): float
    {
        return $this->total_amount - $this->paid_amount;
    }

    public function calculateLateFee(): float
    {
        if (!$this->is_overdue) {
            return 0;
        }

        $daysOverdue = $this->days_overdue;
        $plan = $this->installmentPlan;
        
        if ($daysOverdue <= $plan->grace_period_days) {
            return 0;
        }

        $percentageFee = ($this->amount * $plan->late_fee_percentage) / 100;
        return $percentageFee + $plan->late_fee_fixed;
    }

    public function updateLateFee(): void
    {
        $this->late_fee = $this->calculateLateFee();
        $this->save();
    }

    public function markAsPaid($amount = null, $paidDate = null): void
    {
        $this->paid_amount = $amount ?? $this->total_amount;
        $this->paid_date = $paidDate ?? now();
        $this->status = $this->paid_amount >= $this->total_amount ? 'paid' : 'partial';
        $this->save();
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                    ->whereIn('status', ['pending', 'partial']);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }
}
