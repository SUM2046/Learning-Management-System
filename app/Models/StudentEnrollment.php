<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'batch_id',
        'degree_id',
        'status',
        'enrollment_date',
        'start_date',
        'end_date',
        'total_fee',
        'discount_amount',
        'paid_amount',
        'remaining_amount',
        'notes',
        'payment_type',
        'installment_plan_id',
        'first_payment_due',
        'late_fee_percentage',
        'late_fee_fixed',
        'grace_period_days',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'total_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'first_payment_due' => 'date',
        'late_fee_percentage' => 'decimal:2',
        'late_fee_fixed' => 'decimal:2',
    ];

    /**
     * Get the student that owns the enrollment
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the batch that owns the enrollment
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Get the degree that owns the enrollment
     */
    public function degree(): BelongsTo
    {
        return $this->belongsTo(Degree::class);
    }

    /**
     * Get the student courses for this enrollment
     */
    public function studentCourses(): HasMany
    {
        return $this->hasMany(StudentCourse::class, 'enrollment_id');
    }

    /**
     * Get all courses assigned to this enrollment's batch
     */
    public function batchCourses()
    {
        return $this->batch ? $this->batch->courses() : collect([]);
    }

    /**
     * Get count of courses assigned to this enrollment's batch
     */
    public function getBatchCoursesCountAttribute()
    {
        return $this->batch ? $this->batch->courses()->count() : 0;
    }

    /**
     * Get the payments for this enrollment
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'enrollment_id');
    }

    /**
     * Get the installment plan for this enrollment
     */
    public function installmentPlan(): BelongsTo
    {
        return $this->belongsTo(InstallmentPlan::class);
    }

    /**
     * Get the installments for this enrollment
     */
    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    /**
     * Calculate total amount paid for this enrollment
     */
    public function getTotalPaidAttribute()
    {
        return $this->payments()->where('status', 'completed')->sum('amount');
    }

    /**
     * Calculate remaining amount
     */
    public function getRemainingAmountAttribute()
    {
        return $this->total_fee - $this->paid_amount;
    }

    /**
     * Check if enrollment is fully paid
     */
    public function isFullyPaid()
    {
        return $this->remaining_amount <= 0;
    }

    /**
     * Get enrollment status badge color
     */
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'active' => 'success',
            'completed' => 'info',
            'suspended' => 'danger',
            'cancelled' => 'secondary',
            default => 'secondary'
        };
    }

    /**
     * Scope for active enrollments
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for pending enrollments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for completed enrollments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Check if enrollment uses installment plan
     */
    public function isInstallmentPlan(): bool
    {
        return $this->payment_type === 'installment';
    }

    /**
     * Get overdue installments
     */
    public function getOverdueInstallmentsAttribute()
    {
        return $this->installments()->overdue()->get();
    }

    /**
     * Get pending installments
     */
    public function getPendingInstallmentsAttribute()
    {
        return $this->installments()->pending()->get();
    }

    /**
     * Get total overdue amount
     */
    public function getTotalOverdueAmountAttribute(): float
    {
        return $this->installments()->overdue()->sum('amount');
    }

    /**
     * Get total late fees
     */
    public function getTotalLateFeesAttribute(): float
    {
        return $this->installments()->sum('late_fee');
    }

    /**
     * Create installments for this enrollment
     */
    public function createInstallments(): void
    {
        if (!$this->isInstallmentPlan() || !$this->installmentPlan) {
            return;
        }

        $plan = $this->installmentPlan;
        $currentDate = $this->first_payment_due ?? $this->enrollment_date;
        
        // Calculate installment amount based on total fee and interest
        $installmentAmount = $plan->calculateInstallmentAmount($this->total_fee);

        for ($i = 1; $i <= $plan->total_installments; $i++) {
            $dueDate = $currentDate->copy()->addDays(($i - 1) * $plan->interval_days);
            
            $this->installments()->create([
                'installment_plan_id' => $plan->id,
                'installment_number' => $i,
                'amount' => $installmentAmount,
                'due_date' => $dueDate,
                'status' => 'pending'
            ]);
        }
    }

    /**
     * Update overdue installments
     */
    public function updateOverdueInstallments(): void
    {
        $this->installments()->overdue()->get()->each(function ($installment) {
            $installment->updateLateFee();
            $installment->update(['status' => 'overdue']);
        });
    }
}