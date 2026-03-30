<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'module_id',
        'title',
        'content',
        'type',
        'video_url',
        'file_path',
        'order',
        'duration_minutes',
        'lecture_time',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Get the course through module relationship
     */
    public function getCourseAttribute()
    {
        return $this->module ? $this->module->course : null;
    }

    /**
     * Get the timetable lessons for this lesson
     */
    public function timetableLessons(): HasMany
    {
        return $this->hasMany(TimetableLesson::class);
    }
}
