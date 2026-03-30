@extends('layouts.teacher')

@section('content')
<style>
/* Enhanced Modal Styling */
.modal {
    z-index: 1055 !important;
}

.modal-backdrop {
    z-index: 1050 !important;
    background-color: rgba(0, 0, 0, 0.5) !important;
}

.modal-dialog {
    z-index: 1056 !important;
}

.modal-content {
    border: none;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.modal-header {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    border-radius: 12px 12px 0 0;
    padding: 20px 25px;
}

.modal-title {
    font-weight: 600;
    font-size: 1.1rem;
}

.btn-close {
    filter: invert(1);
}

.modal-body {
    padding: 25px 30px;
}

.modal-footer {
    padding: 20px 25px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
    border-radius: 0 0 12px 12px;
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Assignment Submissions</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('teacher.assignments.index') }}">Assignments</a></li>
                        <li class="breadcrumb-item active">{{ $assignment->title }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Submissions for "{{ $assignment->title }}"</h5>
                        <div>
                            <button type="button" class="btn btn-success btn-sm me-2" onclick="downloadStudentList()">
                                <i class="fas fa-download me-1"></i>Download Student List
                            </button>
                            <button type="button" class="btn btn-info btn-sm me-2" onclick="showBulkUploadModal()">
                                <i class="fas fa-upload me-1"></i>Bulk Upload Marks
                            </button>
                            <button type="button" class="btn btn-warning btn-sm me-2" onclick="downloadAllSubmissions()">
                                <i class="fas fa-file-archive me-1"></i>Download All (ZIP)
                            </button>
                            <a href="{{ route('teacher.assignments.show', $assignment) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Assignment
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Assignment Info -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="border rounded p-3 bg-light">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Course:</strong> {{ $assignment->course->title ?? 'N/A' }}<br>
                                        <strong>Due Date:</strong> 
                                        @if($assignment->due_date)
                                            {{ $assignment->due_date->format('M d, Y H:i') }}
                                            @if($assignment->due_date->isPast())
                                                <span class="text-danger">(Overdue)</span>
                                            @endif
                                        @else
                                            No due date
                                        @endif<br>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Max Points:</strong> {{ $assignment->max_points ?? 'N/A' }}<br>
                                        <strong>Status:</strong> 
                                        <span class="badge bg-{{ $assignment->status === 'published' ? 'success' : ($assignment->status === 'draft' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($assignment->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            @php
                                $totalSubmissions = $assignment->submissions->count();
                                $gradedSubmissions = $assignment->submissions->where('status', 'graded')->count();
                                $pendingSubmissions = $assignment->submissions->where('status', 'pending')->count();
                            @endphp
                            <div class="text-center">
                                <h4 class="text-primary">{{ $totalSubmissions }}</h4>
                                <small class="text-muted">Total Submissions</small>
                                <div class="mt-2">
                                    <span class="badge bg-success me-1">{{ $gradedSubmissions }} Graded</span>
                                    <span class="badge bg-warning">{{ $pendingSubmissions }} Pending</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submissions Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Student</th>
                                    <th>Submitted At</th>
                                    <th>Status</th>
                                    <th>Grade</th>
                                    <th>File</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($submissions as $submission)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $submission->student->user->name ?? 'N/A' }}</strong><br>
                                                    <small class="text-muted">{{ $submission->student->student_id ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            {{ $submission->submitted_at ? $submission->submitted_at->format('M d, Y H:i') : 'N/A' }}
                                            @if($submission->is_late)
                                                <br><small class="text-danger">Late Submission</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $submission->status === 'graded' ? 'success' : 'warning' }}">
                                                {{ ucfirst($submission->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($submission->status === 'graded')
                                                <strong>{{ $submission->grade }}/{{ $submission->max_points }}</strong>
                                                @if($submission->final_grade)
                                                    <br><small class="text-muted">Final: {{ $submission->final_grade }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Not graded</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->file_path)
                                                <a href="{{ route('teacher.assignments.download', [$assignment, $submission]) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-download me-1"></i>Download
                                                </a>
                                            @else
                                                <span class="text-muted">No file</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if($submission->status === 'pending')
                                                    <button type="button" class="btn btn-success btn-sm" 
                                                            onclick="gradeSubmission({{ $submission->id }}, '{{ $submission->student->user->name ?? 'N/A' }}')">
                                                        <i class="fas fa-check"></i> Grade
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-warning btn-sm" 
                                                            onclick="gradeSubmission({{ $submission->id }}, '{{ $submission->student->user->name ?? 'N/A' }}')">
                                                        <i class="fas fa-edit"></i> Edit Grade
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-file-alt fa-3x mb-3 text-muted"></i>
                                                <h5>No submissions yet</h5>
                                                <p class="text-muted">Students haven't submitted any assignments yet.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @include('components.pagination-with-options', ['collection' => $submissions, 'perPage' => $perPage])
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Upload Modal -->
<div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-labelledby="bulkUploadModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkUploadModalLabel">Bulk Upload Marks</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="bulkUploadForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Instructions:</strong>
                        <ol class="mb-0 mt-2">
                            <li>Download the student list template first</li>
                            <li>Fill in the grades for each student</li>
                            <li>Upload the completed file</li>
                        </ol>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bulk_file" class="form-label">Upload Marks File</label>
                        <input type="file" class="form-control" id="bulk_file" name="bulk_file" 
                               accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Supported formats: Excel (.xlsx, .xls) or CSV (.csv)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bulk_feedback" class="form-label">Default Feedback (Optional)</label>
                        <textarea class="form-control" id="bulk_feedback" name="bulk_feedback" rows="3" 
                                  placeholder="This feedback will be applied to all submissions if individual feedback is not provided..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload me-2"></i>Upload Marks
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Grade Submission Modal -->
<div class="modal fade" id="gradeModal" tabindex="-1" aria-labelledby="gradeModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="gradeModalLabel">Grade Submission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="gradeForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="grade" class="form-label">Grade (out of {{ $assignment->max_points ?? 100 }})</label>
                        <input type="number" class="form-control" id="grade" name="grade" 
                               min="0" max="{{ $assignment->max_points ?? 100 }}" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="feedback" class="form-label">Feedback</label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="4" 
                                  placeholder="Provide feedback for the student..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="graded">Graded</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Save Grade
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function gradeSubmission(submissionId, studentName) {
    document.getElementById('gradeModalLabel').textContent = `Grade Submission - ${studentName}`;
    document.getElementById('gradeForm').action = `/teacher/assignments/{{ $assignment->id }}/grade/${submissionId}`;
    
    // Clear form
    document.getElementById('grade').value = '';
    document.getElementById('feedback').value = '';
    document.getElementById('status').value = 'graded';
    
    // Show modal with no backdrop
    const modal = new bootstrap.Modal(document.getElementById('gradeModal'), {
        backdrop: false,
        keyboard: true,
        focus: true
    });
    modal.show();
}

function downloadStudentList() {
    // Download student list template for bulk grading
    window.location.href = `/teacher/assignments/{{ $assignment->id }}/download-student-list`;
}

function showBulkUploadModal() {
    // Set form action
    document.getElementById('bulkUploadForm').action = `/teacher/assignments/{{ $assignment->id }}/bulk-upload-marks`;
    
    // Clear form
    document.getElementById('bulk_file').value = '';
    document.getElementById('bulk_feedback').value = '';
    
    // Show modal with no backdrop
    const modal = new bootstrap.Modal(document.getElementById('bulkUploadModal'), {
        backdrop: false,
        keyboard: true,
        focus: true
    });
    modal.show();
}

function downloadAllSubmissions() {
    // Show loading state
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Preparing Download...';
    button.disabled = true;
    
    // Download all student submissions as ZIP
    window.location.href = `/teacher/assignments/{{ $assignment->id }}/download-all-submissions`;
    
    // Reset button after a delay
    setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    }, 3000);
}

// Clean up modals when they are hidden
document.addEventListener('DOMContentLoaded', function() {
    const gradeModal = document.getElementById('gradeModal');
    const bulkUploadModal = document.getElementById('bulkUploadModal');
    
    if (gradeModal) {
        gradeModal.addEventListener('hidden.bs.modal', function() {
            document.getElementById('gradeForm').reset();
        });
    }
    
    if (bulkUploadModal) {
        bulkUploadModal.addEventListener('hidden.bs.modal', function() {
            document.getElementById('bulkUploadForm').reset();
        });
    }
});
</script>
@endsection
