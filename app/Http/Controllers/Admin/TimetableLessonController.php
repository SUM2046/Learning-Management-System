<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\TimetableSlot;
use App\Models\TimetableLesson;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TimetableLessonController extends Controller
{
    /**
     * Display a listing of lessons for a timetable
     */
    public function index(Request $request, Timetable $timetable)
    {
        // Pagination size
        $perPage = $request->get('per_page', 20);
        if ($perPage === 'all') {
            $perPage = 1000; // Large number to show all records
        } else {
            $perPage = in_array($perPage, [10, 20, 50, 100]) ? $perPage : 20;
        }
        
        $lessons = $timetable->lessons()
            ->with(['slot', 'course', 'lesson', 'teacher.user'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('admin.timetables.lessons.index', compact('timetable', 'lessons'));
    }

    /**
     * Show the form for creating a new lesson
     */
    public function create(Timetable $timetable)
    {
        $slots = $timetable->slots()->active()->get();
        
        // Get courses assigned to this batch (both degree and standalone)
        $courses = $timetable->batch->activeCourses()
            ->where('status', 'published')
            ->get();
            
        $teachers = Teacher::with('user')->get();
        
        return view('admin.timetables.lessons.create', compact('timetable', 'slots', 'courses', 'teachers'));
    }

    /**
     * Store a newly created lesson
     */
    public function store(Request $request, Timetable $timetable)
    {
        // Debug: Log the incoming request data
        \Log::info('TimetableLesson store request:', [
            'timetable_id' => $timetable->id,
            'request_data' => $request->all(),
            'validation_rules' => [
                'timetable_slot_id' => 'required|exists:timetable_slots,id',
                'course_id' => 'required|exists:courses,id',
                'lesson_id' => 'required|exists:lessons,id',
                'teacher_id' => 'required|exists:teachers,id',
                'room' => 'nullable|string|max:255',
                'lesson_type' => 'required|in:lecture,lab,tutorial,seminar,exam,practical',
                'delivery_mode' => 'required|in:physical,online,hybrid',
                'max_students' => 'nullable|integer|min:1',
                'notes' => 'nullable|string',
            ]
        ]);

        $validator = Validator::make($request->all(), [
            'timetable_slot_id' => 'required|exists:timetable_slots,id',
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'required|exists:lessons,id',
            'teacher_id' => 'required|exists:teachers,id',
            'room' => 'nullable|string|max:255',
            'lesson_type' => 'required|in:lecture,lab,tutorial,seminar,exam,practical',
            'delivery_mode' => 'required|in:physical,online,hybrid',
            'max_students' => 'nullable|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            \Log::error('TimetableLesson validation failed:', [
                'errors' => $validator->errors(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if slot belongs to this timetable
        \Log::info('Checking slot validation:', [
            'slot_id' => $request->timetable_slot_id,
            'timetable_id' => $timetable->id
        ]);
        
        $slot = TimetableSlot::where('id', $request->timetable_slot_id)
            ->where('timetable_id', $timetable->id)
            ->first();

        if (!$slot) {
            \Log::error('Invalid slot selected:', [
                'slot_id' => $request->timetable_slot_id,
                'timetable_id' => $timetable->id
            ]);
            return redirect()->back()
                ->with('error', 'Invalid time slot selected.')
                ->withInput();
        }

        \Log::info('Slot validation passed:', [
            'slot_id' => $slot->id,
            'day_of_week' => $slot->day_of_week,
            'start_time' => $slot->start_time,
            'end_time' => $slot->end_time
        ]);

        // Check for teacher conflicts
        \Log::info('Checking teacher conflicts:', [
            'teacher_id' => $request->teacher_id,
            'slot_day' => $slot->day_of_week,
            'slot_start' => $slot->start_time,
            'slot_end' => $slot->end_time
        ]);
        
        $conflictingLesson = TimetableLesson::where('teacher_id', $request->teacher_id)
            ->where('status', 'scheduled')
            ->whereHas('slot', function($query) use ($slot) {
                $query->where('day_of_week', $slot->day_of_week)
                      ->where('start_time', $slot->start_time)
                      ->where('end_time', $slot->end_time);
            })
            ->first();

        if ($conflictingLesson) {
            \Log::error('Teacher conflict detected:', [
                'conflicting_lesson_id' => $conflictingLesson->id,
                'teacher_id' => $request->teacher_id,
                'slot_time' => $slot->start_time . ' - ' . $slot->end_time
            ]);
            
            // Get conflicting lesson details for better error message
            $conflictingLesson->load(['course', 'lesson', 'slot']);
            $errorMessage = "Teacher {$conflictingLesson->teacher->user->name} already has a lesson scheduled at this time: " .
                          "{$conflictingLesson->course->title} - {$conflictingLesson->lesson->title} " .
                          "({$conflictingLesson->slot->day_of_week} {$conflictingLesson->slot->start_time} to {$conflictingLesson->slot->end_time})";
            
            return redirect()->back()
                ->with('error', $errorMessage)
                ->withInput();
        }

        \Log::info('Teacher conflict check passed - proceeding to create lesson');

        try {
            $lesson = TimetableLesson::create([
                'timetable_id' => $timetable->id,
                'timetable_slot_id' => $request->timetable_slot_id,
                'course_id' => $request->course_id,
                'lesson_id' => $request->lesson_id,
                'teacher_id' => $request->teacher_id,
                'room' => $request->room,
                'lesson_type' => $request->lesson_type,
                'delivery_mode' => $request->delivery_mode,
                'max_students' => $request->max_students,
                'notes' => $request->notes,
                'status' => 'scheduled',
            ]);

            \Log::info('TimetableLesson created successfully:', [
                'lesson_id' => $lesson->id,
                'timetable_id' => $lesson->timetable_id,
                'course_id' => $lesson->course_id,
                'lesson_id' => $lesson->lesson_id,
                'teacher_id' => $lesson->teacher_id
            ]);

            return redirect()->route('admin.timetables.lessons.index', $timetable)
                ->with('success', 'Lesson scheduled successfully.');
                
        } catch (\Exception $e) {
            \Log::error('TimetableLesson creation failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return redirect()->back()
                ->with('error', 'Failed to schedule lesson: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified lesson
     */
    public function show(Timetable $timetable, TimetableLesson $lesson)
    {
        $lesson->load([
            'slot',
            'course',
            'lesson',
            'teacher.user',
            'attendances.student.user'
        ]);

        return view('admin.timetables.lessons.show', compact('timetable', 'lesson'));
    }

    /**
     * Show the form for editing the specified lesson
     */
    public function edit(Timetable $timetable, TimetableLesson $lesson)
    {
        $slots = $timetable->slots()->active()->get();
        $courses = Course::where('status', 'published')->get();
        $teachers = Teacher::with('user')->get();

        return view('admin.timetables.lessons.edit', compact('timetable', 'lesson', 'slots', 'courses', 'teachers'));
    }

    /**
     * Update the specified lesson
     */
    public function update(Request $request, Timetable $timetable, TimetableLesson $lesson)
    {
        $validator = Validator::make($request->all(), [
            'timetable_slot_id' => 'required|exists:timetable_slots,id',
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'required|exists:lessons,id',
            'teacher_id' => 'required|exists:teachers,id',
            'room' => 'nullable|string|max:255',
            'lesson_type' => 'required|in:lecture,lab,tutorial,seminar,exam,practical',
            'delivery_mode' => 'required|in:physical,online,hybrid',
            'max_students' => 'nullable|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if slot belongs to this timetable
        $slot = TimetableSlot::where('id', $request->timetable_slot_id)
            ->where('timetable_id', $timetable->id)
            ->first();

        if (!$slot) {
            return redirect()->back()
                ->with('error', 'Invalid time slot selected.')
                ->withInput();
        }

        // Check for teacher conflicts (excluding current lesson)
        $conflictingLesson = TimetableLesson::where('teacher_id', $request->teacher_id)
            ->where('id', '!=', $lesson->id)
            ->where('status', 'scheduled')
            ->whereHas('slot', function($query) use ($slot) {
                $query->where('day_of_week', $slot->day_of_week)
                      ->where('start_time', $slot->start_time)
                      ->where('end_time', $slot->end_time);
            })
            ->first();

        if ($conflictingLesson) {
            return redirect()->back()
                ->with('error', 'Teacher has a conflicting lesson at this time.')
                ->withInput();
        }

        $lesson->update([
            'timetable_slot_id' => $request->timetable_slot_id,
            'course_id' => $request->course_id,
            'lesson_id' => $request->lesson_id,
            'teacher_id' => $request->teacher_id,
            'room' => $request->room,
            'lesson_type' => $request->lesson_type,
            'max_students' => $request->max_students,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.timetables.lessons.index', $timetable)
            ->with('success', 'Lesson updated successfully.');
    }

    /**
     * Remove the specified lesson
     */
    public function destroy(Timetable $timetable, TimetableLesson $lesson)
    {
        if ($lesson->status === 'ongoing') {
            return redirect()->back()
                ->with('error', 'Cannot delete ongoing lesson.');
        }

        $lesson->delete();

        return redirect()->route('admin.timetables.lessons.index', $timetable)
            ->with('success', 'Lesson deleted successfully.');
    }

    /**
     * Reschedule a lesson
     */
    public function reschedule(Request $request, Timetable $timetable, TimetableLesson $lesson)
    {
        $validator = Validator::make($request->all(), [
            'rescheduled_to' => 'required|date|after:now',
            'reschedule_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $lesson->reschedule($request->rescheduled_to, $request->reschedule_reason);

        return redirect()->back()
            ->with('success', 'Lesson rescheduled successfully.');
    }

    /**
     * Cancel a lesson
     */
    public function cancel(Request $request, Timetable $timetable, TimetableLesson $lesson)
    {
        $validator = Validator::make($request->all(), [
            'cancel_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $lesson->cancel($request->cancel_reason);

        return redirect()->back()
            ->with('success', 'Lesson cancelled successfully.');
    }

    /**
     * Bulk schedule lessons
     */
    public function bulkCreate(Timetable $timetable)
    {
        $slots = $timetable->slots()->active()->get();
        $courses = Course::where('status', 'published')->get();
        $teachers = Teacher::with('user')->get();

        return view('admin.timetables.lessons.bulk-create', compact('timetable', 'slots', 'courses', 'teachers'));
    }

    /**
     * Store bulk scheduled lessons
     */
    public function bulkStore(Request $request, Timetable $timetable)
    {
        $validator = Validator::make($request->all(), [
            'lessons' => 'required|array|min:1',
            'lessons.*.timetable_slot_id' => 'required|exists:timetable_slots,id',
            'lessons.*.course_id' => 'required|exists:courses,id',
            'lessons.*.lesson_id' => 'required|exists:lessons,id',
            'lessons.*.teacher_id' => 'required|exists:teachers,id',
            'lessons.*.room' => 'nullable|string|max:255',
            'lessons.*.lesson_type' => 'required|in:lecture,lab,tutorial,seminar,exam',
            'lessons.*.max_students' => 'nullable|integer|min:1',
            'lessons.*.notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $createdLessons = [];
            $conflicts = [];

            foreach ($request->lessons as $lessonData) {
                // Check if slot belongs to this timetable
                $slot = TimetableSlot::where('id', $lessonData['timetable_slot_id'])
                    ->where('timetable_id', $timetable->id)
                    ->first();

                if (!$slot) {
                    $conflicts[] = 'Invalid time slot for lesson: ' . $lessonData['lesson_id'];
                    continue;
                }

                // Check for teacher conflicts
                $conflictingLesson = TimetableLesson::where('teacher_id', $lessonData['teacher_id'])
                    ->where('status', 'scheduled')
                    ->whereHas('slot', function($query) use ($slot) {
                        $query->where('day_of_week', $slot->day_of_week)
                              ->where('start_time', $slot->start_time)
                              ->where('end_time', $slot->end_time);
                    })
                    ->first();

                if ($conflictingLesson) {
                    $conflicts[] = 'Teacher conflict for lesson: ' . $lessonData['lesson_id'];
                    continue;
                }

                $lesson = TimetableLesson::create([
                    'timetable_id' => $timetable->id,
                    'timetable_slot_id' => $lessonData['timetable_slot_id'],
                    'course_id' => $lessonData['course_id'],
                    'lesson_id' => $lessonData['lesson_id'],
                    'teacher_id' => $lessonData['teacher_id'],
                    'room' => $lessonData['room'] ?? null,
                    'lesson_type' => $lessonData['lesson_type'],
                    'max_students' => $lessonData['max_students'] ?? null,
                    'notes' => $lessonData['notes'] ?? null,
                    'status' => 'scheduled',
                ]);

                $createdLessons[] = $lesson;
            }

            DB::commit();

            $message = 'Successfully scheduled ' . count($createdLessons) . ' lessons.';
            if (!empty($conflicts)) {
                $message .= ' Conflicts: ' . implode(', ', $conflicts);
            }

            return redirect()->route('admin.timetables.lessons.index', $timetable)
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to schedule lessons: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get lessons for a specific course
     */
    public function getCourseLessons(Request $request, Course $course)
    {
        try {
            // Get the timetable ID from the request
            $timetableId = $request->get('timetable_id');
            
            \Log::info('Getting lessons for course', [
                'course_id' => $course->id,
                'course_title' => $course->title,
                'timetable_id' => $timetableId
            ]);
            
            if ($timetableId) {
                $timetable = Timetable::find($timetableId);
                if ($timetable) {
                    // Simple approach: get all lessons for the course
                    // Since courses are already filtered by batch in the create method
                    $lessons = $course->lessons()
                        ->orderBy('order')
                        ->get();
                        
                    \Log::info('Found lessons for course', [
                        'course_id' => $course->id,
                        'lessons_count' => $lessons->count(),
                        'lessons' => $lessons->pluck('title', 'id')->toArray()
                    ]);
                } else {
                    $lessons = collect([]);
                    \Log::warning('Timetable not found', ['timetable_id' => $timetableId]);
                }
            } else {
                $lessons = $course->lessons()
                    ->orderBy('order')
                    ->get();
                    
                \Log::info('Found lessons for course (no timetable)', [
                    'course_id' => $course->id,
                    'lessons_count' => $lessons->count(),
                    'lessons' => $lessons->pluck('title', 'id')->toArray()
                ]);
            }
            
            return response()->json($lessons);
            
        } catch (\Exception $e) {
            \Log::error('Error loading course lessons: ' . $e->getMessage(), [
                'course_id' => $course->id,
                'timetable_id' => $request->get('timetable_id'),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Failed to load lessons',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get teacher availability
     */
    public function getTeacherAvailability(Request $request, Timetable $timetable)
    {
        $teacherId = $request->get('teacher_id');
        $dayOfWeek = $request->get('day_of_week');
        $startTime = $request->get('start_time');
        $endTime = $request->get('end_time');

        if (!$teacherId || !$dayOfWeek || !$startTime || !$endTime) {
            return response()->json(['available' => false, 'reason' => 'Missing parameters']);
        }

        $conflictingLesson = TimetableLesson::where('teacher_id', $teacherId)
            ->where('status', 'scheduled')
            ->whereHas('slot', function($query) use ($dayOfWeek, $startTime, $endTime) {
                $query->where('day_of_week', $dayOfWeek)
                      ->where(function($q) use ($startTime, $endTime) {
                          $q->whereBetween('start_time', [$startTime, $endTime])
                            ->orWhereBetween('end_time', [$startTime, $endTime])
                            ->orWhere(function($subQ) use ($startTime, $endTime) {
                                $subQ->where('start_time', '<=', $startTime)
                                     ->where('end_time', '>=', $endTime);
                            });
                      });
            })
            ->first();

        if ($conflictingLesson) {
            return response()->json([
                'available' => false,
                'reason' => 'Teacher has a conflicting lesson at this time',
                'conflict' => $conflictingLesson
            ]);
        }

        return response()->json(['available' => true]);
    }
}