<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@lms.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Instructors
        $instructor1 = User::create([
            'name'     => 'John Instructor',
            'email'    => 'instructor@lms.test',
            'password' => Hash::make('password'),
            'role'     => 'instructor',
        ]);

        $instructor2 = User::create([
            'name'     => 'Jane Smith',
            'email'    => 'jane@lms.test',
            'password' => Hash::make('password'),
            'role'     => 'instructor',
        ]);

        // Students
        $student1 = User::create([
            'name'     => 'Alice Student',
            'email'    => 'student@lms.test',
            'password' => Hash::make('password'),
            'role'     => 'student',
        ]);

        $student2 = User::create([
            'name'     => 'Bob Learner',
            'email'    => 'bob@lms.test',
            'password' => Hash::make('password'),
            'role'     => 'student',
        ]);

        // Courses
        $course1 = Course::create([
            'title'         => 'Introduction to Laravel',
            'description'   => 'Learn the fundamentals of the Laravel PHP framework. This course covers routing, controllers, models, migrations, Blade templating, and more.',
            'category'      => 'Web Development',
            'level'         => 'beginner',
            'instructor_id' => $instructor1->id,
            'status'        => 'published',
        ]);

        $course2 = Course::create([
            'title'         => 'Advanced PHP Patterns',
            'description'   => 'Deep dive into design patterns and advanced PHP concepts. Covers SOLID principles, dependency injection, repositories, and more.',
            'category'      => 'Backend Development',
            'level'         => 'advanced',
            'instructor_id' => $instructor1->id,
            'status'        => 'published',
        ]);

        $course3 = Course::create([
            'title'         => 'JavaScript for Beginners',
            'description'   => 'Start your journey with JavaScript. Learn variables, functions, DOM manipulation, events, and basic ES6+ features.',
            'category'      => 'Frontend Development',
            'level'         => 'beginner',
            'instructor_id' => $instructor2->id,
            'status'        => 'published',
        ]);

        $course4 = Course::create([
            'title'         => 'Database Design & MySQL',
            'description'   => 'Master relational database design, normalization, and MySQL. Learn to write efficient queries and optimize performance.',
            'category'      => 'Databases',
            'level'         => 'intermediate',
            'instructor_id' => $instructor2->id,
            'status'        => 'draft',
        ]);

        // Enrollments
        Enrollment::create(['user_id' => $student1->id, 'course_id' => $course1->id, 'status' => 'active',    'progress' => 65]);
        Enrollment::create(['user_id' => $student1->id, 'course_id' => $course3->id, 'status' => 'completed', 'progress' => 100]);
        Enrollment::create(['user_id' => $student2->id, 'course_id' => $course1->id, 'status' => 'active',    'progress' => 30]);
        Enrollment::create(['user_id' => $student2->id, 'course_id' => $course2->id, 'status' => 'active',    'progress' => 20]);
    }
}
