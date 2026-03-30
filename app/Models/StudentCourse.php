<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'enrollment_id',
        'status',
        'enrollment_date',
        'start_date',
        'completion_date',
        'course_fee',
        'discount_amount',
        'paid_amount',
        'remaining_amount',
        'progress_percentage',
        'notes',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'start_date' => 'date',
        'completion_date' => 'date',
        'course_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    /**
     * Get the student that owns the course enrollment
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the course that owns the enrollment
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the enrollment that owns the course enrollment
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class, 'enrollment_id');
    }

    /**
     * Get the payments for this course enrollment
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'student_course_id');
    }

    /**
     * Calculate total amount paid for this course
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
        return $this->course_fee - $this->paid_amount;
    }

    /**
     * Check if course is fully paid
     */
    public function isFullyPaid()
    {
        return $this->remaining_amount <= 0;
    }

    /**
     * Get course status badge color
     */
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'active' => 'success',
            'completed' => 'info',
            'dropped' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Scope for active course enrollments
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for completed course enrollments
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for pending course enrollments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Update progress percentage
     */
    public function updateProgress($percentage)
    {
        $this->update(['progress_percentage' => min(100, max(0, $percentage))]);
        
        if ($percentage >= 100) {
            $this->update([
                'status' => 'completed',
                'completion_date' => now()
            ]);
        }
    }
}