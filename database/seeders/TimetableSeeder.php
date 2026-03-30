<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Timetable;
use App\Models\TimetableSlot;
use App\Models\TimetableLesson;
use App\Models\Batch;
use App\Models\Semester;
use App\Models\Degree;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Teacher;
use App\Models\User;

class TimetableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing data
        $admin = User::where('role', 'admin')->first();
        $teacher = Teacher::first();
        $batch = Batch::first();
        $semester = Semester::first();
        $degree = Degree::first();
        $course = Course::first();
        $lesson = Lesson::first();

        if (!$admin || !$teacher || !$batch || !$semester || !$degree || !$course || !$lesson) {
            $this->command->warn('Required data not found. Please run the main DatabaseSeeder first.');
            return;
        }

        // Create a sample timetable
        $timetable = Timetable::create([
            'name' => 'Spring 2024 Timetable',
            'description' => 'Sample timetable for Spring 2024 semester',
            'batch_id' => $batch->id,
            'semester_id' => $semester->id,
            'degree_id' => $degree->id,
            'start_date' => now()->startOfMonth(),
            'end_date' => now()->addMonths(3)->endOfMonth(),
            'status' => 'active',
            'is_template' => false,
            'lecture_type' => 'physical',
            'settings' => [
                'working_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'holidays' => [],
            ],
            'created_by' => $admin->id,
        ]);

        // Create time slots for each working day
        $workingDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $timeSlots = [
            ['start_time' => '09:00', 'end_time' => '10:00', 'slot_name' => 'Period 1'],
            ['start_time' => '10:00', 'end_time' => '10:15', 'slot_name' => 'Break', 'is_break' => true],
            ['start_time' => '10:15', 'end_time' => '11:15', 'slot_name' => 'Period 2'],
            ['start_time' => '11:15', 'end_time' => '11:30', 'slot_name' => 'Break', 'is_break' => true],
            ['start_time' => '11:30', 'end_time' => '12:30', 'slot_name' => 'Period 3'],
            ['start_time' => '12:30', 'end_time' => '13:30', 'slot_name' => 'Lunch Break', 'is_break' => true],
            ['start_time' => '13:30', 'end_time' => '14:30', 'slot_name' => 'Period 4'],
            ['start_time' => '14:30', 'end_time' => '14:45', 'slot_name' => 'Break', 'is_break' => true],
            ['start_time' => '14:45', 'end_time' => '15:45', 'slot_name' => 'Period 5'],
        ];

        foreach ($workingDays as $day) {
            foreach ($timeSlots as $index => $slotData) {
                $slot = TimetableSlot::create([
                    'timetable_id' => $timetable->id,
                    'day_of_week' => $day,
                    'start_time' => $slotData['start_time'],
                    'end_time' => $slotData['end_time'],
                    'slot_name' => $slotData['slot_name'],
                    'slot_order' => $index,
                    'is_break' => $slotData['is_break'] ?? false,
                ]);

                // Create a lesson for non-break slots on Monday and Wednesday
                if (!$slot->is_break && in_array($day, ['Monday', 'Wednesday'])) {
                    TimetableLesson::create([
                        'timetable_id' => $timetable->id,
                        'timetable_slot_id' => $slot->id,
                        'course_id' => $course->id,
                        'lesson_id' => $lesson->id,
                        'teacher_id' => $teacher->id,
                        'room' => 'Room ' . ($index + 1),
                        'lesson_type' => 'lecture',
                        'max_students' => 30,
                        'notes' => 'Regular lecture session',
                        'status' => 'scheduled',
                    ]);
                }
            }
        }

        // Create a template timetable
        $templateTimetable = Timetable::create([
            'name' => 'Standard Template',
            'description' => 'Standard timetable template for reuse',
            'batch_id' => $batch->id,
            'semester_id' => $semester->id,
            'degree_id' => $degree->id,
            'start_date' => now()->startOfMonth(),
            'end_date' => now()->addMonths(3)->endOfMonth(),
            'status' => 'draft',
            'is_template' => true,
            'lecture_type' => 'hybrid',
            'settings' => [
                'working_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'holidays' => [],
            ],
            'created_by' => $admin->id,
        ]);

        // Create template slots
        foreach ($workingDays as $day) {
            foreach ($timeSlots as $index => $slotData) {
                TimetableSlot::create([
                    'timetable_id' => $templateTimetable->id,
                    'day_of_week' => $day,
                    'start_time' => $slotData['start_time'],
                    'end_time' => $slotData['end_time'],
                    'slot_name' => $slotData['slot_name'],
                    'slot_order' => $index,
                    'is_break' => $slotData['is_break'] ?? false,
                ]);
            }
        }

        $this->command->info('Timetable data seeded successfully!');
        $this->command->info('Created:');
        $this->command->info('- 1 Active timetable with lessons');
        $this->command->info('- 1 Template timetable');
        $this->command->info('- ' . count($workingDays) * count($timeSlots) . ' Time slots per timetable');
        $this->command->info('- Sample lessons for Monday and Wednesday');
    }
}