<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'teacher_id',
        'department',
        'specialization',
        'hire_date',
    ];

    protected $casts = [
        'hire_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get courses assigned to this teacher
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Get the timetable lessons for this teacher
     */
    public function timetableLessons(): HasMany
    {
        return $this->hasMany(TimetableLesson::class);
    }

    /**
     * Get active timetable lessons for this teacher
     */
    public function activeTimetableLessons(): HasMany
    {
        return $this->timetableLessons()->whereIn('status', ['scheduled', 'ongoing']);
    }

    /**
     * Get assignments created by this teacher
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /**
     * Get exams created by this teacher
     */
    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    /**
     * Get teacher's full name
     */
    public function getFullNameAttribute()
    {
        return $this->user->name ?? 'Unknown Teacher';
    }

    /**
     * Get teacher's email
     */
    public function getEmailAttribute()
    {
        return $this->user->email ?? 'No email';
    }

    /**
     * Get total students across all assigned courses
     */
    public function getTotalStudentsAttribute()
    {
        return $this->courses()->withCount('enrollments')->get()->sum('enrollments_count');
    }

    /**
     * Get total courses assigned to this teacher
     */
    public function getTotalCoursesAttribute()
    {
        return $this->courses()->count();
    }
}
