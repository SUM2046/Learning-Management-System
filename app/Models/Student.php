<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_id',
        'batch_id',
        'enrollment_date',
        'stripe_customer_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Get the student enrollments (new system)
     */
    public function studentEnrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    /**
     * Get the student courses (new system)
     */
    public function studentCourses(): HasMany
    {
        return $this->hasMany(StudentCourse::class);
    }

    /**
     * Get the payments for this student
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get total amount paid by student
     */
    public function getTotalPaidAttribute()
    {
        return $this->payments()->where('status', 'completed')->sum('amount');
    }

    /**
     * Get total amount due by student
     */
    public function getTotalDueAttribute()
    {
        // Calculate from enrollments (which includes all courses)
        $enrollmentTotal = $this->studentEnrollments()->sum('total_fee');
        $paidTotal = $this->total_paid;
        
        $dueAmount = $enrollmentTotal - $paidTotal;
        
        return max(0, $dueAmount);
    }

    /**
     * Get active enrollments
     */
    public function activeEnrollments()
    {
        return $this->studentEnrollments()->where('status', 'active');
    }

    /**
     * Get active courses
     */
    public function activeCourses()
    {
        return $this->studentCourses()->where('status', 'active');
    }

    /**
     * Get the timetable attendances for this student
     */
    public function timetableAttendances(): HasMany
    {
        return $this->hasMany(TimetableAttendance::class);
    }

    /**
     * Get attendance statistics for this student
     */
    public function getAttendanceStats()
    {
        $totalLessons = $this->timetableAttendances()->count();
        $presentCount = $this->timetableAttendances()->where('status', 'present')->count();
        $absentCount = $this->timetableAttendances()->where('status', 'absent')->count();
        $lateCount = $this->timetableAttendances()->where('status', 'late')->count();
        $excusedCount = $this->timetableAttendances()->where('status', 'excused')->count();
        
        return [
            'total' => $totalLessons,
            'present' => $presentCount,
            'absent' => $absentCount,
            'late' => $lateCount,
            'excused' => $excusedCount,
            'attendance_percentage' => $totalLessons > 0 ? round(($presentCount / $totalLessons) * 100, 2) : 0
        ];
    }
}
