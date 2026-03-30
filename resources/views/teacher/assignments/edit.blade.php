@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-edit me-2"></i>Edit Assignment</h4>
                        <div>
                            <a href="{{ route('teacher.assignments.show', $assignment) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>View Assignment
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('teacher.assignments.update', $assignment) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Basic Information -->
                                <div class="mb-4">
                                    <h5>Assignment Details</h5>
                                    <div class="border rounded p-3 bg-light">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Assignment Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                                   id="title" name="title" value="{{ old('title', $assignment->title) }}" required>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      id="description" name="description" rows="4" 
                                                      placeholder="Describe the assignment requirements...">{{ old('description', $assignment->description) }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                                                    <select class="form-select @error('course_id') is-invalid @enderror" 
                                                            id="course_id" name="course_id" required>
                                                        <option value="">Select a course</option>
                                                        @foreach($courses as $course)
                                                            <option value="{{ $course->id }}" {{ old('course_id', $assignment->course_id) == $course->id ? 'selected' : '' }}>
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
                                                    <label for="max_points" class="form-label">Maximum Points</label>
                                                    <input type="number" class="form-control @error('max_points') is-invalid @enderror" 
                                                           id="max_points" name="max_points" value="{{ old('max_points', $assignment->max_points) }}" 
                                                           min="1" max="1000">
                                                    @error('max_points')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Due Date and Settings -->
                                <div class="mb-4">
                                    <h5>Due Date & Settings</h5>
                                    <div class="border rounded p-3 bg-light">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="start_date" class="form-label">Starting Date & Time</label>
                                                    <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" 
                                                           id="start_date" name="start_date" 
                                                           value="{{ old('start_date', $assignment->start_date ? $assignment->start_date->format('Y-m-d\TH:i') : '') }}">
                                                    <div class="form-text">When students can start submitting</div>
                                                    @error('start_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="due_date" class="form-label">Due Date & Time</label>
                                                    <input type="datetime-local" class="form-control @error('due_date') is-invalid @enderror" 
                                                           id="due_date" name="due_date" 
                                                           value="{{ old('due_date', $assignment->due_date ? $assignment->due_date->format('Y-m-d\TH:i') : '') }}">
                                                    <div class="form-text">When submissions close</div>
                                                    @error('due_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select class="form-select @error('status') is-invalid @enderror" 
                                                            id="status" name="status">
                                                        <option value="draft" {{ old('status', $assignment->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                                        <option value="published" {{ old('status', $assignment->status) == 'published' ? 'selected' : '' }}>Published</option>
                                                        <option value="closed" {{ old('status', $assignment->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="allow_late_submission" 
                                                           name="allow_late_submission" value="1" {{ old('allow_late_submission', $assignment->allow_late_submission) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="allow_late_submission">
                                                        Allow Late Submissions
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="late_penalty_percentage" class="form-label">Late Penalty (%)</label>
                                                    <input type="number" class="form-control @error('late_penalty_percentage') is-invalid @enderror" 
                                                           id="late_penalty_percentage" name="late_penalty_percentage" 
                                                           value="{{ old('late_penalty_percentage', $assignment->late_penalty_percentage) }}" min="0" max="100">
                                                    @error('late_penalty_percentage')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- File Upload -->
                                <div class="mb-4">
                                    <h5>Assignment File</h5>
                                    <div class="border rounded p-3 bg-light">
                                        @if($assignment->file_path)
                                            <div class="mb-3">
                                                <strong>Current File:</strong> {{ basename($assignment->file_path) }}
                                                <a href="{{ Storage::url($assignment->file_path) }}" class="btn btn-outline-primary btn-sm ms-2" target="_blank">
                                                    <i class="fas fa-download me-1"></i>Download
                                                </a>
                                            </div>
                                        @endif
                                        <div class="mb-3">
                                            <label for="assignment_file" class="form-label">
                                                {{ $assignment->file_path ? 'Replace Assignment File' : 'Upload Assignment File' }}
                                            </label>
                                            <input type="file" class="form-control @error('assignment_file') is-invalid @enderror" 
                                                   id="assignment_file" name="assignment_file" accept=".pdf,.doc,.docx,.txt,.zip,.rar">
                                            <div class="form-text">Supported formats: PDF, DOC, DOCX, TXT, ZIP, RAR</div>
                                            @error('assignment_file')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Assignment Preview -->
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-eye me-2"></i>Assignment Preview</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong>Title:</strong>
                                            <div id="preview-title" class="text-muted">{{ $assignment->title }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Course:</strong>
                                            <div id="preview-course" class="text-muted">{{ $assignment->course->title ?? 'Select a course' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Due Date:</strong>
                                            <div id="preview-due-date" class="text-muted">
                                                @if($assignment->due_date)
                                                    {{ $assignment->due_date->format('M d, Y H:i') }}
                                                @else
                                                    No due date set
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Starting Date:</strong>
                                            <div id="preview-start-date" class="text-muted">
                                                @if($assignment->start_date)
                                                    {{ $assignment->start_date->format('M d, Y H:i') }}
                                                @else
                                                    No starting date set
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Max Points:</strong>
                                            <div id="preview-points" class="text-muted">{{ $assignment->max_points ?? '100' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Status:</strong>
                                            <div id="preview-status">
                                                <span class="badge bg-{{ $assignment->status === 'published' ? 'success' : ($assignment->status === 'draft' ? 'warning' : 'secondary') }}">
                                                    {{ ucfirst($assignment->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submission Info -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Submission Info</h6>
                                    </div>
                                    <div class="card-body">
                                        @php
                                            $totalSubmissions = $assignment->submissions->count();
                                        @endphp
                                        <p class="mb-2"><strong>Total Submissions:</strong> {{ $totalSubmissions }}</p>
                                        @if($totalSubmissions > 0)
                                            <div class="alert alert-warning">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                <strong>Note:</strong> Changing assignment details may affect existing submissions.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('teacher.assignments.show', $assignment) }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Update Assignment
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Live preview functionality
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const courseSelect = document.getElementById('course_id');
    const startDateInput = document.getElementById('start_date');
    const dueDateInput = document.getElementById('due_date');
    const maxPointsInput = document.getElementById('max_points');
    const statusSelect = document.getElementById('status');

    const previewTitle = document.getElementById('preview-title');
    const previewCourse = document.getElementById('preview-course');
    const previewStartDate = document.getElementById('preview-start-date');
    const previewDueDate = document.getElementById('preview-due-date');
    const previewPoints = document.getElementById('preview-points');
    const previewStatus = document.getElementById('preview-status');

    titleInput.addEventListener('input', function() {
        previewTitle.textContent = this.value || 'Enter assignment title';
    });

    courseSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        previewCourse.textContent = selectedOption.text || 'Select a course';
    });

    startDateInput.addEventListener('change', function() {
        if (this.value) {
            const date = new Date(this.value);
            previewStartDate.textContent = date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
        } else {
            previewStartDate.textContent = 'No starting date set';
        }
    });

    dueDateInput.addEventListener('change', function() {
        if (this.value) {
            const date = new Date(this.value);
            previewDueDate.textContent = date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
        } else {
            previewDueDate.textContent = 'No due date set';
        }
    });

    maxPointsInput.addEventListener('input', function() {
        previewPoints.textContent = this.value || '100';
    });

    statusSelect.addEventListener('change', function() {
        const status = this.value;
        let badgeClass = 'bg-warning';
        if (status === 'published') badgeClass = 'bg-success';
        if (status === 'closed') badgeClass = 'bg-secondary';
        
        previewStatus.innerHTML = `<span class="badge ${badgeClass}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>`;
    });
});
</script>
@endsection
