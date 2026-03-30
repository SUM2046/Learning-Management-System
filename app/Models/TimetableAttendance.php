<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimetableAttendance extends Model
{
    protected $fillable = [
        'timetable_lesson_id',
        'student_id',
        'status',
        'marked_at',
        'notes',
        'marked_by',
    ];

    protected $casts = [
        'marked_at' => 'datetime',
    ];

    /**
     * Get the timetable lesson
     */
    public function timetableLesson(): BelongsTo
    {
        return $this->belongsTo(TimetableLesson::class);
    }

    /**
     * Get the student
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the user who marked the attendance
     */
    public function markedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    /**
     * Scope for present students
     */
    public function scopePresent($query)
    {
        return $query->where('status', 'present');
    }

    /**
     * Scope for absent students
     */
    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    /**
     * Scope for late students
     */
    public function scopeLate($query)
    {
        return $query->where('status', 'late');
    }

    /**
     * Scope for excused students
     */
    public function scopeExcused($query)
    {
        return $query->where('status', 'excused');
    }

    /**
     * Mark attendance
     */
    public function markAttendance($status, $notes = null, $markedBy = null)
    {
        $this->update([
            'status' => $status,
            'marked_at' => now(),
            'notes' => $notes,
            'marked_by' => $markedBy ?? auth()->id(),
        ]);
    }

    /**
     * Check if attendance is marked
     */
    public function isMarked()
    {
        return !is_null($this->marked_at);
    }

    /**
     * Check if student is present
     */
    public function isPresent()
    {
        return $this->status === 'present';
    }

    /**
     * Check if student is absent
     */
    public function isAbsent()
    {
        return $this->status === 'absent';
    }

    /**
     * Check if student is late
     */
    public function isLate()
    {
        return $this->status === 'late';
    }

    /**
     * Check if student is excused
     */
    public function isExcused()
    {
        return $this->status === 'excused';
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'present' => 'success',
            'absent' => 'danger',
            'late' => 'warning',
            'excused' => 'info',
            default => 'secondary'
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'present' => 'Present',
            'absent' => 'Absent',
            'late' => 'Late',
            'excused' => 'Excused',
            default => 'Unknown'
        };
    }
}