<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\Timetable;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\TimetableSlot;
use Illuminate\Console\Command;

class CreateTestLectureTypes extends Command
{
    protected $signature = 'lectures:create-test-types';
    protected $description = 'Create test lectures with different types (online, physical, hybrid)';

    public function handle()
    {
        $this->info('🔧 Creating Test Lectures with Different Types...');
        
        // Get existing data
        $course = Course::first();
        $teacher = Teacher::first();
        $timetable = Timetable::first();
        $lesson = \App\Models\Lesson::first(); // Get a lesson for lesson_id
        
        if (!$course || !$teacher || !$timetable) {
            $this->error('❌ Missing required data: Course, Teacher, or Timetable');
            return;
        }
        
        $this->info("📚 Using Course: {$course->title}");
        $this->info("👨‍🏫 Using Teacher: {$teacher->user->name}");
        $this->info("📅 Using Timetable: {$timetable->id}");
        
        // Create timetable slots for different days/times
        $slots = [
            ['day_of_week' => 'Monday', 'start_time' => '09:00:00', 'end_time' => '10:00:00'],
            ['day_of_week' => 'Tuesday', 'start_time' => '10:00:00', 'end_time' => '11:00:00'],
            ['day_of_week' => 'Wednesday', 'start_time' => '11:00:00', 'end_time' => '12:00:00'],
        ];
        
        $lectureTypes = ['online', 'physical', 'hybrid'];
        
        foreach ($lectureTypes as $index => $type) {
            $slot = $slots[$index];
            
            // Create or get timetable slot
            $timetableSlot = TimetableSlot::firstOrCreate([
                'timetable_id' => $timetable->id,
                'day_of_week' => $slot['day_of_week'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
            ]);
            
            // Update timetable with lecture type
            $timetable->update(['lecture_type' => $type]);
            
            // Create timetable lesson
            $lesson = TimetableLesson::create([
                'timetable_id' => $timetable->id,
                'course_id' => $course->id,
                'teacher_id' => $teacher->id,
                'timetable_slot_id' => $timetableSlot->id,
                'lesson_id' => $lesson ? $lesson->id : 1, // Use existing lesson or default
                'room' => $type === 'online' ? 'Zoom Meeting Room' : ($type === 'physical' ? 'Room 101' : 'Room 102'),
                'status' => 'scheduled',
                'notes' => "Test {$type} lecture",
            ]);
            
            $this->info("✅ Created {$type} lecture: {$lesson->id} ({$slot['day_of_week']} {$slot['start_time']})");
        }
        
        // Show summary
        $this->line("\n📊 Current Lecture Types:");
        $lessons = TimetableLesson::with('timetable')->get();
        foreach ($lessons as $lesson) {
            $type = $lesson->timetable->lecture_type ?? 'No type';
            $room = $lesson->room ?? 'No room';
            $this->line("Lesson {$lesson->id}: {$type} - {$room}");
        }
        
        $this->info("\n🎉 Test lectures created successfully!");
        $this->info("💡 Now test emails with: php artisan emails:debug your-email@example.com --type=all");
    }
}
