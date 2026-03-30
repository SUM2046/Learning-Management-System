@extends('layouts.teacher')

@section('title', 'Edit Exam')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Edit Exam</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('teacher.exams.index') }}">Exams</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-eye me-2"></i>View Exam
                    </a>
                    <a href="{{ route('teacher.exams.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Exams
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Exam Form -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Exam Details</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('teacher.exams.update', $exam) }}" enctype="multipart/form-data" id="examForm">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                                            <select class="form-select @error('course_id') is-invalid @enderror" id="course_id" name="course_id" required>
                                                <option value="">Select Course</option>
                                                @foreach($courses as $course)
                                                    <option value="{{ $course->id }}" {{ (old('course_id', $exam->course_id) == $course->id) ? 'selected' : '' }}>
                                                        {{ $course->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('course_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                                <option value="draft" {{ old('status', $exam->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="published" {{ old('status', $exam->status) == 'published' ? 'selected' : '' }}>Published</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="form-label">Exam Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $exam->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $exam->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="type" class="form-label">Exam Type <span class="text-danger">*</span></label>
                                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required onchange="toggleExamType()">
                                                <option value="">Select Type</option>
                                                <option value="physical" {{ old('type', $exam->type) == 'physical' ? 'selected' : '' }}>Physical Exam</option>
                                                <option value="online" {{ old('type', $exam->type) == 'online' ? 'selected' : '' }}>Online Exam</option>
                                            </select>
                                            @error('type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="max_points" class="form-label">Maximum Points</label>
                                            <input type="number" class="form-control @error('max_points') is-invalid @enderror" id="max_points" name="max_points" value="{{ old('max_points', $exam->max_points) }}" min="1" max="1000">
                                            @error('max_points')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Physical Exam Fields -->
                                <div id="physicalFields" style="display: none;">
                                    <div class="mb-3">
                                        <label for="location" class="form-label">Exam Location <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $exam->location) }}" placeholder="e.g., Room 101, Main Campus">
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Online Exam Fields -->
                                <div id="onlineFields" style="display: none;">
                                    @if($exam->file_path)
                                        <div class="mb-3">
                                            <label class="form-label">Current Exam File</label>
                                            <div class="alert alert-info">
                                                <i class="fas fa-file-pdf me-2"></i>
                                                <strong>Current file:</strong> {{ basename($exam->file_path) }}
                                                <br><small>Upload a new file to replace the current one</small>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="mb-3">
                                        <label for="exam_file" class="form-label">Exam File (PDF)</label>
                                        <input type="file" class="form-control @error('exam_file') is-invalid @enderror" id="exam_file" name="exam_file" accept=".pdf">
                                        <div class="form-text">Upload a new exam PDF file to replace the current one (max 10MB)</div>
                                        @error('exam_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time', $exam->start_time->format('Y-m-d\TH:i')) }}" required>
                                            @error('start_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time', $exam->end_time->format('Y-m-d\TH:i')) }}" required>
                                            @error('end_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="duration_minutes" class="form-label">Duration (Minutes)</label>
                                            <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes) }}" min="1" max="480" placeholder="Optional">
                                            <div class="form-text">Maximum 8 hours (480 minutes)</div>
                                            @error('duration_minutes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="instructions" class="form-label">Instructions</label>
                                    <textarea class="form-control @error('instructions') is-invalid @enderror" id="instructions" name="instructions" rows="4" placeholder="Special instructions for students...">{{ old('instructions', $exam->instructions) }}</textarea>
                                    @error('instructions')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>Update Exam
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Current Exam Info -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Current Exam Info</h6>
                        </div>
                        <div class="card-body">
                            <div class="exam-info">
                                <h5 class="text-primary">{{ $exam->title }}</h5>
                                <p class="text-muted small">{{ $exam->description ?: 'No description provided' }}</p>
                                
                                <div class="row">
                                    <div class="col-6">
                                        <strong>Type:</strong><br>
                                        <span class="badge {{ $exam->type === 'physical' ? 'bg-info' : 'bg-success' }}">
                                            {{ ucfirst($exam->type) }}
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Status:</strong><br>
                                        <span class="badge {{ $exam->status === 'draft' ? 'bg-secondary' : 'bg-success' }}">
                                            {{ strtoupper($exam->status) }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="mt-2">
                                    <strong>Course:</strong><br>
                                    <small class="text-info">{{ $exam->course->title }}</small>
                                </div>
                                
                                <div class="mt-2">
                                    <strong>Start Time:</strong><br>
                                    <small class="text-info">{{ $exam->start_time->format('M d, Y H:i') }}</small>
                                </div>
                                
                                <div class="mt-2">
                                    <strong>End Time:</strong><br>
                                    <small class="text-danger">{{ $exam->end_time->format('M d, Y H:i') }}</small>
                                </div>
                                
                                @if($exam->type === 'physical' && $exam->location)
                                    <div class="mt-2">
                                        <strong>Location:</strong><br>
                                        <small class="text-info">{{ $exam->location }}</small>
                                    </div>
                                @endif
                                
                                @if($exam->type === 'online' && $exam->file_path)
                                    <div class="mt-2">
                                        <strong>Exam File:</strong><br>
                                        <small class="text-info">{{ basename($exam->file_path) }}</small>
                                    </div>
                                @endif
                                
                                <div class="mt-2">
                                    <strong>Max Points:</strong><br>
                                    <small class="text-primary">{{ $exam->max_points }}</small>
                                </div>
                                
                                @if($exam->instructions)
                                    <div class="mt-2">
                                        <strong>Instructions:</strong><br>
                                        <small class="text-muted">{{ $exam->instructions }}</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Warning Card -->
                    @if($exam->hasStarted())
                        <div class="card shadow mb-4 border-warning">
                            <div class="card-header py-3 bg-warning">
                                <h6 class="m-0 font-weight-bold text-dark">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Warning
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning">
                                    <strong>Exam has already started!</strong><br>
                                    You cannot edit this exam as it has already begun. Students may be taking the exam right now.
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Edit Restrictions</h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <strong>Edit Rules:</strong>
                                    <ul class="mb-0 small">
                                        <li>Cannot edit after exam starts</li>
                                        <li>Cannot delete after exam starts</li>
                                        <li>All enrolled students will be notified</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleExamType() {
    const type = document.getElementById('type').value;
    const physicalFields = document.getElementById('physicalFields');
    const onlineFields = document.getElementById('onlineFields');
    
    if (type === 'physical') {
        physicalFields.style.display = 'block';
        onlineFields.style.display = 'none';
        document.getElementById('location').required = true;
        document.getElementById('exam_file').required = false;
    } else if (type === 'online') {
        physicalFields.style.display = 'none';
        onlineFields.style.display = 'block';
        document.getElementById('location').required = false;
        document.getElementById('exam_file').required = false; // Not required for edit
    } else {
        physicalFields.style.display = 'none';
        onlineFields.style.display = 'none';
        document.getElementById('location').required = false;
        document.getElementById('exam_file').required = false;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleExamType();
    
    // Set minimum start time to now
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    document.getElementById('start_time').min = now.toISOString().slice(0, 16);
    
    // Update end time minimum when start time changes
    document.getElementById('start_time').addEventListener('change', function() {
        const startTime = new Date(this.value);
        startTime.setMinutes(startTime.getMinutes() + 1);
        document.getElementById('end_time').min = startTime.toISOString().slice(0, 16);
    });
});
</script>
@endsection

