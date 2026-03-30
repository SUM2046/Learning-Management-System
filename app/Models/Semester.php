<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = ['name', 'semester_number', 'degree_id'];

    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }
}
