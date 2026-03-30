<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Degree;
use App\Models\Semester;
use App\Models\Batch;
use App\Models\Course;
use App\Models\CourseDegreeSemester;
use App\Models\StudentEnrollment;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\ExamSubmission;
use Illuminate\Support\Facades\Hash;

class ResultsTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting Results Test Seeder...');

        // Create Test Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Test Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create 5 Test Teachers
        $teachers = [];
        for ($i = 1; $i <= 5; $i++) {
            $user = User::firstOrCreate(
                ['email' => "teacher{$i}@test.com"],
                [
                    'name' => "Test Teacher {$i}",
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                ]
            );

            $teacher = Teacher::firstOrCreate(
                ['teacher_id' => 'TEST' . str_pad($i, 3, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'department' => ['Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Biology'][$i - 1],
                    'specialization' => 'PhD in ' . ['Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Biology'][$i - 1],
                    'hire_date' => now()->subYears(rand(1, 10)),
                ]
            );

            $teachers[] = $teacher;
        }

        // Create 3 Test Degrees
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

        // Create Test Semesters (2 semesters for each degree)
        $semesters = [];
        foreach ($degrees as $degreeIndex => $degree) {
            for ($sem = 1; $sem <= 2; $sem++) {
                $semester = Semester::firstOrCreate(
                    ['name' => "Semester {$sem}", 'semester_number' => $sem, 'degree_id' => $degree->id],
                    []
                );
                $semesters[] = $semester;
            }
        }

        // Create Test Batches (1 per degree)
        $batches = [];
        foreach ($degrees as $index => $degree) {
            $batch = Batch::firstOrCreate(
                ['batch_id' => "TEST" . ($index + 1) . date('Y'), 'degree_id' => $degree->id],
                []
            );
            $batches[] = $batch;
        }

        // Create Test Courses
        $courses = [];
        $courseTemplates = [
            'Computer Science' => [
                'Programming Fundamentals', 'Data Structures', 'Algorithms', 'Database Systems',
                'Software Engineering', 'Computer Networks', 'Operating Systems', 'Web Development'
            ],
            'Mathematics' => [
                'Calculus I', 'Calculus II', 'Linear Algebra', 'Discrete Mathematics',
                'Probability Theory', 'Statistics', 'Number Theory', 'Differential Equations'
            ],
            'Physics' => [
                'Mechanics', 'Thermodynamics', 'Electromagnetism', 'Quantum Mechanics',
                'Optics', 'Modern Physics', 'Statistical Mechanics', 'Solid State Physics'
            ]
        ];

        foreach ($degrees as $degreeIndex => $degree) {
            $degreeName = ['Computer Science', 'Mathematics', 'Physics'][$degreeIndex];
            $courseList = $courseTemplates[$degreeName];
            
            // Get semesters for this degree
            $degreeSemesters = Semester::where('degree_id', $degree->id)->get();
            
            foreach ($degreeSemesters as $semesterIndex => $semester) {
                // Assign 2 courses per semester
                $coursesPerSemester = 2;
                $startIndex = $semesterIndex * $coursesPerSemester;
                $selectedCourses = array_slice($courseList, $startIndex, $coursesPerSemester);
                
                foreach ($selectedCourses as $courseName) {
                    $teacher = $teachers[array_rand($teachers)];
                    
                    $course = Course::create([
                        'title' => $courseName,
                        'description' => "Comprehensive study of {$courseName}",
                        'credits' => rand(3, 4),
                        'teacher_id' => $teacher->id,
                        'individual_price' => rand(100, 500),
                        'status' => 'published',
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

        // Create 10 Test Students (all in the first batch for testing)
        $students = [];
        $batch = $batches[0]; // All students in first batch
        
        for ($i = 1; $i <= 10; $i++) {
            $user = User::firstOrCreate(
                ['email' => "student{$i}@test.com"],
                [
                    'name' => "Test Student {$i}",
                    'password' => Hash::make('password'),
                    'role' => 'student',
                ]
            );

            $student = Student::firstOrCreate(
                ['student_id' => 'TEST' . str_pad($i, 4, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'batch_id' => $batch->id,
                    'enrollment_date' => now(),
                ]
            );

            // Enroll student in batch (only if not already enrolled)
            StudentEnrollment::firstOrCreate([
                'student_id' => $student->id,
                'batch_id' => $batch->id,
            ], [
                'degree_id' => $batch->degree_id,
                'enrollment_date' => now(),
                'status' => 'active',
            ]);

            $students[] = $student;
        }

        // Create Test Assignments and Exams for courses
        foreach ($courses as $course) {
            // Create 2 assignments per course
            for ($i = 1; $i <= 2; $i++) {
                $assignment = Assignment::create([
                    'title' => "Assignment {$i} - {$course->title}",
                    'description' => "Assignment {$i} for {$course->title}",
                    'course_id' => $course->id,
                    'teacher_id' => $course->teacher_id,
                    'max_points' => rand(50, 100),
                    'due_date' => now()->addDays(rand(7, 30)),
                    'start_date' => now()->subDays(rand(1, 7)),
                    'allow_late_submission' => rand(0, 1),
                    'status' => 'published',
                ]);

                // Create submissions for 6-8 students with random grades
                $submittingStudents = array_slice($students, 0, rand(6, 8));
                foreach ($submittingStudents as $student) {
                    $submission = Submission::create([
                        'assignment_id' => $assignment->id,
                        'student_id' => $student->id,
                        'submitted_at' => now()->subDays(rand(1, 10)),
                        'file_path' => 'assignments/test.pdf',
                        'status' => 'submitted',
                        'final_grade' => rand(40, 95),
                        'feedback' => 'Good work!',
                    ]);
                }
            }

            // Create 1 exam per course
            $exam = Exam::create([
                'title' => "Final Exam - {$course->title}",
                'description' => "Final exam for {$course->title}",
                'course_id' => $course->id,
                'teacher_id' => $course->teacher_id,
                'max_points' => rand(80, 120),
                'location' => $course->title . ' Hall',
                'start_time' => now()->addDays(rand(15, 45)),
                'end_time' => now()->addDays(rand(15, 45))->addHours(2),
                'status' => 'published',
            ]);

            // Create exam submissions for 7-9 students with random grades
            $submittingStudents = array_slice($students, 0, rand(7, 9));
            foreach ($submittingStudents as $student) {
                $submission = ExamSubmission::create([
                    'exam_id' => $exam->id,
                    'student_id' => $student->id,
                    'submitted_at' => now()->subDays(rand(1, 5)),
                    'file_path' => 'exams/test.pdf',
                    'status' => 'submitted',
                    'final_grade' => rand(35, 90),
                    'feedback' => 'Well done!',
                ]);
            }
        }

        $this->command->info('Results Test Seeder completed successfully!');
        $this->command->info('Created:');
        $this->command->info('- 1 Test Admin user (admin@test.com)');
        $this->command->info('- 5 Test Teachers (teacher1@test.com to teacher5@test.com)');
        $this->command->info('- 3 Test Degrees');
        $this->command->info('- 6 Test Semesters (2 per degree)');
        $this->command->info('- 3 Test Batches');
        $this->command->info('- ' . count($courses) . ' Test Courses');
        $this->command->info('- 10 Test Students (all in same batch)');
        $this->command->info('- Multiple Assignments and Exams with submissions');
        $this->command->info('');
        $this->command->info('Test Login Credentials:');
        $this->command->info('Admin: admin@test.com / password');
        $this->command->info('Teachers: teacher1@test.com to teacher5@test.com / password');
        $this->command->info('Students: student1@test.com to student10@test.com / password');
    }
}
