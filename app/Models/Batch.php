<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = ['batch_id', 'degree_id'];

    public function degree(): BelongsTo
    {
        return $this->belongsTo(Degree::class);
    }

    /**
     * Check if batch has a degree assigned
     */
    public function hasDegree(): bool
    {
        return !is_null($this->degree_id);
    }

    /**
     * Check if batch is for standalone courses only
     */
    public function isStandaloneOnly(): bool
    {
        return is_null($this->degree_id);
    }

    /**
     * Get the timetables for this batch
     */
    public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class);
    }

    /**
     * Get the students in this batch
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the student enrollments for this batch
     */
    public function studentEnrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    /**
     * Get active timetables for this batch
     */
    public function activeTimetables(): HasMany
    {
        return $this->timetables()->where('status', 'active');
    }

    /**
     * Get all courses assigned to this batch (both degree and standalone)
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'batch_courses')
                    ->withPivot('course_type', 'is_active', 'notes')
                    ->withTimestamps();
    }

    /**
     * Get only degree courses for this batch
     */
    public function degreeCourses(): BelongsToMany
    {
        return $this->courses()->wherePivot('course_type', 'degree');
    }

    /**
     * Get only standalone courses for this batch
     */
    public function standaloneCourses(): BelongsToMany
    {
        return $this->courses()->wherePivot('course_type', 'standalone');
    }

    /**
     * Get active courses for this batch
     */
    public function activeCourses(): BelongsToMany
    {
        return $this->courses()->wherePivot('is_active', true);
    }

    /**
     * Assign a course to this batch
     */
    public function assignCourse(Course $course, string $courseType = 'degree', bool $isActive = true, string $notes = null): void
    {
        $this->courses()->syncWithoutDetaching([
            $course->id => [
                'course_type' => $courseType,
                'is_active' => $isActive,
                'notes' => $notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Remove a course from this batch
     */
    public function removeCourse(Course $course): void
    {
        $this->courses()->detach($course->id);
    }

    /**
     * Assign all degree courses to this batch
     */
    public function assignAllDegreeCourses(): void
    {
        if (!$this->hasDegree()) {
            return; // Cannot assign degree courses to a batch without a degree
        }

        // Get courses assigned to this degree through course_degree_semester table
        $degreeCourses = Course::whereHas('courseDegreeSemesters', function($query) {
            $query->where('degree_id', $this->degree_id);
        })->where('status', 'published')->get();

        foreach ($degreeCourses as $course) {
            $this->assignCourse($course, 'degree');
        }
    }

    /**
     * Check if batch has mixed course types
     */
    public function hasMixedCourseTypes(): bool
    {
        $degreeCount = $this->degreeCourses()->count();
        $standaloneCount = $this->standaloneCourses()->count();
        
        return $degreeCount > 0 && $standaloneCount > 0;
    }

    /**
     * Get course type summary
     */
    public function getCourseTypeSummary(): array
    {
        return [
            'degree_courses' => $this->degreeCourses()->count(),
            'standalone_courses' => $this->standaloneCourses()->count(),
            'total_courses' => $this->courses()->count(),
            'has_mixed_types' => $this->hasMixedCourseTypes(),
        ];
    }
}
