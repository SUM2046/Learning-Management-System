<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'teacher_id',
        'price',
        'status',
        'thumbnail',
        'course_type',
        'individual_price',
        'credits',
        'gpa_credits',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get student courses for this course (new enrollment system)
     */
    public function studentCourses(): HasMany
    {
        return $this->hasMany(StudentCourse::class);
    }

    /**
     * Get active student enrollments for this course
     */
    public function activeStudentCourses(): HasMany
    {
        return $this->studentCourses()->where('status', 'active');
    }

    public function degrees()
    {
        return $this->belongsToMany(Degree::class, 'course_degree_semester')
                    ->withPivot('semester_id')
                    ->withTimestamps();
    }

    public function courseDegreeSemesters()
    {
        return $this->hasMany(CourseDegreeSemester::class);
    }

    /**
     * Get the timetable lessons for this course
     */
    public function timetableLessons(): HasMany
    {
        return $this->hasMany(TimetableLesson::class);
    }

    /**
     * Get all lessons for this course through modules
     */
    public function lessons()
    {
        return $this->hasManyThrough(Lesson::class, Module::class);
    }

    /**
     * Get all batches that have this course assigned
     */
    public function batches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class, 'batch_courses')
                    ->withPivot('course_type', 'is_active', 'notes')
                    ->withTimestamps();
    }

    /**
     * Get batches where this course is assigned as degree course
     */
    public function degreeBatches(): BelongsToMany
    {
        return $this->batches()->wherePivot('course_type', 'degree');
    }

    /**
     * Get batches where this course is assigned as standalone course
     */
    public function standaloneBatches(): BelongsToMany
    {
        return $this->batches()->wherePivot('course_type', 'standalone');
    }

    /**
     * Check if course is standalone (not assigned to any degree)
     */
    public function isStandalone(): bool
    {
        return $this->courseDegreeSemesters()->count() === 0;
    }

    /**
     * Check if course is assigned to a specific degree
     */
    public function isAssignedToDegree($degreeId): bool
    {
        return $this->courseDegreeSemesters()->where('degree_id', $degreeId)->exists();
    }

    /**
     * Get all degrees this course is assigned to
     */
    public function getAssignedDegrees()
    {
        return $this->degrees()->get();
    }

    /**
     * Check if course is assigned to any batch
     */
    public function isAssignedToBatch(): bool
    {
        return $this->batches()->count() > 0;
    }

    /**
     * Get course assignment summary
     */
    public function getAssignmentSummary(): array
    {
        return [
            'total_batches' => $this->batches()->count(),
            'degree_batches' => $this->degreeBatches()->count(),
            'standalone_batches' => $this->standaloneBatches()->count(),
            'is_standalone_course' => $this->isStandalone(),
            'is_assigned' => $this->isAssignedToBatch(),
        ];
    }
}
