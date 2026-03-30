<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Degree extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'duration_years', 'price', 'degree_name', 'code', 'duration', 'description'];

    public function semesters()
    {
        return $this->hasMany(Semester::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_degree_semester')
                    ->withPivot('semester_id')
                    ->withTimestamps();
    }

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function courseDegreeSemesters()
    {
        return $this->hasMany(CourseDegreeSemester::class);
    }
}
