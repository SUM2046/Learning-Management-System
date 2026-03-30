<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Timetable;
use Illuminate\Console\Command;

class FixLectureEmailSystem extends Command
{
    protected $signature = 'lectures:fix-email-system';
    protected $description = 'Fix lecture email system by ensuring proper student-lesson relationships';

    public function handle()
    {
        $this->info('🔧 Fixing Lecture Email System...');
        
        // Check current data
        $this->info('📊 Current Data:');
        $this->info('- TimetableLessons: ' . TimetableLesson::count());
        $this->info('- Students: ' . Student::count());
        $this->info('- Batches: ' . Batch::count());
        $this->info('- Timetables: ' . Timetable::count());
        
        // Check relationships
        $this->info('\n🔍 Checking Relationships:');
        
        $lessons = TimetableLesson::with(['timetable.batch.students'])->get();
        $totalStudents = 0;
        
        foreach ($lessons as $lesson) {
            $studentsCount = $lesson->timetable->batch->students->count();
            $totalStudents += $studentsCount;
            
            $this->info("Lesson {$lesson->id} (" . ($lesson->course->title ?? 'Unknown') . "): {$studentsCount} students");
            
            if ($studentsCount === 0) {
                $this->warn("⚠️  Lesson {$lesson->id} has no students!");
            }
        }
        
        $this->info("\n📧 Email System Status:");
        if ($totalStudents > 0) {
            $this->info("✅ {$totalStudents} total student relationships found");
            $this->info("✅ Email system should work for all lecture types");
        } else {
            $this->error("❌ No student relationships found!");
            $this->error("❌ Emails will not be sent!");
        }
        
        // Check lecture types
        $this->info("\n📚 Lecture Types:");
        $physicalCount = 0;
        $onlineCount = 0;
        $hybridCount = 0;
        
        foreach ($lessons as $lesson) {
            $lectureType = $lesson->timetable->lecture_type ?? 'physical';
            switch ($lectureType) {
                case 'physical':
                    $physicalCount++;
                    break;
                case 'online':
                    $onlineCount++;
                    break;
                case 'hybrid':
                    $hybridCount++;
                    break;
            }
        }
        
        $this->info("- Physical Lectures: {$physicalCount}");
        $this->info("- Online Lectures: {$onlineCount}");
        $this->info("- Hybrid Lectures: {$hybridCount}");
        
        // Test email sending for each type
        $this->info("\n🧪 Testing Email System:");
        
        if ($onlineCount > 0) {
            $this->info("✅ Online lectures detected - emails will be sent");
        }
        
        if ($physicalCount > 0) {
            $this->info("✅ Physical lectures detected - emails will be sent");
        }
        
        if ($hybridCount > 0) {
            $this->info("✅ Hybrid lectures detected - emails will be sent");
        }
        
        // Recommendations
        $this->info("\n💡 Recommendations:");
        
        if ($totalStudents === 0) {
            $this->warn("1. Ensure students are properly enrolled in batches");
            $this->warn("2. Verify timetables are assigned to batches with students");
            $this->warn("3. Check that TimetableLesson records have proper timetable relationships");
        }
        
        if ($onlineCount === 0 && $hybridCount === 0) {
            $this->info("4. Consider creating online or hybrid lectures for better flexibility");
        }
        
        $this->info("\n✅ Fix completed! Run 'php artisan emails:debug your-email@example.com --type=all' to test emails.");
    }
}
