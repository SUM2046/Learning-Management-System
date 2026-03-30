<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TimetableLesson;
use App\Models\Timetable;
use App\Models\TimetableSlot;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Teacher;

class TimetableLessonSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get existing data
        $timetable = Timetable::first();
        $slot = TimetableSlot::first();
        $course = Course::first();
        $lesson = Lesson::first();
        $teacher = Teacher::first();

        if (!$timetable || !$slot || !$course || !$lesson || !$teacher) {
            $this->command->info('Required data not found. Please run other seeders first.');
            return;
        }

        // Create timetable lessons with different types
        $lessonTypes = ['lecture', 'lab', 'tutorial', 'seminar'];
        
        foreach ($lessonTypes as $index => $lessonType) {
            TimetableLesson::create([
                'timetable_id' => $timetable->id,
                'timetable_slot_id' => $slot->id,
                'course_id' => $course->id,
                'lesson_id' => $lesson->id,
                'teacher_id' => $teacher->id,
                'room' => 'Room ' . ($index + 1),
                'lesson_type' => $lessonType,
                'status' => 'scheduled',
                'notes' => "This is a {$lessonType} lesson for testing purposes.",
            ]);
        }

        $this->command->info('Timetable lessons seeded successfully!');
    }
}