<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'teacher_id',
        'title',
        'description',
        'start_date',
        'due_date',
        'max_points',
        'type',
        'allow_late_submission',
        'late_penalty_percentage',
        'file_path',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'due_date' => 'datetime',
        'allow_late_submission' => 'boolean',
        'late_penalty_percentage' => 'decimal:2',
        'max_points' => 'decimal:2',
    ];

    /**
     * Get the course that owns the assignment
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the teacher that created the assignment
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the submissions for this assignment
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Check if assignment is overdue
     */
    public function isOverdue(): bool
    {
        return now()->isAfter($this->due_date);
    }

    /**
     * Check if late submissions are allowed
     */
    public function allowsLateSubmission(): bool
    {
        return $this->allow_late_submission;
    }

    /**
     * Get the late penalty percentage
     */
    public function getLatePenaltyPercentage(): float
    {
        return $this->late_penalty_percentage ?? 0;
    }

    /**
     * Calculate penalty for late submission
     */
    public function calculateLatePenalty($submittedAt): float
    {
        if (!$this->isOverdue() || !$this->allowsLateSubmission()) {
            return 0;
        }

        $daysLate = round(now()->diffInDays($this->due_date));
        $penaltyPercentage = $this->getLatePenaltyPercentage();
        
        return ($this->max_points * $penaltyPercentage / 100) * $daysLate;
    }

    /**
     * Get submission count
     */
    public function getSubmissionCount(): int
    {
        return $this->submissions()->count();
    }

    /**
     * Get graded submission count
     */
    public function getGradedSubmissionCount(): int
    {
        return $this->submissions()->whereNotNull('grade')->count();
    }

    /**
     * Get pending submission count
     */
    public function getPendingSubmissionCount(): int
    {
        return $this->submissions()->whereNull('grade')->count();
    }

    /**
     * Scope for active assignments
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for published assignments
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for assignments due soon
     */
    public function scopeDueSoon($query, $days = 3)
    {
        return $query->whereBetween('due_date', [now(), now()->addDays($days)]);
    }

    /**
     * Scope for overdue assignments
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now());
    }
}
