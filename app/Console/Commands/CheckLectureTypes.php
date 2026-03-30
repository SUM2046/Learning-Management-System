<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use Illuminate\Console\Command;

class CheckLectureTypes extends Command
{
    protected $signature = 'lectures:check-types';
    protected $description = 'Check lecture types in the database';

    public function handle()
    {
        $this->info('🔍 Checking Lecture Types in Database...');
        
        $lessons = TimetableLesson::with('timetable')->get();
        
        $this->info("📚 Total Lessons: {$lessons->count()}");
        
        $typeCounts = [];
        
        foreach ($lessons as $lesson) {
            $type = $lesson->timetable->lecture_type ?? 'No type';
            $typeCounts[$type] = ($typeCounts[$type] ?? 0) + 1;
            
            $this->line("Lesson {$lesson->id}: {$type} (Course: " . ($lesson->course->title ?? 'Unknown') . ")");
        }
        
        $this->line("\n📊 Summary by Type:");
        foreach ($typeCounts as $type => $count) {
            $this->info("{$type}: {$count} lessons");
        }
        
        // Check if there are any lessons with different types
        $uniqueTypes = array_keys($typeCounts);
        if (count($uniqueTypes) > 1) {
            $this->info("\n✅ Multiple lecture types found!");
        } else {
            $this->warn("\n⚠️  Only one lecture type found: " . $uniqueTypes[0]);
        }
    }
}


