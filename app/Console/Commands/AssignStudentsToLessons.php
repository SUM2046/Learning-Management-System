<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Timetable;
use App\Models\StudentEnrollment;
use Illuminate\Console\Command;

class AssignStudentsToLessons extends Command
{
    protected $signature = 'lectures:assign-students {--force : Force assignment even if relationships exist}';
    protected $description = 'Assign all students to lessons by fixing batch-student relationships';

    public function handle()
    {
        $this->info('🔧 Assigning Students to Lessons...');
        
        $force = $this->option('force');
        
        // Get all data
        $lessons = TimetableLesson::with(['timetable.batch', 'course'])->get();
        $students = Student::with(['user', 'batch'])->get();
        $batches = Batch::with('students')->get();
        
        $this->info("📚 Lessons: {$lessons->count()}");
        $this->info("👥 Students: {$students->count()}");
        $this->info("📦 Batches: {$batches->count()}");
        
        // First, let's see which batches have students
        $this->line("\n📊 Current Batch-Student Status:");
        foreach ($batches as $batch) {
            $studentCount = $batch->students->count();
            $this->info("Batch {$batch->id} ({$batch->name}): {$studentCount} students");
        }
        
        // Find the batch used by lessons
        $lessonBatch = null;
        foreach ($lessons as $lesson) {
            if ($lesson->timetable && $lesson->timetable->batch) {
                $lessonBatch = $lesson->timetable->batch;
                break;
            }
        }
        
        if (!$lessonBatch) {
            $this->error("❌ No batch found for lessons!");
            return;
        }
        
        $this->info("\n🎯 Target Batch: {$lessonBatch->name} (ID: {$lessonBatch->id})");
        $this->info("Current students in target batch: {$lessonBatch->students->count()}");
        
        // If the target batch has no students, assign all students to it
        if ($lessonBatch->students->count() === 0) {
            $this->info("\n🔧 Assigning all students to batch {$lessonBatch->name}...");
            
            $assignedCount = 0;
            foreach ($students as $student) {
                // Update student's batch_id
                $student->update(['batch_id' => $lessonBatch->id]);
                $assignedCount++;
                $this->line("   ✅ Assigned {$student->user->name} to batch {$lessonBatch->name}");
            }
            
            $this->info("✅ Assigned {$assignedCount} students to batch {$lessonBatch->name}");
        } else {
            $this->info("✅ Batch {$lessonBatch->name} already has {$lessonBatch->students->count()} students");
        }
        
        // Refresh the batch to get updated students
        $lessonBatch->refresh();
        $lessonBatch->load('students');
        
        $this->info("\n📧 Updated Batch Status:");
        $this->info("Batch {$lessonBatch->name} now has {$lessonBatch->students->count()} students");
        
        // Now ensure all students are enrolled in the course
        $courseId = $lessons->first()->course_id;
        $courseTitle = $lessons->first()->course->title ?? 'Unknown Course';
        
        $this->info("\n📚 Ensuring students are enrolled in course: {$courseTitle}");
        
        $enrolledCount = 0;
        foreach ($lessonBatch->students as $student) {
            // Check if student is already enrolled
            $enrollment = StudentEnrollment::where('student_id', $student->id)
                ->where('course_id', $courseId)
                ->first();
            
            if (!$enrollment) {
                try {
                    StudentEnrollment::create([
                        'student_id' => $student->id,
                        'course_id' => $courseId,
                        'enrollment_date' => now(),
                        'status' => 'active'
                    ]);
                    $enrolledCount++;
                    $this->line("   ✅ Enrolled {$student->user->name} in {$courseTitle}");
                } catch (\Exception $e) {
                    $this->error("   ❌ Failed to enroll {$student->user->name}: {$e->getMessage()}");
                }
            } else {
                $this->line("   ✅ {$student->user->name} already enrolled in {$courseTitle}");
            }
        }
        
        if ($enrolledCount > 0) {
            $this->info("✅ Enrolled {$enrolledCount} new students in {$courseTitle}");
        }
        
        // Now test the lesson-student relationships
        $this->line("\n🧪 Testing Lesson-Student Relationships:");
        
        $totalStudents = 0;
        foreach ($lessons as $lesson) {
            $students = $lesson->timetable->batch->students;
            $totalStudents += $students->count();
            
            $this->info("Lesson {$lesson->id} (" . ($lesson->course->title ?? 'Unknown') . "): {$students->count()} students");
            
            if ($students->count() > 0) {
                // Show sample students
                $sampleStudents = $students->take(3);
                foreach ($sampleStudents as $student) {
                    $email = $student->user->email ?? 'No email';
                    $this->line("   👤 {$student->user->name} ({$email})");
                }
                if ($students->count() > 3) {
                    $this->line("   ... and " . ($students->count() - 3) . " more students");
                }
            }
        }
        
        // Summary
        $this->line("\n" . str_repeat('=', 50));
        $this->info("📊 SUMMARY:");
        $this->info("✅ Total student-lesson relationships: {$totalStudents}");
        $this->info("✅ Students assigned to batch: {$lessonBatch->students->count()}");
        $this->info("✅ Students enrolled in course: " . StudentEnrollment::where('course_id', $courseId)->count());
        
        if ($totalStudents > 0) {
            $this->info("🎉 Student-lesson relationships fixed successfully!");
            $this->info("📧 Emails will now be sent to {$totalStudents} students per lesson");
        } else {
            $this->error("❌ No student-lesson relationships found!");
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
