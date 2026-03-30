<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamSubmission extends Model
{
    protected $fillable = [
        'exam_id',
        'student_id',
        'submitted_at',
        'grade',
        'max_points',
        'feedback',
        'status', // 'submitted', 'graded', 'pending', 'absent'
        'graded_at',
        'file_path', // For online exams
        'attendance_location', // For physical exams
        'submission_type', // 'online' or 'physical'
        'late_submission',
        'penalty_points',
        'final_grade',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
        'late_submission' => 'boolean',
        'penalty_points' => 'decimal:2',
        'grade' => 'decimal:2',
        'max_points' => 'decimal:2',
        'final_grade' => 'decimal:2',
    ];

    /**
     * Get the exam that owns the submission
     */
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Get the student that owns the submission
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Check if submission is graded
     */
    public function isGraded(): bool
    {
        return $this->status === 'graded';
    }

    /**
     * Check if submission is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if student was absent
     */
    public function isAbsent(): bool
    {
        return $this->status === 'absent';
    }

    /**
     * Check if submission is late
     */
    public function isLate(): bool
    {
        if (!$this->submitted_at || !$this->exam) {
            return false;
        }
        
        return $this->submitted_at > $this->exam->end_time;
    }

    /**
     * Calculate final grade with penalties
     */
    public function calculateFinalGrade(): float
    {
        $grade = $this->grade ?? 0;
        $penalty = $this->penalty_points ?? 0;
        
        return max(0, $grade - $penalty);
    }

    /**
     * Get grade percentage
     */
    public function getGradePercentage(): float
    {
        if (!$this->max_points || $this->max_points == 0) {
            return 0;
        }
        
        return ($this->final_grade / $this->max_points) * 100;
    }

    /**
     * Get grade letter based on percentage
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
        $letter = $this->getGradeLetter();
        
        $gradePoints = [
            'A+' => 4.00,
            'A' => 4.00,
            'A-' => 3.70,
            'B+' => 3.30,
            'B' => 3.00,
            'B-' => 2.70,
            'C+' => 2.30,
            'C' => 2.00,
            'C-' => 1.70,
            'D+' => 1.30,
            'D' => 1.00,
            'E' => 0.00,
        ];
        
        return $gradePoints[$letter] ?? 0.00;
    }

    /**
     * Scope for graded submissions
     */
    public function scopeGraded($query)
    {
        return $query->where('status', 'graded');
    }

    /**
     * Scope for pending submissions
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for absent submissions
     */
    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    /**
     * Scope for late submissions
     */
    public function scopeLate($query)
    {
        return $query->where('late_submission', true);
    }

    /**
     * Scope for on-time submissions
     */
    public function scopeOnTime($query)
    {
        return $query->where('late_submission', false);
    }
}

