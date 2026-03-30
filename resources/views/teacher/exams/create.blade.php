@extends('layouts.teacher')

@section('title', 'Create Exam')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Create New Exam</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('teacher.exams.index') }}">Exams</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('teacher.exams.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Exams
                </a>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Exam Form -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Exam Details</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('teacher.exams.store') }}" enctype="multipart/form-data" id="examForm">
                                @csrf
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                                            <select class="form-select @error('course_id') is-invalid @enderror" id="course_id" name="course_id" required>
                                                <option value="">Select Course</option>
                                                @foreach($courses as $course)
                                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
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
                                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="form-label">Exam Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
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
                                                <option value="physical" {{ old('type') == 'physical' ? 'selected' : '' }}>Physical Exam</option>
                                                <option value="online" {{ old('type') == 'online' ? 'selected' : '' }}>Online Exam</option>
                                            </select>
                                            @error('type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="max_points" class="form-label">Maximum Points</label>
                                            <input type="number" class="form-control @error('max_points') is-invalid @enderror" id="max_points" name="max_points" value="{{ old('max_points', 100) }}" min="1" max="1000">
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
                                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="e.g., Room 101, Main Campus">
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Online Exam Fields -->
                                <div id="onlineFields" style="display: none;">
                                    <div class="mb-3">
                                        <label for="exam_file" class="form-label">Exam File (PDF) <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control @error('exam_file') is-invalid @enderror" id="exam_file" name="exam_file" accept=".pdf">
                                        <div class="form-text">Upload the exam PDF file (max 10MB)</div>
                                        @error('exam_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                                            @error('start_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                                            <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                                            @error('end_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="duration_minutes" class="form-label">Duration (Minutes)</label>
                                            <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes') }}" min="1" max="480" placeholder="Optional">
                                            <div class="form-text">Maximum 8 hours (480 minutes)</div>
                                            @error('duration_minutes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="instructions" class="form-label">Instructions</label>
                                    <textarea class="form-control @error('instructions') is-invalid @enderror" id="instructions" name="instructions" rows="4" placeholder="Special instructions for students...">{{ old('instructions') }}</textarea>
                                    @error('instructions')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('teacher.exams.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>Create Exam
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Preview Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Exam Preview</h6>
                        </div>
                        <div class="card-body">
                            <div id="examPreview">
                                <div class="text-muted text-center py-4">
                                    <i class="fas fa-eye fa-2x mb-2"></i>
                                    <p>Fill in the form to see preview</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Help Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Help & Tips</h6>
                        </div>
                        <div class="card-body">
                            <h6>Physical Exams:</h6>
                            <ul class="small">
                                <li>Students must attend at the specified location</li>
                                <li>No file uploads required</li>
                                <li>Attendance will be tracked</li>
                            </ul>
                            
                            <h6>Online Exams:</h6>
                            <ul class="small">
                                <li>Upload exam PDF file</li>
                                <li>Students can submit answer files</li>
                                <li>Download all submissions as ZIP</li>
                            </ul>
                            
                            <h6>Important Notes:</h6>
                            <ul class="small">
                                <li>No late submissions allowed</li>
                                <li>Students without submissions marked as absent</li>
                                <li>Cannot edit exam after it starts</li>
                            </ul>
                        </div>
                    </div>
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
        document.getElementById('exam_file').required = true;
    } else {
        physicalFields.style.display = 'none';
        onlineFields.style.display = 'none';
        document.getElementById('location').required = false;
        document.getElementById('exam_file').required = false;
    }
    
    updatePreview();
}

function updatePreview() {
    const title = document.getElementById('title').value || 'Exam Title';
    const description = document.getElementById('description').value || 'No description provided';
    const type = document.getElementById('type').value || 'Not selected';
    const startTime = document.getElementById('start_time').value;
    const endTime = document.getElementById('end_time').value;
    const maxPoints = document.getElementById('max_points').value || '100';
    const location = document.getElementById('location').value;
    const instructions = document.getElementById('instructions').value;
    
    let previewHtml = `
        <div class="exam-preview">
            <h5 class="text-primary">${title}</h5>
            <p class="text-muted small">${description}</p>
            <div class="row">
                <div class="col-6">
                    <strong>Type:</strong><br>
                    <span class="badge ${type === 'physical' ? 'bg-info' : type === 'online' ? 'bg-success' : 'bg-secondary'}">
                        ${type === 'physical' ? 'Physical' : type === 'online' ? 'Online' : 'Not Selected'}
                    </span>
                </div>
                <div class="col-6">
                    <strong>Max Points:</strong><br>
                    <span class="text-primary">${maxPoints}</span>
                </div>
            </div>
    `;
    
    if (startTime) {
        previewHtml += `
            <div class="mt-2">
                <strong>Start Time:</strong><br>
                <small class="text-info">${new Date(startTime).toLocaleString()}</small>
            </div>
        `;
    }
    
    if (endTime) {
        previewHtml += `
            <div class="mt-2">
                <strong>End Time:</strong><br>
                <small class="text-danger">${new Date(endTime).toLocaleString()}</small>
            </div>
        `;
    }
    
    if (type === 'physical' && location) {
        previewHtml += `
            <div class="mt-2">
                <strong>Location:</strong><br>
                <small class="text-info">${location}</small>
            </div>
        `;
    }
    
    if (instructions) {
        previewHtml += `
            <div class="mt-2">
                <strong>Instructions:</strong><br>
                <small class="text-muted">${instructions}</small>
            </div>
        `;
    }
    
    previewHtml += '</div>';
    
    document.getElementById('examPreview').innerHTML = previewHtml;
}

// Add event listeners for live preview
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['title', 'description', 'type', 'start_time', 'end_time', 'max_points', 'location', 'instructions'];
    inputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('input', updatePreview);
            input.addEventListener('change', updatePreview);
        }
    });
    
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
    
    // Initialize preview
    updatePreview();
});
</script>
@endsection

