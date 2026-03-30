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

class ComprehensiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User (only if doesn't exist)
        $admin = User::firstOrCreate(
            ['email' => 'admin@lms.com'],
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
                ['email' => "teacher{$i}@lms.com"],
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

        // Create Semesters (4 years, 2 semesters each = 8 semesters)
        $semesters = [];
        for ($year = 1; $year <= 4; $year++) {
            for ($sem = 1; $sem <= 2; $sem++) {
                $semester = Semester::firstOrCreate(
                    ['name' => "Semester {$sem}", 'semester_number' => $sem, 'degree_id' => $degrees[0]->id],
                    []
                );
                $semesters[] = $semester;
            }
        }

        // Create 1 Batch per degree
        $batches = [];
        foreach ($degrees as $index => $degree) {
            $batch = Batch::firstOrCreate(
                ['batch_id' => "BATCH" . ($index + 1) . date('Y'), 'degree_id' => $degree->id],
                []
            );
            $batches[] = $batch;
        }

        // Create Courses for each degree and semester
        $courses = [];
        $courseTemplates = [
            'Computer Science' => [
                'Programming Fundamentals', 'Data Structures', 'Algorithms', 'Database Systems',
                'Software Engineering', 'Computer Networks', 'Operating Systems', 'Web Development',
                'Machine Learning', 'Artificial Intelligence', 'Computer Graphics', 'Cybersecurity'
            ],
            'Mathematics' => [
                'Calculus I', 'Calculus II', 'Linear Algebra', 'Discrete Mathematics',
                'Probability Theory', 'Statistics', 'Number Theory', 'Differential Equations',
                'Abstract Algebra', 'Real Analysis', 'Complex Analysis', 'Topology'
            ],
            'Physics' => [
                'Mechanics', 'Thermodynamics', 'Electromagnetism', 'Quantum Mechanics',
                'Optics', 'Modern Physics', 'Statistical Mechanics', 'Solid State Physics',
                'Nuclear Physics', 'Particle Physics', 'Astrophysics', 'Mathematical Physics'
            ]
        ];

        foreach ($degrees as $degreeIndex => $degree) {
            $degreeName = ['Computer Science', 'Mathematics', 'Physics'][$degreeIndex];
            $courseList = $courseTemplates[$degreeName];
            
            foreach ($semesters as $semesterIndex => $semester) {
                // Assign 2-3 courses per semester
                $coursesPerSemester = rand(2, 3);
                $selectedCourses = array_slice($courseList, $semesterIndex * 2, $coursesPerSemester);
                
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

        // Create 10 Students (all in the same batch for testing)
        $students = [];
        $batch = $batches[0]; // All students in first batch
        
        for ($i = 1; $i <= 10; $i++) {
            $user = User::firstOrCreate(
                ['email' => "student{$i}@lms.com"],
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
                    'batch_id' => $batch->id,
                    'enrollment_date' => now(),
                ]
            );

            // Enroll student in batch (only if not already enrolled)
            StudentEnrollment::firstOrCreate([
                'student_id' => $student->id,
                'batch_id' => $batch->id,
            ], [
                'enrollment_date' => now(),
                'status' => 'active',
            ]);

            $students[] = $student;
        }

        // Create Assignments and Exams for courses
        foreach ($courses as $course) {
            // Create 2-3 assignments per course
            for ($i = 1; $i <= rand(2, 3); $i++) {
                $assignment = Assignment::create([
                    'title' => "Assignment {$i} - {$course->title}",
                    'description' => "Assignment {$i} for {$course->title}",
                    'course_id' => $course->id,
                    'teacher_id' => $course->teacher_id,
                    'max_points' => rand(50, 100),
                    'due_date' => now()->addDays(rand(7, 30)),
                    'start_date' => now()->subDays(rand(1, 7)),
                    'allow_late_submission' => rand(0, 1),
                    'late_submission_penalty' => rand(5, 20),
                    'status' => 'published',
                ]);

                // Create submissions for some students
                foreach (array_slice($students, 0, rand(5, 8)) as $student) {
                    $submission = Submission::create([
                        'assignment_id' => $assignment->id,
                        'student_id' => $student->id,
                        'submitted_at' => now()->subDays(rand(1, 10)),
                        'file_path' => 'assignments/sample.pdf',
                        'status' => 'submitted',
                        'final_grade' => rand(40, 95),
                        'feedback' => 'Good work!',
                    ]);
                }
            }

            // Create 1-2 exams per course
            for ($i = 1; $i <= rand(1, 2); $i++) {
                $exam = Exam::create([
                    'title' => "Exam {$i} - {$course->title}",
                    'description' => "Exam {$i} for {$course->title}",
                    'course_id' => $course->id,
                    'teacher_id' => $course->teacher_id,
                    'max_points' => rand(80, 120),
                    'exam_type' => ['physical', 'online'][rand(0, 1)],
                    'location' => $course->title . ' Hall',
                    'start_time' => now()->addDays(rand(15, 45)),
                    'end_time' => now()->addDays(rand(15, 45))->addHours(2),
                    'status' => 'published',
                ]);

                // Create exam submissions for some students
                foreach (array_slice($students, 0, rand(6, 9)) as $student) {
                    $submission = ExamSubmission::create([
                        'exam_id' => $exam->id,
                        'student_id' => $student->id,
                        'submitted_at' => now()->subDays(rand(1, 5)),
                        'file_path' => 'exams/sample.pdf',
                        'status' => 'submitted',
                        'final_grade' => rand(35, 90),
                        'feedback' => 'Well done!',
                    ]);
                }
            }
        }

        $this->command->info('Comprehensive seeder completed successfully!');
        $this->command->info('Created:');
        $this->command->info('- 1 Admin user');
        $this->command->info('- 5 Teachers');
        $this->command->info('- 3 Degrees');
        $this->command->info('- 8 Semesters');
        $this->command->info('- 3 Batches');
        $this->command->info('- ' . count($courses) . ' Courses');
        $this->command->info('- 10 Students (all in same batch)');
        $this->command->info('- Multiple Assignments and Exams with submissions');
    }
}
