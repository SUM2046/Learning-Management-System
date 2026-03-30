<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\TimetableLesson;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimetableController extends Controller
{
    /**
     * Display teacher's timetables
     */
    public function index(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        
        $query = Timetable::whereHas('lessons', function($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id);
        })->with(['batch.degree', 'semester', 'degree']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Get per page from request, default to 10
        $perPage = $request->get('per_page', 10);

        // Validate per page options
        $validPerPage = [10, 20, 50, 100];
        if (!in_array($perPage, $validPerPage)) {
            $perPage = 10;
        }

        $timetables = $query->orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();

        return view('teacher.timetables.index', compact('timetables'));
    }

    /**
     * Display a specific timetable
     */
    public function show(Timetable $timetable)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        
        // Check if teacher has lessons in this timetable
        $hasLessons = $timetable->lessons()->where('teacher_id', $teacher->id)->exists();
        
        if (!$hasLessons) {
            abort(403, 'You do not have access to this timetable.');
        }

        $timetable->load([
            'batch.degree',
            'semester',
            'degree',
            'slots.lessons' => function($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id)
                      ->with(['course', 'lesson']);
            }
        ]);

        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $schedule = [];

        foreach ($daysOfWeek as $day) {
            $schedule[$day] = $timetable->slots()
                ->where('day_of_week', $day)
                ->whereHas('lessons', function($query) use ($teacher) {
                    $query->where('teacher_id', $teacher->id);
                })
                ->with(['lessons' => function($query) use ($teacher) {
                    $query->where('teacher_id', $teacher->id)
                          ->with(['course', 'lesson']);
                }])
                ->orderBy('start_time')
                ->get();
        }

        return view('teacher.timetables.show', compact('timetable', 'schedule', 'daysOfWeek'));
    }

    /**
     * Get today's schedule for teacher
     */
    public function today()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $today = now()->format('l'); // Monday, Tuesday, etc.

        $lessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->whereHas('slot', function($query) use ($today) {
                $query->where('day_of_week', $today);
            })
            ->whereHas('timetable', function($query) {
                $query->where('status', 'active');
            })
            ->join('timetable_slots', 'timetable_lessons.timetable_slot_id', '=', 'timetable_slots.id')
            ->select('timetable_lessons.*')
            ->with(['slot', 'course', 'lesson', 'timetable.batch'])
            ->orderBy('timetable_slots.start_time')
            ->get();

        return view('teacher.timetables.today', compact('lessons', 'today'));
    }

    /**
     * Get upcoming lessons (all timetables)
     */
    public function upcoming()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        
        $upcomingLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->where('status', 'scheduled')
            ->whereHas('timetable', function($query) {
                $query->where('status', 'active');
            })
            ->join('timetable_slots', 'timetable_lessons.timetable_slot_id', '=', 'timetable_slots.id')
            ->select('timetable_lessons.*')
            ->with(['slot', 'course', 'lesson', 'timetable.batch'])
            ->orderBy('timetable_slots.start_time')
            ->limit(10)
            ->get();

        return view('teacher.timetables.upcoming', compact('upcomingLessons'));
    }

    /**
     * Get upcoming lessons for specific timetable
     */
    public function upcomingForTimetable(Timetable $timetable)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        
        // Check if teacher owns this timetable
        if ($timetable->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this timetable.');
        }
        
        $upcomingLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->where('timetable_id', $timetable->id)
            ->where('status', 'scheduled')
            ->whereHas('timetable', function($query) {
                $query->where('status', 'active');
            })
            ->join('timetable_slots', 'timetable_lessons.timetable_slot_id', '=', 'timetable_slots.id')
            ->select('timetable_lessons.*')
            ->with(['slot', 'course', 'lesson', 'timetable.batch'])
            ->orderBy('timetable_slots.start_time')
            ->limit(10)
            ->get();

        return view('teacher.timetables.upcoming', compact('upcomingLessons', 'timetable'));
    }

    /**
     * Get lesson history
     */
    public function history(Request $request)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        
        $query = TimetableLesson::where('teacher_id', $teacher->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->with(['slot', 'course', 'lesson', 'timetable.batch']);

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereHas('slot', function($q) use ($request) {
                $q->where('start_time', '>=', $request->from_date);
            });
        }

        if ($request->filled('to_date')) {
            $query->whereHas('slot', function($q) use ($request) {
                $q->where('start_time', '<=', $request->to_date);
            });
        }

        $lessons = $query->orderBy('actual_start_time', 'desc')
                        ->paginate(20);

        return view('teacher.timetables.history', compact('lessons'));
    }

    /**
     * Get lesson history for specific timetable
     */
    public function historyForTimetable(Request $request, Timetable $timetable)
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        
        // Check if teacher owns this timetable
        if ($timetable->teacher_id !== $teacher->id) {
            abort(403, 'You do not have permission to view this timetable.');
        }
        
        $query = TimetableLesson::where('teacher_id', $teacher->id)
            ->where('timetable_id', $timetable->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->with(['slot', 'course', 'lesson', 'timetable.batch']);

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereHas('slot', function($q) use ($request) {
                $q->where('start_time', '>=', $request->from_date);
            });
        }

        if ($request->filled('to_date')) {
            $query->whereHas('slot', function($q) use ($request) {
                $q->where('start_time', '<=', $request->to_date);
            });
        }

        $lessons = $query->orderBy('actual_start_time', 'desc')
                        ->paginate(20);

        return view('teacher.timetables.history', compact('lessons', 'timetable'));
    }

    /**
     * Get teacher's dashboard data
     */
    public function dashboard()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        
        // Today's lessons
        $today = now()->format('l');
        $todayLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->whereHas('slot', function($query) use ($today) {
                $query->where('day_of_week', $today);
            })
            ->whereHas('timetable', function($query) {
                $query->where('status', 'active');
            })
            ->with(['slot', 'course', 'lesson'])
            ->orderBy('slot.start_time')
            ->get();

        // Upcoming lessons (next 7 days)
        $upcomingLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->where('status', 'scheduled')
            ->whereHas('timetable', function($query) {
                $query->where('status', 'active');
            })
            ->with(['slot', 'course', 'lesson', 'timetable.batch'])
            ->orderBy('slot.start_time')
            ->limit(5)
            ->get();

        // Recent completed lessons
        $recentLessons = TimetableLesson::where('teacher_id', $teacher->id)
            ->where('status', 'completed')
            ->with(['slot', 'course', 'lesson', 'timetable.batch'])
            ->orderBy('actual_end_time', 'desc')
            ->limit(5)
            ->get();

        // Statistics
        $stats = [
            'total_lessons' => TimetableLesson::where('teacher_id', $teacher->id)->count(),
            'completed_lessons' => TimetableLesson::where('teacher_id', $teacher->id)->where('status', 'completed')->count(),
            'scheduled_lessons' => TimetableLesson::where('teacher_id', $teacher->id)->where('status', 'scheduled')->count(),
            'cancelled_lessons' => TimetableLesson::where('teacher_id', $teacher->id)->where('status', 'cancelled')->count(),
        ];

        return view('teacher.dashboard', compact('todayLessons', 'upcomingLessons', 'recentLessons', 'stats'));
    }
}