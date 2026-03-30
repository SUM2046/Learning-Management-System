<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseDegreeSemester extends Model
{
    protected $table = 'course_degree_semester';
    protected $fillable = ['course_id', 'degree_id', 'semester_id'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
}
