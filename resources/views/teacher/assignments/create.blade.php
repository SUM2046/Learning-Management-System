@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-plus me-2"></i>Create New Assignment</h4>
                        <div>
                            <a href="{{ route('teacher.assignments.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Assignments
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('teacher.assignments.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Basic Information -->
                                <div class="mb-4">
                                    <h5>Assignment Details</h5>
                                    <div class="border rounded p-3 bg-light">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Assignment Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                                   id="title" name="title" value="{{ old('title') }}" required>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      id="description" name="description" rows="4" 
                                                      placeholder="Describe the assignment requirements...">{{ old('description') }}</textarea>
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
                                                    <label for="max_points" class="form-label">Maximum Points</label>
                                                    <input type="number" class="form-control @error('max_points') is-invalid @enderror" 
                                                           id="max_points" name="max_points" value="{{ old('max_points', 100) }}" 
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
                                                           id="start_date" name="start_date" value="{{ old('start_date') }}">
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
                                                           id="due_date" name="due_date" value="{{ old('due_date') }}">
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
                                                        <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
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
                                                           name="allow_late_submission" value="1" {{ old('allow_late_submission') ? 'checked' : '' }}>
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
                                                           value="{{ old('late_penalty_percentage', 10) }}" min="0" max="100">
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
                                        <div class="mb-3">
                                            <label for="assignment_file" class="form-label">Upload Assignment File</label>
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
                                            <div id="preview-title" class="text-muted">Enter assignment title</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Course:</strong>
                                            <div id="preview-course" class="text-muted">Select a course</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Due Date:</strong>
                                            <div id="preview-due-date" class="text-muted">No due date set</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Starting Date:</strong>
                                            <div id="preview-start-date" class="text-muted">No starting date set</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Max Points:</strong>
                                            <div id="preview-points" class="text-muted">100</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Status:</strong>
                                            <div id="preview-status">
                                                <span class="badge bg-warning">Draft</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Instructions -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled small">
                                            <li><i class="fas fa-check text-success me-2"></i>Fill in all required fields</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Set appropriate due date</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Upload assignment file if needed</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Choose draft or published status</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('teacher.assignments.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <div>
                                        <button type="submit" name="status" value="draft" class="btn btn-warning me-2">
                                            <i class="fas fa-save me-2"></i>Save as Draft
                                        </button>
                                        <button type="submit" name="status" value="published" class="btn btn-success">
                                            <i class="fas fa-check me-2"></i>Publish Assignment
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
        const badgeClass = status === 'published' ? 'bg-success' : 'bg-warning';
        previewStatus.innerHTML = `<span class="badge ${badgeClass}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>`;
    });
});
</script>
@endsection
