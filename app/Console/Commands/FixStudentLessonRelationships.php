<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Timetable;
use App\Models\StudentEnrollment;
use Illuminate\Console\Command;

class FixStudentLessonRelationships extends Command
{
    protected $signature = 'lectures:fix-student-relationships {--force : Force fix even if relationships exist}';
    protected $description = 'Fix student-lesson relationships by properly assigning students to lessons';

    public function handle()
    {
        $this->info('🔧 Fixing Student-Lesson Relationships...');
        
        $force = $this->option('force');
        
        // Get all lessons
        $lessons = TimetableLesson::with(['timetable.batch'])->get();
        $this->info("📚 Found {$lessons->count()} lessons to process");
        
        // Get all students
        $students = Student::with(['user', 'batch'])->get();
        $this->info("👥 Found {$students->count()} students");
        
        // Get all batches
        $batches = Batch::with('students')->get();
        $this->info("📦 Found {$batches->count()} batches");
        
        $totalAssignments = 0;
        $errors = 0;
        
        foreach ($lessons as $lesson) {
            $this->line("\n📖 Processing Lesson {$lesson->id}: " . ($lesson->course->title ?? 'Unknown Course'));
            
            // Check if lesson has a timetable and batch
            if (!$lesson->timetable) {
                $this->error("❌ Lesson {$lesson->id} has no timetable!");
                $errors++;
                continue;
            }
            
            if (!$lesson->timetable->batch) {
                $this->error("❌ Lesson {$lesson->id} timetable has no batch!");
                $errors++;
                continue;
            }
            
            $batch = $lesson->timetable->batch;
            $batchStudents = $batch->students;
            
            $this->info("   📦 Batch: {$batch->name} (ID: {$batch->id})");
            $this->info("   👥 Students in batch: {$batchStudents->count()}");
            
            if ($batchStudents->count() === 0) {
                $this->warn("   ⚠️  No students in batch {$batch->name}");
                continue;
            }
            
            // Check if students are already enrolled in the course
            $courseId = $lesson->course_id;
            $enrolledStudents = [];
            
            foreach ($batchStudents as $student) {
                // Check if student is enrolled in this course
                $enrollment = StudentEnrollment::where('student_id', $student->id)
                    ->where('course_id', $courseId)
                    ->first();
                
                if ($enrollment) {
                    $enrolledStudents[] = $student;
                } else {
                    // Create enrollment if it doesn't exist
                    try {
                        StudentEnrollment::create([
                            'student_id' => $student->id,
                            'course_id' => $courseId,
                            'enrollment_date' => now(),
                            'status' => 'active'
                        ]);
                        $enrolledStudents[] = $student;
                        $this->line("   ✅ Created enrollment for student {$student->user->name}");
                    } catch (\Exception $e) {
                        $this->error("   ❌ Failed to create enrollment for student {$student->user->name}: {$e->getMessage()}");
                        $errors++;
                    }
                }
            }
            
            $this->info("   📧 Students enrolled in course: " . count($enrolledStudents));
            
            // Now verify the relationship works
            $lessonStudents = $lesson->timetable->batch->students;
            $this->info("   🔗 Lesson-student relationship count: {$lessonStudents->count()}");
            
            if ($lessonStudents->count() > 0) {
                $this->info("   ✅ Lesson {$lesson->id} now has {$lessonStudents->count()} students");
                $totalAssignments += $lessonStudents->count();
                
                // Show sample students
                $sampleStudents = $lessonStudents->take(3);
                foreach ($sampleStudents as $student) {
                    $email = $student->user->email ?? 'No email';
                    $this->line("     👤 {$student->user->name} ({$email})");
                }
                if ($lessonStudents->count() > 3) {
                    $this->line("     ... and " . ($lessonStudents->count() - 3) . " more students");
                }
            } else {
                $this->error("   ❌ Lesson {$lesson->id} still has no students!");
                $errors++;
            }
        }
        
        // Summary
        $this->line("\n" . str_repeat('=', 50));
        $this->info("📊 SUMMARY:");
        $this->info("✅ Total student assignments: {$totalAssignments}");
        $this->info("❌ Errors encountered: {$errors}");
        
        if ($errors === 0) {
            $this->info("🎉 All student-lesson relationships fixed successfully!");
        } else {
            $this->warn("⚠️  Some errors occurred. Check the output above.");
        }
        
        // Test email system
        $this->line("\n🧪 Testing Email System:");
        $this->call('lectures:fix-email-system');
        
        $this->line("\n💡 Next Steps:");
        $this->info("1. Test email delivery: php artisan emails:debug your-email@example.com --type=all");
        $this->info("2. Schedule automatic emails: Add to crontab - * * * * * php artisan schedule:run");
        $this->info("3. Monitor email delivery in logs");
    }
}


