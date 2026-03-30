<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'teacher_id',
        'title',
        'description',
        'type', // 'physical' or 'online'
        'start_time',
        'end_time',
        'duration_minutes',
        'max_points',
        'location', // For physical exams
        'file_path', // For online exams (PDF)
        'status', // 'draft', 'published', 'completed'
        'instructions',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'duration_minutes' => 'integer',
        'max_points' => 'decimal:2',
    ];

    /**
     * Get the course that owns the exam
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the teacher that owns the exam
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the exam submissions
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(ExamSubmission::class);
    }

    /**
     * Check if exam is physical
     */
    public function isPhysical(): bool
    {
        return $this->type === 'physical';
    }

    /**
     * Check if exam is online
     */
    public function isOnline(): bool
    {
        return $this->type === 'online';
    }

    /**
     * Check if exam is currently active
     */
    public function isActive(): bool
    {
        $now = now();
        return $this->start_time <= $now && $this->end_time >= $now;
    }

    /**
     * Check if exam has started
     */
    public function hasStarted(): bool
    {
        return now() >= $this->start_time;
    }

    /**
     * Check if exam has ended
     */
    public function hasEnded(): bool
    {
        return now() > $this->end_time;
    }

    /**
     * Get exam status based on time
     */
    public function getTimeStatus(): string
    {
        if ($this->hasEnded()) {
            return 'ended';
        } elseif ($this->isActive()) {
            return 'active';
        } elseif ($this->hasStarted()) {
            return 'started';
        } else {
            return 'scheduled';
        }
    }

    /**
     * Get total submissions count
     */
    public function getSubmissionCount(): int
    {
        return $this->submissions()->count();
    }

    /**
     * Get graded submissions count
     */
    public function getGradedSubmissionCount(): int
    {
        return $this->submissions()->where('status', 'graded')->count();
    }

    /**
     * Get pending submissions count
     */
    public function getPendingSubmissionCount(): int
    {
        return $this->submissions()->where('status', 'pending')->count();
    }

    /**
     * Get absent students count
     */
    public function getAbsentCount(): int
    {
        return $this->submissions()->where('status', 'absent')->count();
    }

    /**
     * Scope for active exams
     */
    public function scopeActive($query)
    {
        $now = now();
        return $query->where('start_time', '<=', $now)
                    ->where('end_time', '>=', $now);
    }

    /**
     * Scope for upcoming exams
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>', now());
    }

    /**
     * Scope for completed exams
     */
    public function scopeCompleted($query)
    {
        return $query->where('end_time', '<', now());
    }

    /**
     * Scope for published exams
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}

