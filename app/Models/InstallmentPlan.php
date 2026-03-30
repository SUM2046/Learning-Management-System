<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstallmentPlan extends Model
{
    protected $fillable = [
        'name',
        'description',
        'total_installments',
        'interest_rate',
        'processing_fee',
        'interval_days',
        'late_fee_percentage',
        'late_fee_fixed',
        'grace_period_days',
        'is_active',
        'is_default'
    ];

    protected $casts = [
        'interest_rate' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'late_fee_percentage' => 'decimal:2',
        'late_fee_fixed' => 'decimal:2',
        'is_active' => 'boolean',
        'is_default' => 'boolean'
    ];

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    public function studentEnrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function calculateLateFee($amount, $daysOverdue): float
    {
        if ($daysOverdue <= $this->grace_period_days) {
            return 0;
        }

        $percentageFee = ($amount * $this->late_fee_percentage) / 100;
        return $percentageFee + $this->late_fee_fixed;
    }

    public function calculateInstallmentAmount($totalFee): float
    {
        // Calculate total amount with interest
        $totalWithInterest = $totalFee + ($totalFee * $this->interest_rate / 100) + $this->processing_fee;
        
        // Calculate installment amount
        return $totalWithInterest / $this->total_installments;
    }

    public function calculateTotalWithInterest($totalFee): float
    {
        return $totalFee + ($totalFee * $this->interest_rate / 100) + $this->processing_fee;
    }

    public function getInterestAmount($totalFee): float
    {
        return $totalFee * $this->interest_rate / 100;
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
