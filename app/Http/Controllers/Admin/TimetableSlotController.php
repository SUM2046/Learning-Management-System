<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\TimetableSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TimetableSlotController extends Controller
{
    /**
     * Display a listing of slots for a timetable
     */
    public function index(Request $request, Timetable $timetable)
    {
        $query = $timetable->slots()->with(['lessons.course', 'lessons.teacher.user']);

        // Filter by day of week
        if ($request->filled('day_of_week')) {
            $query->where('day_of_week', $request->day_of_week);
        }

        // Filter by slot type (break/lesson)
        if ($request->filled('slot_type')) {
            if ($request->slot_type === 'break') {
                $query->where('is_break', true);
            } elseif ($request->slot_type === 'lesson') {
                $query->where('is_break', false);
            }
        }

        // Filter by time range
        if ($request->filled('start_time')) {
            $query->where('start_time', '>=', $request->start_time);
        }
        if ($request->filled('end_time')) {
            $query->where('end_time', '<=', $request->end_time);
        }

        // Filter by slot name
        if ($request->filled('slot_name')) {
            $query->where('slot_name', 'like', '%' . $request->slot_name . '%');
        }

        // Filter by lessons status
        if ($request->filled('lessons_status')) {
            if ($request->lessons_status === 'with_lessons') {
                $query->whereHas('lessons');
            } elseif ($request->lessons_status === 'without_lessons') {
                $query->whereDoesntHave('lessons');
            }
        }

        // Pagination size
        $perPage = $request->get('per_page', 15);
        if ($perPage === 'all') {
            $perPage = 1000; // Large number to show all records
        } else {
            $perPage = in_array($perPage, [10, 20, 50, 100]) ? $perPage : 15;
        }

        // Order by day and time
        $slots = $query->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate($perPage);

        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('admin.timetables.slots.index', compact('timetable', 'slots', 'daysOfWeek'));
    }

    /**
     * Show the form for creating a new slot
     */
    public function create(Timetable $timetable)
    {
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        
        return view('admin.timetables.slots.create', compact('timetable', 'daysOfWeek'));
    }

    /**
     * Store a newly created slot
     */
    public function store(Request $request, Timetable $timetable)
    {
        $validator = Validator::make($request->all(), [
            'day_of_week' => 'required|string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'slot_name' => 'nullable|string|max:255',
            'slot_order' => 'nullable|integer|min:0',
            'is_break' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check for time conflicts
        $conflictingSlot = TimetableSlot::where('timetable_id', $timetable->id)
            ->where('day_of_week', $request->day_of_week)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();

        if ($conflictingSlot) {
            return redirect()->back()
                ->with('error', 'Time slot conflicts with existing slot: ' . $conflictingSlot->slot_name)
                ->withInput();
        }

        $slot = TimetableSlot::create([
            'timetable_id' => $timetable->id,
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'slot_name' => $request->slot_name,
            'slot_order' => $request->slot_order ?? 0,
            'is_break' => $request->boolean('is_break'),
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.timetables.slots.index', $timetable)
            ->with('success', 'Time slot created successfully.');
    }

    /**
     * Display the specified slot
     */
    public function show(Timetable $timetable, TimetableSlot $slot)
    {
        $slot->load(['lessons.course', 'lessons.lesson', 'lessons.teacher.user']);

        return view('admin.timetables.slots.show', compact('timetable', 'slot'));
    }

    /**
     * Show the form for editing the specified slot
     */
    public function edit(Timetable $timetable, TimetableSlot $slot)
    {
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('admin.timetables.slots.edit', compact('timetable', 'slot', 'daysOfWeek'));
    }

    /**
     * Update the specified slot
     */
    public function update(Request $request, Timetable $timetable, TimetableSlot $slot)
    {
        $validator = Validator::make($request->all(), [
            'day_of_week' => 'required|string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'slot_name' => 'nullable|string|max:255',
            'slot_order' => 'nullable|integer|min:0',
            'is_break' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check for time conflicts (excluding current slot)
        $conflictingSlot = TimetableSlot::where('timetable_id', $timetable->id)
            ->where('id', '!=', $slot->id)
            ->where('day_of_week', $request->day_of_week)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();

        if ($conflictingSlot) {
            return redirect()->back()
                ->with('error', 'Time slot conflicts with existing slot: ' . $conflictingSlot->slot_name)
                ->withInput();
        }

        $slot->update([
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'slot_name' => $request->slot_name,
            'slot_order' => $request->slot_order ?? 0,
            'is_break' => $request->boolean('is_break'),
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.timetables.slots.index', $timetable)
            ->with('success', 'Time slot updated successfully.');
    }

    /**
     * Remove the specified slot
     */
    public function destroy(Timetable $timetable, TimetableSlot $slot)
    {
        // Check if slot has lessons
        if ($slot->lessons()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete slot with scheduled lessons. Please remove lessons first.');
        }

        $slot->delete();

        return redirect()->route('admin.timetables.slots.index', $timetable)
            ->with('success', 'Time slot deleted successfully.');
    }

    /**
     * Bulk create slots
     */
    public function bulkCreate(Timetable $timetable)
    {
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('admin.timetables.slots.bulk-create', compact('timetable', 'daysOfWeek'));
    }

    /**
     * Store bulk created slots
     */
    public function bulkStore(Request $request, Timetable $timetable)
    {
        $validator = Validator::make($request->all(), [
            'slots' => 'required|array|min:1',
            'slots.*.day_of_week' => 'required|string|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'slots.*.start_time' => 'required|date_format:H:i',
            'slots.*.end_time' => 'required|date_format:H:i|after:slots.*.start_time',
            'slots.*.slot_name' => 'nullable|string|max:255',
            'slots.*.slot_order' => 'nullable|integer|min:0',
            'slots.*.is_break' => 'boolean',
            'slots.*.notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $createdSlots = [];

            foreach ($request->slots as $slotData) {
                // Check for conflicts
                $conflictingSlot = TimetableSlot::where('timetable_id', $timetable->id)
                    ->where('day_of_week', $slotData['day_of_week'])
                    ->where(function($query) use ($slotData) {
                        $query->whereBetween('start_time', [$slotData['start_time'], $slotData['end_time']])
                              ->orWhereBetween('end_time', [$slotData['start_time'], $slotData['end_time']])
                              ->orWhere(function($q) use ($slotData) {
                                  $q->where('start_time', '<=', $slotData['start_time'])
                                    ->where('end_time', '>=', $slotData['end_time']);
                              });
                    })
                    ->first();

                if ($conflictingSlot) {
                    continue; // Skip conflicting slots
                }

                $slot = TimetableSlot::create([
                    'timetable_id' => $timetable->id,
                    'day_of_week' => $slotData['day_of_week'],
                    'start_time' => $slotData['start_time'],
                    'end_time' => $slotData['end_time'],
                    'slot_name' => $slotData['slot_name'] ?? null,
                    'slot_order' => $slotData['slot_order'] ?? 0,
                    'is_break' => $slotData['is_break'] ?? false,
                    'notes' => $slotData['notes'] ?? null,
                ]);

                $createdSlots[] = $slot;
            }

            DB::commit();

            return redirect()->route('admin.timetables.slots.index', $timetable)
                ->with('success', 'Successfully created ' . count($createdSlots) . ' time slots.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to create time slots: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Generate default slots for a timetable
     */
    public function generateDefault(Timetable $timetable)
    {
        $workingDays = $timetable->getWorkingDays();
        $defaultSlots = [
            ['start_time' => '09:00', 'end_time' => '10:00', 'slot_name' => 'Period 1'],
            ['start_time' => '10:00', 'end_time' => '10:15', 'slot_name' => 'Break', 'is_break' => true],
            ['start_time' => '10:15', 'end_time' => '11:15', 'slot_name' => 'Period 2'],
            ['start_time' => '11:15', 'end_time' => '11:30', 'slot_name' => 'Break', 'is_break' => true],
            ['start_time' => '11:30', 'end_time' => '12:30', 'slot_name' => 'Period 3'],
            ['start_time' => '12:30', 'end_time' => '13:30', 'slot_name' => 'Lunch Break', 'is_break' => true],
            ['start_time' => '13:30', 'end_time' => '14:30', 'slot_name' => 'Period 4'],
            ['start_time' => '14:30', 'end_time' => '14:45', 'slot_name' => 'Break', 'is_break' => true],
            ['start_time' => '14:45', 'end_time' => '15:45', 'slot_name' => 'Period 5'],
        ];

        DB::beginTransaction();
        try {
            foreach ($workingDays as $day) {
                foreach ($defaultSlots as $index => $slotData) {
                    TimetableSlot::create([
                        'timetable_id' => $timetable->id,
                        'day_of_week' => $day,
                        'start_time' => $slotData['start_time'],
                        'end_time' => $slotData['end_time'],
                        'slot_name' => $slotData['slot_name'],
                        'slot_order' => $index,
                        'is_break' => $slotData['is_break'] ?? false,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.timetables.slots.index', $timetable)
                ->with('success', 'Default time slots generated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to generate default slots: ' . $e->getMessage());
        }
    }
}