<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\TimetableLesson;
use App\Models\TimetableAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TimetableController extends Controller
{
    /**
     * Display student's timetable
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Get student's batch IDs
        $batchIds = $student->studentEnrollments()->pluck('batch_id')->toArray();
        
        // Get timetable lessons for student's batches
        $timetableLessons = TimetableLesson::whereHas('timetable', function($query) use ($batchIds) {
                $query->whereIn('batch_id', $batchIds)
                      ->where('status', 'active');
            })
            ->with(['course', 'teacher.user', 'slot', 'timetable'])
            ->orderBy('actual_start_time')
            ->get();

        // Group lessons by day
        $lessonsByDay = $this->groupLessonsByDay($timetableLessons);

        // Get today's classes
        $todayClasses = $this->getTodayClasses($student);

        // Get upcoming classes
        $upcomingClasses = $this->getUpcomingClasses($student);

        // Get student's attendance records for today's classes
        $attendanceRecords = TimetableAttendance::where('student_id', $student->id)
            ->whereIn('timetable_lesson_id', $todayClasses->pluck('id'))
            ->pluck('timetable_lesson_id')
            ->toArray();

        return view('student.timetable.index', compact(
            'lessonsByDay',
            'todayClasses',
            'upcomingClasses',
            'attendanceRecords'
        ));
    }

    /**
     * Show today's schedule
     */
    public function today()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $todayClasses = $this->getTodayClasses($student);

        // Get student's attendance records for today's classes
        $attendanceRecords = TimetableAttendance::where('student_id', $student->id)
            ->whereIn('timetable_lesson_id', $todayClasses->pluck('id'))
            ->pluck('timetable_lesson_id')
            ->toArray();

        return view('student.timetable.today', compact('todayClasses', 'attendanceRecords'));
    }

    /**
     * Show upcoming classes
     */
    public function upcoming()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $upcomingClasses = $this->getUpcomingClasses($student);

        return view('student.timetable.upcoming', compact('upcomingClasses'));
    }

    /**
     * Show class history
     */
    public function history()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $batchIds = $student->studentEnrollments()->pluck('batch_id')->toArray();
        
        $pastClasses = TimetableLesson::whereHas('timetable', function($query) use ($batchIds) {
                $query->whereIn('batch_id', $batchIds)
                      ->where('status', 'active');
            })
            ->where(function($query) {
                $query->where('actual_end_time', '<', now())
                      ->orWhere(function($q) {
                          $q->whereNull('actual_end_time')
                            ->whereHas('slot', function($slotQuery) {
                                $slotQuery->where('end_time', '<', now());
                            });
                      });
            })
            ->with(['course', 'teacher.user', 'slot', 'timetable', 'attendances' => function($query) use ($student) {
                $query->where('student_id', $student->id);
            }])
            ->orderBy('actual_start_time', 'desc')
            ->paginate(20);

        return view('student.timetable.history', compact('pastClasses'));
    }

    /**
     * Show specific lesson details
     */
    public function show(TimetableLesson $timetableLesson)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this lesson's batch
        $batchIds = $student->studentEnrollments()->pluck('batch_id')->toArray();
        
        if (!in_array($timetableLesson->timetable->batch_id, $batchIds)) {
            abort(403, 'You are not enrolled in this class.');
        }

        // Get student's attendance for this lesson
        $attendance = TimetableAttendance::where('student_id', $student->id)
            ->where('timetable_lesson_id', $timetableLesson->id)
            ->first();

        // Load relationships
        $timetableLesson->load(['course', 'teacher.user', 'slot', 'timetable', 'attendances.student.user']);

        return view('student.timetable.show', compact('timetableLesson', 'attendance'));
    }

    /**
     * Get timetable data for calendar
     */
    public function getCalendarData(Request $request)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return response()->json(['error' => 'Student profile not found.'], 400);
        }

        $startDate = $request->get('start', now()->startOfMonth());
        $endDate = $request->get('end', now()->endOfMonth());

        $batchIds = $student->studentEnrollments()->pluck('batch_id')->toArray();
        
        $timetableLessons = TimetableLesson::whereHas('timetable', function($query) use ($batchIds) {
                $query->whereIn('batch_id', $batchIds)
                      ->where('status', 'active');
            })
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('actual_start_time', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->whereNull('actual_start_time')
                            ->whereHas('slot', function($slotQuery) use ($startDate, $endDate) {
                                $slotQuery->whereBetween('start_time', [$startDate, $endDate]);
                            });
                      });
            })
            ->with(['course', 'teacher.user', 'slot', 'timetable'])
            ->get();

        $calendarData = $timetableLessons->map(function($lesson) {
            $startTime = $lesson->actual_start_time ?? $lesson->slot->start_time;
            $endTime = $lesson->actual_end_time ?? $lesson->slot->end_time;
            
            return [
                'id' => $lesson->id,
                'title' => $lesson->course->title,
                'start' => $startTime->format('Y-m-d H:i:s'),
                'end' => $endTime->format('Y-m-d H:i:s'),
                'color' => $this->getLessonStatusColor($lesson),
                'extendedProps' => [
                    'course' => $lesson->course->title,
                    'teacher' => $lesson->teacher->user->name ?? 'N/A',
                    'room' => $lesson->room ?? 'TBD',
                    'status' => $lesson->status,
                    'lesson_type' => $lesson->lesson_type,
                ]
            ];
        });

        return response()->json($calendarData);
    }

    /**
     * Group lessons by day
     */
    private function groupLessonsByDay($timetableLessons)
    {
        $lessonsByDay = collect();
        
        foreach ($timetableLessons as $lesson) {
            $startTime = $lesson->actual_start_time ?? $lesson->slot->start_time;
            $dayKey = $startTime->format('Y-m-d');
            
            if (!$lessonsByDay->has($dayKey)) {
                $lessonsByDay->put($dayKey, collect());
            }
            
            $lessonsByDay->get($dayKey)->push($lesson);
        }

        // Sort lessons within each day by start time
        $lessonsByDay = $lessonsByDay->map(function($lessons) {
            return $lessons->sortBy(function($lesson) {
                $startTime = $lesson->actual_start_time ?? $lesson->slot->start_time;
                return $startTime;
            });
        });

        return $lessonsByDay;
    }

    /**
     * Get today's classes
     */
    private function getTodayClasses($student)
    {
        $batchIds = $student->studentEnrollments()->pluck('batch_id')->toArray();
        
        return TimetableLesson::whereHas('timetable', function($query) use ($batchIds) {
                $query->whereIn('batch_id', $batchIds)
                      ->where('status', 'active');
            })
            ->where(function($query) {
                $query->whereDate('actual_start_time', today())
                      ->orWhere(function($q) {
                          $q->whereNull('actual_start_time')
                            ->whereHas('slot', function($slotQuery) {
                                $slotQuery->whereDate('start_time', today());
                            });
                      });
            })
            ->with(['course', 'teacher.user', 'slot', 'timetable'])
            ->orderBy('actual_start_time')
            ->get();
    }

    /**
     * Get upcoming classes
     */
    private function getUpcomingClasses($student)
    {
        $batchIds = $student->studentEnrollments()->pluck('batch_id')->toArray();
        
        return TimetableLesson::whereHas('timetable', function($query) use ($batchIds) {
                $query->whereIn('batch_id', $batchIds)
                      ->where('status', 'active');
            })
            ->where(function($query) {
                $query->where('actual_start_time', '>', now())
                      ->orWhere(function($q) {
                          $q->whereNull('actual_start_time')
                            ->whereHas('slot', function($slotQuery) {
                                $slotQuery->where('start_time', '>', now());
                            });
                      });
            })
            ->with(['course', 'teacher.user', 'slot', 'timetable'])
            ->orderBy('actual_start_time')
            ->limit(10)
            ->get();
    }

    /**
     * Get lesson status color for calendar
     */
    private function getLessonStatusColor($lesson)
    {
        return match($lesson->status) {
            'scheduled' => '#007bff',
            'ongoing' => '#28a745',
            'completed' => '#6c757d',
            'cancelled' => '#dc3545',
            'rescheduled' => '#ffc107',
            default => '#6c757d'
        };
    }

    /**
     * Mark attendance for a specific lesson
     */
    public function markAttendance(TimetableLesson $timetableLesson, Request $request)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if student is enrolled in this lesson's batch
        $batchIds = $student->studentEnrollments()->pluck('batch_id')->toArray();
        
        if (!in_array($timetableLesson->timetable->batch_id, $batchIds)) {
            abort(403, 'You are not enrolled in this class.');
        }

        // Check if attendance can be marked (within class time or if lesson is ongoing)
        $now = now();
        $startTime = $timetableLesson->slot->start_time;
        $endTime = $timetableLesson->slot->end_time;
        
        // Calculate time buffer for more flexible attendance marking
        $timeBuffer = 30; // 30 minutes buffer
        $extendedStartTime = $startTime->copy()->subMinutes($timeBuffer);
        $extendedEndTime = $endTime->copy()->addMinutes($timeBuffer);
        
        // Debug information
        \Log::info('Attendance marking attempt', [
            'student_id' => $student->id,
            'lesson_id' => $timetableLesson->id,
            'lesson_status' => $timetableLesson->status,
            'current_time' => $now->format('Y-m-d H:i:s'),
            'start_time' => $startTime->format('Y-m-d H:i:s'),
            'end_time' => $endTime->format('Y-m-d H:i:s'),
            'extended_start_time' => $extendedStartTime->format('Y-m-d H:i:s'),
            'extended_end_time' => $extendedEndTime->format('Y-m-d H:i:s'),
            'is_ongoing' => $timetableLesson->status === 'ongoing',
            'is_scheduled' => $timetableLesson->status === 'scheduled',
            'time_between' => $now->between($startTime, $endTime),
            'time_between_extended' => $now->between($extendedStartTime, $extendedEndTime),
        ]);
        
        // Allow attendance marking ONLY if:
        // 1. Lesson status is 'ongoing' (teacher has started the class)
        // 2. Lesson is not completed or cancelled
        
        $canMarkAttendance = (
            $timetableLesson->status === 'ongoing'
        ) && !in_array($timetableLesson->status, ['completed', 'cancelled']);
        
        if (!$canMarkAttendance) {
            \Log::info('Attendance marking blocked', [
                'reason' => 'Time/status validation failed',
                'can_mark' => $canMarkAttendance,
            ]);
            
            if ($timetableLesson->status === 'completed') {
                return redirect()->back()->with('error', 'This class has already ended. Attendance marking is no longer available.');
            } elseif ($timetableLesson->status === 'cancelled') {
                return redirect()->back()->with('error', 'This class has been cancelled.');
            } elseif ($timetableLesson->status === 'scheduled') {
                return redirect()->back()->with('error', 'Attendance can only be marked when the teacher starts the class (status: ongoing).');
            } else {
                return redirect()->back()->with('error', 'Attendance can only be marked during ongoing lectures.');
            }
        }

        // Check if attendance already exists
        $existingAttendance = TimetableAttendance::where('timetable_lesson_id', $timetableLesson->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingAttendance) {
            return redirect()->back()->with('error', 'Your attendance has already been marked.');
        }

        // Create attendance record
        $attendance = TimetableAttendance::create([
            'timetable_lesson_id' => $timetableLesson->id,
            'student_id' => $student->id,
            'status' => 'present',
            'marked_at' => now(),
            'marked_by' => Auth::id(),
        ]);

        \Log::info('Attendance marked successfully', [
            'attendance_id' => $attendance->id,
            'student_id' => $student->id,
            'lesson_id' => $timetableLesson->id,
            'status' => $attendance->status,
            'marked_at' => $attendance->marked_at,
        ]);

        return redirect()->back()->with('success', 'Your attendance has been marked successfully.');
    }
}

