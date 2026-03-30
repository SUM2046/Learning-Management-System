<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimetableSlot extends Model
{
    protected $fillable = [
        'timetable_id',
        'day_of_week',
        'start_time',
        'end_time',
        'slot_name',
        'slot_order',
        'is_break',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_break' => 'boolean',
    ];

    /**
     * Get the timetable that owns the slot
     */
    public function timetable(): BelongsTo
    {
        return $this->belongsTo(Timetable::class);
    }

    /**
     * Get the lessons scheduled in this slot
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(TimetableLesson::class);
    }

    /**
     * Scope for non-break slots
     */
    public function scopeActive($query)
    {
        return $query->where('is_break', false);
    }

    /**
     * Scope for break slots
     */
    public function scopeBreak($query)
    {
        return $query->where('is_break', true);
    }

    /**
     * Get duration in minutes
     */
    public function getDurationAttribute()
    {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end = \Carbon\Carbon::parse($this->end_time);
        return $start->diffInMinutes($end);
    }

    /**
     * Check if slot is currently active
     */
    public function isCurrentlyActive()
    {
        $now = now();
        $currentTime = $now->format('H:i:s');
        $currentDay = $now->format('l'); // Monday, Tuesday, etc.
        
        return $this->day_of_week === $currentDay && 
               $this->start_time <= $currentTime && 
               $this->end_time >= $currentTime;
    }

    /**
     * Check if slot conflicts with another slot
     */
    public function conflictsWith(TimetableSlot $otherSlot)
    {
        if ($this->day_of_week !== $otherSlot->day_of_week) {
            return false;
        }

        $thisStart = \Carbon\Carbon::parse($this->start_time);
        $thisEnd = \Carbon\Carbon::parse($this->end_time);
        $otherStart = \Carbon\Carbon::parse($otherSlot->start_time);
        $otherEnd = \Carbon\Carbon::parse($otherSlot->end_time);

        return $thisStart < $otherEnd && $thisEnd > $otherStart;
    }

    /**
     * Get formatted time range
     */
    public function getTimeRangeAttribute()
    {
        return $this->start_time . ' - ' . $this->end_time;
    }
}