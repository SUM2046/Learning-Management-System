<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Degree;
use App\Models\Semester;
use App\Models\Batch;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Course;
use App\Models\CourseDegreeSemester;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Submission;

class ComprehensiveResultsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create 5 Teachers
        $teachers = [];
        for ($i = 1; $i <= 5; $i++) {
            $user = User::firstOrCreate(
                ['email' => "teacher{$i}@test.com"],
                [
                    'name' => "Teacher {$i}",
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                ]
            );

            $teacher = Teacher::firstOrCreate(
                ['teacher_id' => 'T' . str_pad($i, 3, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'department' => ['Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Biology'][$i - 1],
                    'specialization' => 'PhD in ' . ['Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Biology'][$i - 1],
                    'hire_date' => now()->subYears(rand(1, 10)),
                ]
            );
            $teachers[] = $teacher;
        }

        // Create 3 Degrees
        $degrees = [];
        $degreeNames = ['Bachelor of Computer Science', 'Bachelor of Mathematics', 'Bachelor of Physics'];
        
        for ($i = 0; $i < 3; $i++) {
            $degree = Degree::firstOrCreate(
                ['name' => $degreeNames[$i]],
                [
                    'duration_years' => 4,
                    'price' => rand(10000, 50000),
                ]
            );
            $degrees[] = $degree;
        }

        // Create Semesters for each degree (8 semesters total - 4 years, 2 per year)
        $semesters = [];
        foreach ($degrees as $degree) {
            for ($sem = 1; $sem <= 8; $sem++) {
                $semester = Semester::firstOrCreate(
                    ['name' => "Semester {$sem}", 'semester_number' => $sem, 'degree_id' => $degree->id],
                    []
                );
                $semesters[] = $semester;
            }
        }

        // Create Batches (one batch per degree)
        $batches = [];
        foreach ($degrees as $index => $degree) {
            $batch = Batch::firstOrCreate(
                ['batch_id' => "BATCH" . ($index + 1) . date('Y'), 'degree_id' => $degree->id],
                []
            );
            $batches[] = $batch;
        }

        // Create 10 Students (all in the first batch for testing)
        $students = [];
        for ($i = 1; $i <= 10; $i++) {
            $user = User::firstOrCreate(
                ['email' => "student{$i}@test.com"],
                [
                    'name' => "Student {$i}",
                    'password' => Hash::make('password'),
                    'role' => 'student',
                ]
            );

            $student = Student::firstOrCreate(
                ['student_id' => 'S' . str_pad($i, 4, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'batch_id' => $batches[0]->id, // All students in first batch
                    'enrollment_date' => now(),
                ]
            );
            $students[] = $student;
        }

        // Create Student Enrollments
        foreach ($students as $student) {
            StudentEnrollment::firstOrCreate([
                'student_id' => $student->id,
                'batch_id' => $student->batch_id,
            ], [
                'degree_id' => $batches[0]->degree_id,
                'enrollment_date' => now(),
                'status' => 'active',
            ]);
        }

        // Create Courses for each degree and semester
        $courses = [];
        foreach ($degrees as $degreeIndex => $degree) {
            $degreeSemesters = Semester::where('degree_id', $degree->id)->get();
            
            foreach ($degreeSemesters as $semester) {
                // Create 2-3 courses per semester
                $courseCount = rand(2, 3);
                for ($c = 1; $c <= $courseCount; $c++) {
                    $course = Course::create([
                        'title' => "Course {$c} - {$degree->name} - {$semester->name}",
                        'description' => "Description for Course {$c} in {$degree->name} {$semester->name}",
                        'credits' => rand(2, 4),
                        'teacher_id' => $teachers[rand(0, 4)]->id,
                        'price' => rand(1000, 5000),
                    ]);

                    // Link course to degree and semester
                    CourseDegreeSemester::create([
                        'course_id' => $course->id,
                        'degree_id' => $degree->id,
                        'semester_id' => $semester->id,
                    ]);

                    $courses[] = $course;
                }
            }
        }

        // Create Assignments for each course
        foreach ($courses as $course) {
            // Create 2-3 assignments per course
            $assignmentCount = rand(2, 3);
            for ($a = 1; $a <= $assignmentCount; $a++) {
                $assignment = Assignment::create([
                    'title' => "Assignment {$a} - {$course->title}",
                    'description' => "Assignment {$a} for {$course->title}",
                    'course_id' => $course->id,
                    'teacher_id' => $course->teacher_id,
                    'max_points' => rand(50, 100),
                    'due_date' => now()->addDays(rand(7, 30)),
                    'start_date' => now()->subDays(rand(1, 7)),
                    'allow_late_submission' => rand(0, 1),
                    'status' => 'published',
                ]);

                // Create submissions for some students
                foreach ($students as $student) {
                    if (rand(0, 1)) { // 50% chance of submission
                        $submission = Submission::create([
                            'assignment_id' => $assignment->id,
                            'student_id' => $student->id,
                            'content' => "Submission content for {$student->name}",
                            'submitted_at' => now()->subDays(rand(1, 10)),
                            'status' => 'submitted',
                        ]);

                        // Grade some submissions
                        if (rand(0, 1)) { // 50% chance of being graded
                            $grade = rand(40, 100);
                            $submission->update([
                                'grade' => $grade,
                                'final_grade' => $grade,
                                'remarks' => $grade >= 50 ? 'Pass' : 'Fail',
                                'graded_at' => now(),
                                'status' => 'graded',
                            ]);
                        }
                    }
                }
            }
        }

        // Create Exams for each course
        foreach ($courses as $course) {
            // Create 1-2 exams per course
            $examCount = rand(1, 2);
            for ($e = 1; $e <= $examCount; $e++) {
                $exam = Exam::create([
                    'title' => "Exam {$e} - {$course->title}",
                    'description' => "Exam {$e} for {$course->title}",
                    'course_id' => $course->id,
                    'teacher_id' => $course->teacher_id,
                    'max_points' => rand(80, 120),
                    'location' => $course->title . ' Hall',
                    'start_time' => now()->addDays(rand(15, 45)),
                    'end_time' => now()->addDays(rand(15, 45))->addHours(2),
                    'status' => 'published',
                ]);

                // Create submissions for some students
                foreach ($students as $student) {
                    if (rand(0, 1)) { // 50% chance of submission
                        $examSubmission = \App\Models\ExamSubmission::create([
                            'exam_id' => $exam->id,
                            'student_id' => $student->id,
                            'submitted_at' => now()->subDays(rand(1, 5)),
                            'status' => 'submitted',
                        ]);

                        // Grade some submissions
                        if (rand(0, 1)) { // 50% chance of being graded
                            $grade = rand(30, 100);
                            $examSubmission->update([
                                'grade' => $grade,
                                'final_grade' => $grade,
                                'graded_at' => now(),
                                'status' => 'graded',
                            ]);
                        }
                    }
                }
            }
        }

        $this->command->info('Comprehensive Results Seeder completed successfully!');
        $this->command->info('Created:');
        $this->command->info('- 1 Admin user');
        $this->command->info('- 5 Teachers');
        $this->command->info('- 3 Degrees');
        $this->command->info('- 24 Semesters (8 per degree)');
        $this->command->info('- 3 Batches');
        $this->command->info('- 10 Students (all in first batch)');
        $this->command->info('- ' . count($courses) . ' Courses');
        $this->command->info('- Multiple Assignments and Exams with submissions and grades');
    }
}
