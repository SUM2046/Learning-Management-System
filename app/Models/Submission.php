<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    protected $fillable = [
        'assignment_id',
        'student_id',
        'content',
        'file_path',
        'grade',
        'max_points',
        'feedback',
        'status',
        'submitted_at',
        'graded_at',
        'is_late',
        'late_penalty',
        'final_grade',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
        'is_late' => 'boolean',
        'late_penalty' => 'decimal:2',
        'grade' => 'decimal:2',
        'max_points' => 'decimal:2',
        'final_grade' => 'decimal:2',
    ];

    /**
     * Get the assignment that owns the submission
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * Get the student that made the submission
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Check if submission is late
     */
    public function isLate(): bool
    {
        return $this->is_late || $this->submitted_at->isAfter($this->assignment->due_date);
    }

    /**
     * Calculate final grade with late penalty
     */
    public function calculateFinalGrade(): float
    {
        $baseGrade = $this->grade ?? 0;
        $penalty = $this->late_penalty ?? 0;
        
        return max(0, $baseGrade - $penalty);
    }

    /**
     * Get grade percentage
     */
    public function getGradePercentage(): float
    {
        if ($this->max_points <= 0) {
            return 0;
        }
        
        return ($this->final_grade / $this->max_points) * 100;
    }

    /**
     * Get grade letter
     */
    public function getGradeLetter(): string
    {
        $percentage = $this->getGradePercentage();
        
        if ($percentage >= 85) return 'A+';
        if ($percentage >= 70) return 'A';
        if ($percentage >= 65) return 'A-';
        if ($percentage >= 60) return 'B+';
        if ($percentage >= 55) return 'B';
        if ($percentage >= 50) return 'B-';
        if ($percentage >= 45) return 'C+';
        if ($percentage >= 40) return 'C';
        if ($percentage >= 35) return 'C-';
        if ($percentage >= 30) return 'D+';
        if ($percentage >= 25) return 'D';
        
        return 'E';
    }

    /**
     * Get grade point value
     */
    public function getGradePointValue(): float
    {
        $percentage = $this->getGradePercentage();
        
        if ($percentage >= 85) return 4.00;
        if ($percentage >= 70) return 4.00;
        if ($percentage >= 65) return 3.70;
        if ($percentage >= 60) return 3.30;
        if ($percentage >= 55) return 3.00;
        if ($percentage >= 50) return 2.70;
        if ($percentage >= 45) return 2.30;
        if ($percentage >= 40) return 2.00;
        if ($percentage >= 35) return 1.70;
        if ($percentage >= 30) return 1.30;
        if ($percentage >= 25) return 1.00;
        
        return 0.00;
    }

    /**
     * Check if submission is graded
     */
    public function isGraded(): bool
    {
        return !is_null($this->grade) && !is_null($this->graded_at);
    }

    /**
     * Check if submission is pending
     */
    public function isPending(): bool
    {
        return is_null($this->grade) && is_null($this->graded_at);
    }

    /**
     * Scope for graded submissions
     */
    public function scopeGraded($query)
    {
        return $query->whereNotNull('grade')->whereNotNull('graded_at');
    }

    /**
     * Scope for pending submissions
     */
    public function scopePending($query)
    {
        return $query->whereNull('grade')->whereNull('graded_at');
    }

    /**
     * Scope for late submissions
     */
    public function scopeLate($query)
    {
        return $query->where('is_late', true);
    }

    /**
     * Scope for on-time submissions
     */
    public function scopeOnTime($query)
    {
        return $query->where('is_late', false);
    }
}
