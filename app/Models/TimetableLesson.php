<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimetableLesson extends Model
{
    protected $fillable = [
        'timetable_id',
        'timetable_slot_id',
        'course_id',
        'lesson_id',
        'teacher_id',
        'room',
        'lesson_type',
        'delivery_mode',
        'max_students',
        'notes',
        'status',
        'actual_start_time',
        'actual_end_time',
        'rescheduled_to',
        'reschedule_reason',
    ];

    protected $casts = [
        'actual_start_time' => 'datetime',
        'actual_end_time' => 'datetime',
        'rescheduled_to' => 'datetime',
    ];

    /**
     * Get the timetable that owns the lesson
     */
    public function timetable(): BelongsTo
    {
        return $this->belongsTo(Timetable::class);
    }

    /**
     * Get the slot that owns the lesson
     */
    public function slot(): BelongsTo
    {
        return $this->belongsTo(TimetableSlot::class, 'timetable_slot_id');
    }

    /**
     * Get the course
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lesson
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the teacher
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the attendances for this lesson
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(TimetableAttendance::class);
    }

    /**
     * Scope for scheduled lessons
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /**
     * Scope for ongoing lessons
     */
    public function scopeOngoing($query)
    {
        return $query->where('status', 'ongoing');
    }

    /**
     * Scope for completed lessons
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for cancelled lessons
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope for rescheduled lessons
     */
    public function scopeRescheduled($query)
    {
        return $query->where('status', 'rescheduled');
    }

    /**
     * Start the lesson
     */
    public function startLesson()
    {
        $this->update([
            'status' => 'ongoing',
            'actual_start_time' => now()
        ]);
    }

    /**
     * End the lesson
     */
    public function endLesson()
    {
        $this->update([
            'status' => 'completed',
            'actual_end_time' => now()
        ]);
    }

    /**
     * Cancel the lesson
     */
    public function cancelLesson($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'reschedule_reason' => $reason
        ]);
    }

    /**
     * Check if lesson is currently active
     */
    public function isCurrentlyActive()
    {
        if ($this->status !== 'ongoing') {
            return false;
        }

        $now = now();
        $currentTime = $now->format('H:i:s');
        $currentDay = $now->format('l');
        
        return $this->slot->day_of_week === $currentDay && 
               $this->slot->start_time <= $currentTime && 
               $this->slot->end_time >= $currentTime;
    }

    /**
     * Get students enrolled in this lesson's batch
     */
    public function getStudents()
    {
        return $this->timetable->batch->students;
    }

    /**
     * Check if lesson is currently ongoing
     */
    public function isOngoing()
    {
        return $this->status === 'ongoing' && 
               $this->actual_start_time && 
               !$this->actual_end_time;
    }

    /**
     * Check if lesson can be started
     */
    public function canBeStarted()
    {
        return $this->status === 'scheduled' && 
               $this->slot->isCurrentlyActive();
    }

    /**
     * Check if lesson can be ended
     */
    public function canBeEnded()
    {
        return $this->status === 'ongoing' && 
               $this->actual_start_time && 
               !$this->actual_end_time;
    }

    /**
     * Reschedule the lesson
     */
    public function reschedule($newDateTime, $reason = null)
    {
        $this->update([
            'status' => 'rescheduled',
            'rescheduled_to' => $newDateTime,
            'reschedule_reason' => $reason,
        ]);
    }

    /**
     * Cancel the lesson
     */
    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'reschedule_reason' => $reason,
        ]);
    }

    /**
     * Get lesson duration
     */
    public function getDurationAttribute()
    {
        if ($this->actual_start_time && $this->actual_end_time) {
            return $this->actual_start_time->diffInMinutes($this->actual_end_time);
        }
        return $this->slot->duration;
    }

    /**
     * Get attendance count
     */
    public function getAttendanceCount($status = null)
    {
        $query = $this->attendances();
        if ($status) {
            $query->where('status', $status);
        }
        return $query->count();
    }

    /**
     * Get attendance percentage
     */
    public function getAttendancePercentage()
    {
        $totalStudents = $this->attendances()->count();
        if ($totalStudents === 0) return 0;
        
        $presentCount = $this->getAttendanceCount('present');
        return round(($presentCount / $totalStudents) * 100, 2);
    }
}