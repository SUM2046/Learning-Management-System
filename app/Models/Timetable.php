<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Timetable extends Model
{
    protected $fillable = [
        'name',
        'description',
        'batch_id',
        'semester_id',
        'degree_id',
        'start_date',
        'end_date',
        'status',
        'is_template',
        'lecture_type',
        'settings',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_template' => 'boolean',
        'settings' => 'array',
    ];

    /**
     * Get the batch that owns the timetable
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Get the semester that owns the timetable
     */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /**
     * Get the degree that owns the timetable
     */
    public function degree(): BelongsTo
    {
        return $this->belongsTo(Degree::class);
    }

    /**
     * Get the user who created the timetable
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the timetable slots
     */
    public function slots(): HasMany
    {
        return $this->hasMany(TimetableSlot::class);
    }

    /**
     * Get the timetable lessons
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(TimetableLesson::class);
    }

    /**
     * Get students enrolled in this timetable's batch
     */
    public function students(): HasManyThrough
    {
        return $this->hasManyThrough(
            Student::class,
            StudentEnrollment::class,
            'batch_id', // Foreign key on student_enrollments table
            'id', // Foreign key on students table
            'batch_id', // Local key on timetables table
            'student_id' // Local key on student_enrollments table
        );
    }

    /**
     * Scope for active timetables
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for draft timetables
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope for template timetables
     */
    public function scopeTemplate($query)
    {
        return $query->where('is_template', true);
    }

    /**
     * Get timetable for a specific day
     */
    public function getDaySchedule($dayOfWeek)
    {
        return $this->slots()
            ->where('day_of_week', $dayOfWeek)
            ->orderBy('start_time')
            ->with(['lessons' => function($query) {
                $query->with(['course', 'lesson', 'teacher']);
            }])
            ->get();
    }

    /**
     * Check if timetable is currently active
     */
    public function isActive()
    {
        return $this->status === 'active' && 
               $this->start_date <= now()->toDateString() && 
               $this->end_date >= now()->toDateString();
    }

    /**
     * Get working days from settings
     */
    public function getWorkingDays()
    {
        return $this->settings['working_days'] ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
    }

    /**
     * Get holidays from settings
     */
    public function getHolidays()
    {
        return $this->settings['holidays'] ?? [];
    }
}