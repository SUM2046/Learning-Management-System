<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all courses that don't have modules
        $coursesWithoutModules = Course::whereDoesntHave('modules')->get();
        
        foreach ($coursesWithoutModules as $course) {
            // Create a default module for each course
            $module = Module::create([
                'course_id' => $course->id,
                'title' => 'Introduction to ' . $course->title,
                'description' => 'This module covers the basics of ' . $course->title,
                'order' => 1,
            ]);
            
            // Create sample lessons for each module
            $lessonTitles = [
                'Introduction and Overview',
                'Basic Concepts',
                'Practical Examples',
                'Advanced Topics',
                'Summary and Next Steps'
            ];
            
            foreach ($lessonTitles as $index => $title) {
                Lesson::create([
                    'module_id' => $module->id,
                    'title' => $title,
                    'content' => 'This lesson covers ' . strtolower($title) . ' in ' . $course->title,
                    'type' => 'text',
                    'order' => $index + 1,
                    'duration_minutes' => 30,
                ]);
            }
        }
        
        $this->command->info('Created modules and lessons for ' . $coursesWithoutModules->count() . ' courses');
    }
}