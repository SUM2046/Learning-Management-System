<?php

namespace App\Console\Commands;

use App\Models\TimetableLesson;
use Illuminate\Console\Command;

class ManageLessonStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lessons:manage-status {action} {lesson_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage lesson status (start, end, list)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');
        $lessonId = $this->argument('lesson_id');
        
        switch ($action) {
            case 'list':
                $this->listLessons();
                break;
            case 'start':
                if ($lessonId) {
                    $this->startLesson($lessonId);
                } else {
                    $this->error('Please provide lesson ID');
                }
                break;
            case 'end':
                if ($lessonId) {
                    $this->endLesson($lessonId);
                } else {
                    $this->error('Please provide lesson ID');
                }
                break;
            default:
                $this->error('Invalid action. Use: list, start, or end');
        }
    }
    
    private function listLessons()
    {
        $lessons = TimetableLesson::with(['course', 'teacher.user', 'slot'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        $this->info('Recent Lessons:');
        $this->table(
            ['ID', 'Course', 'Teacher', 'Status', 'Start Time', 'End Time'],
            $lessons->map(function($lesson) {
                return [
                    $lesson->id,
                    $lesson->course->title ?? 'N/A',
                    $lesson->teacher->user->name ?? 'N/A',
                    $lesson->status,
                    $lesson->slot->start_time ?? 'N/A',
                    $lesson->slot->end_time ?? 'N/A'
                ];
            })
        );
    }
    
    private function startLesson($lessonId)
    {
        $lesson = TimetableLesson::find($lessonId);
        
        if (!$lesson) {
            $this->error('Lesson not found');
            return;
        }
        
        $lesson->startLesson();
        $this->info("Lesson {$lessonId} started successfully");
    }
    
    private function endLesson($lessonId)
    {
        $lesson = TimetableLesson::find($lessonId);
        
        if (!$lesson) {
            $this->error('Lesson not found');
            return;
        }
        
        $lesson->endLesson();
        $this->info("Lesson {$lessonId} ended successfully");
    }
}


