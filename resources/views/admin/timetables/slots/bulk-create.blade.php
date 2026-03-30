@extends('layouts.admin')

@section('title', 'Bulk Add Time Slots - ' . $timetable->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Bulk Add Time Slots</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.show', $timetable) }}">{{ $timetable->name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.slots.index', $timetable) }}">Time Slots</a></li>
                        <li class="breadcrumb-item active">Bulk Add</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Bulk Add Time Slots</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.timetables.slots.bulk.store', $timetable) }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6>Time Slots</h6>
                                <div>
                                    <button type="button" class="btn btn-success btn-sm" onclick="addSlot()">
                                        <i class="fas fa-plus"></i> Add Slot
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm" onclick="addDefaultSlots()">
                                        <i class="fas fa-magic"></i> Add Default Slots
                                    </button>
                                </div>
                            </div>
                            
                            <div id="slots-container">
                                <!-- Slots will be added here dynamically -->
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.timetables.slots.index', $timetable) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Add All Slots
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let slotCount = 0;

function addSlot() {
    slotCount++;
    const container = document.getElementById('slots-container');
    const slotDiv = document.createElement('div');
    slotDiv.className = 'slot-item border rounded p-3 mb-3';
    slotDiv.innerHTML = `
        <div class="row">
            <div class="col-md-2">
                <label class="form-label">Day</label>
                <select class="form-select" name="slots[${slotCount}][day_of_week]" required>
                    <option value="">Select Day</option>
                    @foreach($daysOfWeek as $day)
                        <option value="{{ $day }}">{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Start Time</label>
                <input type="time" class="form-control" name="slots[${slotCount}][start_time]" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">End Time</label>
                <input type="time" class="form-control" name="slots[${slotCount}][end_time]" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Slot Name</label>
                <input type="text" class="form-control" name="slots[${slotCount}][slot_name]" placeholder="e.g., Period 1">
            </div>
            <div class="col-md-2">
                <label class="form-label">Order</label>
                <input type="number" class="form-control" name="slots[${slotCount}][slot_order]" value="${slotCount}" min="0">
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="slots[${slotCount}][is_break]" value="1">
                        <label class="form-check-label small">Break</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-11">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="slots[${slotCount}][notes]" rows="1" placeholder="Optional notes"></textarea>
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeSlot(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.appendChild(slotDiv);
}

function removeSlot(button) {
    button.closest('.slot-item').remove();
}

function addDefaultSlots() {
    const defaultSlots = [
        { start: '09:00', end: '10:00', name: 'Period 1', order: 1 },
        { start: '10:00', end: '10:15', name: 'Break', order: 2, isBreak: true },
        { start: '10:15', end: '11:15', name: 'Period 2', order: 3 },
        { start: '11:15', end: '11:30', name: 'Break', order: 4, isBreak: true },
        { start: '11:30', end: '12:30', name: 'Period 3', order: 5 },
        { start: '12:30', end: '13:30', name: 'Lunch Break', order: 6, isBreak: true },
        { start: '13:30', end: '14:30', name: 'Period 4', order: 7 },
        { start: '14:30', end: '14:45', name: 'Break', order: 8, isBreak: true },
        { start: '14:45', end: '15:45', name: 'Period 5', order: 9 }
    ];

    const workingDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
    
    workingDays.forEach(day => {
        defaultSlots.forEach(slot => {
            slotCount++;
            const container = document.getElementById('slots-container');
            const slotDiv = document.createElement('div');
            slotDiv.className = 'slot-item border rounded p-3 mb-3';
            slotDiv.innerHTML = `
                <div class="row">
                    <div class="col-md-2">
                        <label class="form-label">Day</label>
                        <select class="form-select" name="slots[${slotCount}][day_of_week]" required>
                            <option value="">Select Day</option>
                            @foreach($daysOfWeek as $dayOption)
                                <option value="{{ $dayOption }}" ${'{{ $dayOption }}' === day ? 'selected' : ''}>{{ $dayOption }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Start Time</label>
                        <input type="time" class="form-control" name="slots[${slotCount}][start_time]" value="${slot.start}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">End Time</label>
                        <input type="time" class="form-control" name="slots[${slotCount}][end_time]" value="${slot.end}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Slot Name</label>
                        <input type="text" class="form-control" name="slots[${slotCount}][slot_name]" value="${slot.name}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Order</label>
                        <input type="number" class="form-control" name="slots[${slotCount}][slot_order]" value="${slot.order}" min="0">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="slots[${slotCount}][is_break]" value="1" ${slot.isBreak ? 'checked' : ''}>
                                <label class="form-check-label small">Break</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-11">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="slots[${slotCount}][notes]" rows="1" placeholder="Optional notes"></textarea>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeSlot(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(slotDiv);
        });
    });
}

// Add one slot by default
document.addEventListener('DOMContentLoaded', function() {
    addSlot();
});
</script>
@endsection
