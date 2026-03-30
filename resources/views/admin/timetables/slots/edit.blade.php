@extends('layouts.admin')

@section('title', 'Edit Time Slot - ' . $slot->slot_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Time Slot</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.show', $timetable) }}">{{ $timetable->name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.slots.index', $timetable) }}">Time Slots</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Time Slot: {{ $slot->slot_name ?? 'Unnamed Slot' }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.timetables.slots.update', [$timetable, $slot]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="day_of_week" class="form-label">Day of Week <span class="text-danger">*</span></label>
                                    <select class="form-select @error('day_of_week') is-invalid @enderror" 
                                            id="day_of_week" name="day_of_week" required>
                                        <option value="">Select Day</option>
                                        @foreach($daysOfWeek as $day)
                                            <option value="{{ $day }}" {{ old('day_of_week', $slot->day_of_week) == $day ? 'selected' : '' }}>
                                                {{ $day }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('day_of_week')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="slot_name" class="form-label">Slot Name</label>
                                    <input type="text" class="form-control @error('slot_name') is-invalid @enderror" 
                                           id="slot_name" name="slot_name" value="{{ old('slot_name', $slot->slot_name) }}" 
                                           placeholder="e.g., Period 1, Morning Session">
                                    @error('slot_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                           id="start_time" name="start_time" value="{{ old('start_time', $slot->start_time) }}" required>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                           id="end_time" name="end_time" value="{{ old('end_time', $slot->end_time) }}" required>
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="slot_order" class="form-label">Slot Order</label>
                                    <input type="number" class="form-control @error('slot_order') is-invalid @enderror" 
                                           id="slot_order" name="slot_order" value="{{ old('slot_order', $slot->slot_order) }}" 
                                           min="0" placeholder="Order in the day">
                                    @error('slot_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_break" name="is_break" value="1" {{ old('is_break', $slot->is_break) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_break">
                                            <i class="fas fa-coffee"></i> This is a break period
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">Break periods are not used for scheduling lessons</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" placeholder="Additional notes about this time slot">{{ old('notes', $slot->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($slot->lessons->count() > 0)
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Warning:</strong> This time slot has {{ $slot->lessons->count() }} scheduled lesson(s). 
                                Changing the time may affect the lesson schedule.
                            </div>
                        @endif

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.timetables.slots.show', [$timetable, $slot]) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Time Slot
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Set minimum end time to start time
document.getElementById('start_time').addEventListener('change', function() {
    document.getElementById('end_time').min = this.value;
});

// Auto-calculate duration
function calculateDuration() {
    const startTime = document.getElementById('start_time').value;
    const endTime = document.getElementById('end_time').value;
    
    if (startTime && endTime) {
        const start = new Date('2000-01-01 ' + startTime);
        const end = new Date('2000-01-01 ' + endTime);
        const duration = (end - start) / (1000 * 60); // in minutes
        
        if (duration > 0) {
            console.log('Duration: ' + duration + ' minutes');
        }
    }
}

document.getElementById('start_time').addEventListener('change', calculateDuration);
document.getElementById('end_time').addEventListener('change', calculateDuration);
</script>
@endsection
