<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\Batch;
use App\Models\Semester;
use App\Models\Degree;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Teacher;
use App\Models\StudentEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TimetableController extends Controller
{
    /**
     * Display a listing of timetables
     */
    public function index(Request $request)
    {
        $query = Timetable::with(['batch', 'semester', 'degree', 'creator']);

        // Filter by batch
        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        // Filter by semester
        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by degree
        if ($request->filled('degree_id')) {
            $query->where('degree_id', $request->degree_id);
        }

        // Pagination size
        $perPage = $request->get('per_page', 15);
        if ($perPage === 'all') {
            $perPage = 1000; // Large number to show all records
        } else {
            $perPage = in_array($perPage, [10, 20, 50, 100]) ? $perPage : 15;
        }
        
        $timetables = $query->orderBy('created_at', 'desc')->paginate($perPage);

        $batches = Batch::with('degree')->get();
        $semesters = Semester::all();
        $degrees = Degree::all();

        return view('admin.timetables.index', compact('timetables', 'batches', 'semesters', 'degrees'));
    }

    /**
     * Show the form for creating a new timetable
     */
    public function create()
    {
        $batches = Batch::with('degree')->get();
        $semesters = Semester::all();
        $degrees = Degree::all();
        $templates = Timetable::template()->get();

        return view('admin.timetables.create', compact('batches', 'semesters', 'degrees', 'templates'));
    }

    /**
     * Store a newly created timetable
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'batch_id' => 'required|exists:batches,id',
            'semester_id' => 'required|exists:semesters,id',
            'degree_id' => 'required|exists:degrees,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'is_template' => 'boolean',
            'lecture_type' => 'required|in:physical,online,hybrid',
            'working_days' => 'array',
            'working_days.*' => 'string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'holidays' => 'array',
            'holidays.*' => 'date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $timetable = Timetable::create([
                'name' => $request->name,
                'description' => $request->description,
                'batch_id' => $request->batch_id,
                'semester_id' => $request->semester_id,
                'degree_id' => $request->degree_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => 'draft',
                'is_template' => $request->boolean('is_template'),
                'lecture_type' => $request->lecture_type,
                'settings' => [
                    'working_days' => $request->working_days ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'holidays' => $request->holidays ?? [],
                ],
                'created_by' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('admin.timetables.show', $timetable)
                ->with('success', 'Timetable created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to create timetable: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified timetable
     */
    public function show(Timetable $timetable)
    {
        $timetable->load([
            'batch.degree',
            'semester',
            'degree',
            'creator',
            'slots.lessons.course',
            'slots.lessons.lesson',
            'slots.lessons.teacher.user'
        ]);

        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $schedule = [];

        foreach ($daysOfWeek as $day) {
            $schedule[$day] = $timetable->getDaySchedule($day);
        }

        return view('admin.timetables.show', compact('timetable', 'schedule', 'daysOfWeek'));
    }

    /**
     * Show the form for editing the specified timetable
     */
    public function edit(Timetable $timetable)
    {
        $batches = Batch::with('degree')->get();
        $semesters = Semester::all();
        $degrees = Degree::all();

        return view('admin.timetables.edit', compact('timetable', 'batches', 'semesters', 'degrees'));
    }

    /**
     * Update the specified timetable
     */
    public function update(Request $request, Timetable $timetable)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'batch_id' => 'required|exists:batches,id',
            'semester_id' => 'required|exists:semesters,id',
            'degree_id' => 'required|exists:degrees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:draft,active,archived',
            'is_template' => 'boolean',
            'lecture_type' => 'required|in:physical,online,hybrid',
            'working_days' => 'array',
            'working_days.*' => 'string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'holidays' => 'array',
            'holidays.*' => 'date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $timetable->update([
            'name' => $request->name,
            'description' => $request->description,
            'batch_id' => $request->batch_id,
            'semester_id' => $request->semester_id,
            'degree_id' => $request->degree_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'is_template' => $request->boolean('is_template'),
            'lecture_type' => $request->lecture_type,
            'settings' => [
                'working_days' => $request->working_days ?? $timetable->getWorkingDays(),
                'holidays' => $request->holidays ?? $timetable->getHolidays(),
            ],
        ]);

        return redirect()->route('admin.timetables.show', $timetable)
            ->with('success', 'Timetable updated successfully.');
    }

    /**
     * Remove the specified timetable
     */
    public function destroy(Timetable $timetable)
    {
        if ($timetable->status === 'active') {
            return redirect()->back()
                ->with('error', 'Cannot delete active timetable. Please archive it first.');
        }

        $timetable->delete();

        return redirect()->route('admin.timetables.index')
            ->with('success', 'Timetable deleted successfully.');
    }

    /**
     * Test activation method
     */
    public function testActivate(Timetable $timetable)
    {
        try {
            $timetable->update(['status' => 'active']);
            return response()->json([
                'success' => true,
                'message' => 'Timetable activated successfully',
                'timetable' => $timetable->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to activate timetable: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activate a timetable
     */
    public function activate(Timetable $timetable)
    {
        try {
            // Check if there's already an active timetable for this batch and semester
            $activeTimetable = Timetable::where('batch_id', $timetable->batch_id)
                ->where('semester_id', $timetable->semester_id)
                ->where('status', 'active')
                ->where('id', '!=', $timetable->id)
                ->first();

            if ($activeTimetable) {
                return redirect()->back()
                    ->with('error', 'There is already an active timetable for this batch and semester.');
            }

            $timetable->update(['status' => 'active']);

            return redirect()->back()
                ->with('success', 'Timetable activated successfully.');
        } catch (\Exception $e) {
            \Log::error('Timetable activation failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to activate timetable. Please try again.');
        }
    }

    /**
     * Archive a timetable
     */
    public function archive(Timetable $timetable)
    {
        $timetable->update(['status' => 'archived']);

        return redirect()->back()
            ->with('success', 'Timetable archived successfully.');
    }

    /**
     * Clone a timetable
     */
    public function clone(Timetable $timetable)
    {
        DB::beginTransaction();
        try {
            $newTimetable = $timetable->replicate();
            $newTimetable->name = $timetable->name . ' (Copy)';
            $newTimetable->status = 'draft';
            $newTimetable->created_by = auth()->id();
            $newTimetable->save();

            // Clone slots
            foreach ($timetable->slots as $slot) {
                $newSlot = $slot->replicate();
                $newSlot->timetable_id = $newTimetable->id;
                $newSlot->save();

                // Clone lessons
                foreach ($slot->lessons as $lesson) {
                    $newLesson = $lesson->replicate();
                    $newLesson->timetable_id = $newTimetable->id;
                    $newLesson->timetable_slot_id = $newSlot->id;
                    $newLesson->status = 'scheduled';
                    $newLesson->actual_start_time = null;
                    $newLesson->actual_end_time = null;
                    $newLesson->rescheduled_to = null;
                    $newLesson->reschedule_reason = null;
                    $newLesson->save();
                }
            }

            DB::commit();

            return redirect()->route('admin.timetables.show', $newTimetable)
                ->with('success', 'Timetable cloned successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to clone timetable: ' . $e->getMessage());
        }
    }

    /**
     * Bulk create timetables
     */
    public function bulkCreate()
    {
        $batches = Batch::with('degree')->get();
        $semesters = Semester::all();
        $degrees = Degree::all();
        $templates = Timetable::template()->get();

        return view('admin.timetables.bulk-create', compact('batches', 'semesters', 'degrees', 'templates'));
    }

    /**
     * Store bulk created timetables
     */
    public function bulkStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'templates' => 'required|array|min:1',
            'templates.*' => 'exists:timetables,id',
            'batches' => 'required|array|min:1',
            'batches.*' => 'exists:batches,id',
            'semester_id' => 'required|exists:semesters,id',
            'degree_id' => 'required|exists:degrees,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $createdTimetables = [];

            foreach ($request->templates as $templateId) {
                $template = Timetable::findOrFail($templateId);

                foreach ($request->batches as $batchId) {
                    $timetable = Timetable::create([
                        'name' => $template->name . ' - ' . Batch::find($batchId)->batch_id,
                        'description' => $template->description,
                        'batch_id' => $batchId,
                        'semester_id' => $request->semester_id,
                        'degree_id' => $request->degree_id,
                        'start_date' => $request->start_date,
                        'end_date' => $request->end_date,
                        'status' => 'draft',
                        'is_template' => false,
                        'settings' => $template->settings,
                        'created_by' => auth()->id(),
                    ]);

                    // Clone slots and lessons from template
                    foreach ($template->slots as $slot) {
                        $newSlot = $slot->replicate();
                        $newSlot->timetable_id = $timetable->id;
                        $newSlot->save();

                        foreach ($slot->lessons as $lesson) {
                            $newLesson = $lesson->replicate();
                            $newLesson->timetable_id = $timetable->id;
                            $newLesson->timetable_slot_id = $newSlot->id;
                            $newLesson->status = 'scheduled';
                            $newLesson->actual_start_time = null;
                            $newLesson->actual_end_time = null;
                            $newLesson->rescheduled_to = null;
                            $newLesson->reschedule_reason = null;
                            $newLesson->save();
                        }
                    }

                    $createdTimetables[] = $timetable;
                }
            }

            DB::commit();

            return redirect()->route('admin.timetables.index')
                ->with('success', 'Successfully created ' . count($createdTimetables) . ' timetables.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to create timetables: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get timetable data for API
     */
    public function getTimetableData(Timetable $timetable)
    {
        $timetable->load([
            'slots.lessons.course',
            'slots.lessons.lesson',
            'slots.lessons.teacher.user'
        ]);

        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $schedule = [];

        foreach ($daysOfWeek as $day) {
            $schedule[$day] = $timetable->getDaySchedule($day);
        }

        return response()->json([
            'timetable' => $timetable,
            'schedule' => $schedule
        ]);
    }
}