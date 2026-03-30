@extends('layouts.admin')

@section('title', 'Create Timetable')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Create Timetable</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Timetable Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.timetables.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Timetable Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="batch_id" class="form-label">Batch <span class="text-danger">*</span></label>
                                    <select class="form-select @error('batch_id') is-invalid @enderror" 
                                            id="batch_id" name="batch_id" required>
                                        <option value="">Select Batch</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_id }} - {{ $batch->degree->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="semester_id" class="form-label">Semester <span class="text-danger">*</span></label>
                                    <select class="form-select @error('semester_id') is-invalid @enderror" 
                                            id="semester_id" name="semester_id" required>
                                        <option value="">Select Semester</option>
                                        @foreach($semesters as $semester)
                                            <option value="{{ $semester->id }}" {{ old('semester_id') == $semester->id ? 'selected' : '' }}>
                                                {{ $semester->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('semester_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="degree_id" class="form-label">Degree <span class="text-danger">*</span></label>
                                    <select class="form-select @error('degree_id') is-invalid @enderror" 
                                            id="degree_id" name="degree_id" required>
                                        <option value="">Select Degree</option>
                                        @foreach($degrees as $degree)
                                            <option value="{{ $degree->id }}" {{ old('degree_id') == $degree->id ? 'selected' : '' }}>
                                                {{ $degree->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('degree_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                           id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                           id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_template" name="is_template" value="1" {{ old('is_template') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_template">
                                            Save as Template
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">Templates can be reused to create multiple timetables</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lecture_type" class="form-label">Lecture Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('lecture_type') is-invalid @enderror" 
                                            id="lecture_type" name="lecture_type" required>
                                        <option value="">Select Lecture Type</option>
                                        <option value="physical" {{ old('lecture_type') == 'physical' ? 'selected' : '' }}>
                                            <i class="fas fa-building"></i> Physical (In-Person)
                                        </option>
                                        <option value="online" {{ old('lecture_type') == 'online' ? 'selected' : '' }}>
                                            <i class="fas fa-video"></i> Online (Virtual)
                                        </option>
                                        <option value="hybrid" {{ old('lecture_type') == 'hybrid' ? 'selected' : '' }}>
                                            <i class="fas fa-users"></i> Hybrid (Mixed)
                                        </option>
                                    </select>
                                    @error('lecture_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <strong>Physical:</strong> All classes held in physical classrooms<br>
                                        <strong>Online:</strong> All classes conducted virtually<br>
                                        <strong>Hybrid:</strong> Mix of physical and online classes
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Working Days -->
                        <div class="mb-3">
                            <label class="form-label">Working Days <span class="text-danger">*</span></label>
                            <div class="row">
                                @php
                                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                                    $selectedDays = old('working_days', ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']);
                                @endphp
                                @foreach($days as $day)
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="working_day_{{ $day }}" name="working_days[]" 
                                                   value="{{ $day }}" {{ in_array($day, $selectedDays) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="working_day_{{ $day }}">
                                                {{ $day }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('working_days')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Holidays -->
                        <div class="mb-3">
                            <label for="holidays" class="form-label">Holidays</label>
                            <div id="holidays-container">
                                @if(old('holidays'))
                                    @foreach(old('holidays') as $holiday)
                                        <div class="input-group mb-2">
                                            <input type="date" class="form-control" name="holidays[]" value="{{ $holiday }}">
                                            <button type="button" class="btn btn-outline-danger" onclick="removeHoliday(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addHoliday()">
                                <i class="fas fa-plus"></i> Add Holiday
                            </button>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.timetables.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Timetable
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function addHoliday() {
    const container = document.getElementById('holidays-container');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `
        <input type="date" class="form-control" name="holidays[]">
        <button type="button" class="btn btn-outline-danger" onclick="removeHoliday(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(div);
}

function removeHoliday(button) {
    button.parentElement.remove();
}

// Set minimum date for start_date to today
document.getElementById('start_date').min = new Date().toISOString().split('T')[0];

// Set minimum date for end_date to start_date
document.getElementById('start_date').addEventListener('change', function() {
    document.getElementById('end_date').min = this.value;
});
</script>
@endsection
