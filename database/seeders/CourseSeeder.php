<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Degree;
use App\Models\Teacher;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing degree and teacher
        $degree = Degree::first();
        $teacher = Teacher::first();

        if (!$degree || !$teacher) {
            $this->command->warn('Degree or Teacher not found. Please run the main DatabaseSeeder first.');
            return;
        }

        // Update existing course to be assigned to degree through course_degree_semester table
        $existingCourse = Course::whereDoesntHave('courseDegreeSemesters')->first();
        if ($existingCourse) {
            // Create course-degree-semester relationship
            \App\Models\CourseDegreeSemester::create([
                'course_id' => $existingCourse->id,
                'degree_id' => $degree->id,
                'semester_id' => \App\Models\Semester::first()->id ?? 1,
            ]);
            $this->command->info('Updated existing course with degree relationship');
        }

        // Create additional courses for the degree
        $courses = [
            [
                'title' => 'Advanced Laravel Development',
                'description' => 'Advanced concepts in Laravel framework',
                'teacher_id' => $teacher->id,
                'price' => 149.99,
                'status' => 'published',
            ],
            [
                'title' => 'Database Design with Laravel',
                'description' => 'Learn database design patterns with Laravel',
                'teacher_id' => $teacher->id,
                'price' => 199.99,
                'status' => 'published',
            ],
            [
                'title' => 'Laravel API Development',
                'description' => 'Building RESTful APIs with Laravel',
                'teacher_id' => $teacher->id,
                'price' => 179.99,
                'status' => 'published',
            ],
        ];

        foreach ($courses as $courseData) {
            $course = Course::firstOrCreate(
                ['title' => $courseData['title']],
                $courseData
            );
            
            // Create course-degree-semester relationship
            \App\Models\CourseDegreeSemester::firstOrCreate([
                'course_id' => $course->id,
                'degree_id' => $degree->id,
                'semester_id' => \App\Models\Semester::first()->id ?? 1,
            ]);
        }

        // Create a standalone course (no degree relationship)
        $standaloneCourse = Course::firstOrCreate(
            ['title' => 'Web Development Bootcamp'],
            [
                'title' => 'Web Development Bootcamp',
                'description' => 'Complete web development course',
                'teacher_id' => $teacher->id,
                'price' => 299.99,
                'status' => 'published',
            ]
        );

        $this->command->info('Courses seeded successfully!');
        $this->command->info('Created degree courses and standalone courses.');
    }
}