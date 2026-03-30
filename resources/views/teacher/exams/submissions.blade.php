@extends('layouts.teacher')

@section('title', 'Exam Submissions')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Submissions for "{{ $exam->title }}"</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('teacher.exams.index') }}">Exams</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('teacher.exams.show', $exam) }}">{{ $exam->title }}</a></li>
                            <li class="breadcrumb-item active">Submissions</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <button type="button" class="btn btn-success btn-sm me-2" onclick="downloadStudentList()">
                        <i class="fas fa-download me-1"></i>Download Student List
                    </button>
                    <button type="button" class="btn btn-info btn-sm me-2" onclick="showBulkUploadModal()">
                        <i class="fas fa-upload me-1"></i>Bulk Upload Marks
                    </button>
                    @if($exam->type === 'online')
                        <button type="button" class="btn btn-warning btn-sm me-2" onclick="downloadAllSubmissions()">
                            <i class="fas fa-file-archive me-1"></i>Download All (ZIP)
                        </button>
                    @endif
                    <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back to Exam
                    </a>
                </div>
            </div>

            <!-- Exam Overview -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Exam Information</h6>
                            <p class="card-text">
                                <strong>Course:</strong> {{ $exam->course->title }}<br>
                                <strong>Type:</strong> 
                                @if($exam->type === 'physical')
                                    <span class="badge bg-info">Physical</span>
                                @else
                                    <span class="badge bg-success">Online</span>
                                @endif
                                <br>
                                <strong>Due Date:</strong> {{ $exam->end_time->format('M d, Y H:i') }}<br>
                                <strong>Max Points:</strong> {{ $exam->max_points ?? 'N/A' }}<br>
                                <strong>Status:</strong> 
                                @if($exam->status === 'draft')
                                    <span class="badge bg-secondary">DRAFT</span>
                                @elseif($exam->status === 'published')
                                    <span class="badge bg-success">PUBLISHED</span>
                                @else
                                    <span class="badge bg-primary">COMPLETED</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Submission Summary</h6>
                            <div class="row text-center">
                                <div class="col-3">
                                    <h4 class="text-primary">{{ $submissions->total() }}</h4>
                                    <small>Total</small>
                                </div>
                                <div class="col-3">
                                    <h4 class="text-success">{{ $submissions->where('status', 'graded')->count() }}</h4>
                                    <small>Graded</small>
                                </div>
                                <div class="col-3">
                                    <h4 class="text-warning">{{ $submissions->where('status', 'pending')->count() }}</h4>
                                    <small>Pending</small>
                                </div>
                                <div class="col-3">
                                    <h4 class="text-danger">{{ $submissions->where('status', 'absent')->count() }}</h4>
                                    <small>Absent</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submissions Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Student Submissions</h5>
                        <div>
                            <select class="form-select form-select-sm d-inline-block me-2" style="width: auto;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="graded">Graded</option>
                                <option value="pending">Pending</option>
                                <option value="submitted">Submitted</option>
                                <option value="absent">Absent</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="submissionsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Student</th>
                                    <th>Submitted At</th>
                                    <th>Status</th>
                                    <th>Grade</th>
                                    @if($exam->type === 'online')
                                        <th>File</th>
                                    @else
                                        <th>Attendance</th>
                                    @endif
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($submissions as $submission)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $submission->student->user->name }}</strong>
                                                    <br><small class="text-muted">{{ $submission->student->student_id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($submission->submitted_at)
                                                {{ $submission->submitted_at->format('M d, Y H:i') }}
                                                @if($submission->isLate())
                                                    <br><small class="text-danger">Late</small>
                                                @else
                                                    <br><small class="text-success">On Time</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Not submitted</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->status === 'graded')
                                                <span class="badge bg-success">GRADED</span>
                                            @elseif($submission->status === 'submitted')
                                                <span class="badge bg-info">SUBMITTED</span>
                                            @elseif($submission->status === 'pending')
                                                <span class="badge bg-warning">PENDING</span>
                                            @elseif($submission->status === 'absent')
                                                <span class="badge bg-danger">ABSENT</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->grade !== null)
                                                <strong>{{ $submission->grade }}/{{ $submission->max_points }}</strong>
                                                @if($submission->final_grade !== null)
                                                    <br><small class="text-primary">Final: {{ $submission->final_grade }}</small>
                                                @endif
                                                @if($submission->getGradeLetter())
                                                    <br><small class="text-success">{{ $submission->getGradeLetter() }} ({{ round($submission->getGradePercentage(), 1) }}%)</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Not graded</span>
                                            @endif
                                        </td>
                                        @if($exam->type === 'online')
                                            <td>
                                                @if($submission->file_path)
                                                    <span class="text-success">
                                                        <i class="fas fa-file me-1"></i>File uploaded
                                                    </span>
                                                @else
                                                    <span class="text-muted">No file</span>
                                                @endif
                                            </td>
                                        @else
                                            <td>
                                                @if($submission->attendance_location)
                                                    <span class="text-success">
                                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $submission->attendance_location }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Not marked</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if($submission->status !== 'absent')
                                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="gradeSubmission({{ $submission->id }}, '{{ $submission->student->user->name }}')">
                                                        <i class="fas fa-edit"></i> Grade
                                                    </button>
                                                @endif
                                                @if($exam->type === 'online' && $submission->file_path)
                                                    <a href="{{ route('teacher.assignments.download', ['assignment' => $exam, 'submission' => $submission]) }}" class="btn btn-sm btn-outline-success" title="Download File">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $exam->type === 'online' ? '7' : '7' }}" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <p>No submissions found.</p>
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
                        <label for="grade" class="form-label">Grade (out of {{ $exam->max_points ?? 100 }})</label>
                        <input type="number" class="form-control" id="grade" name="grade" step="0.01" min="0" max="{{ $exam->max_points ?? 100 }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="feedback" class="form-label">Feedback</label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="3" placeholder="Optional feedback for the student..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="graded">Graded</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Grade</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Upload Modal -->
<div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-labelledby="bulkUploadModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkUploadModalLabel">Bulk Upload Marks</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="bulkUploadForm" method="POST" action="{{ route('teacher.exams.bulk-upload-marks', $exam) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Instructions:</strong>
                        <ul class="mb-0 small">
                            <li>Download the student list template first</li>
                            <li>Fill in grades and feedback in the Excel file</li>
                            <li>Leave grade empty to mark student as absent</li>
                            <li>Upload the completed file here</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <label for="bulk_file" class="form-label">Excel File</label>
                        <input type="file" class="form-control" id="bulk_file" name="bulk_file" accept=".xlsx,.xls" required>
                        <div class="form-text">Upload the completed Excel file with grades</div>
                    </div>
                    <div class="mb-3">
                        <label for="bulk_feedback" class="form-label">Default Feedback (Optional)</label>
                        <textarea class="form-control" id="bulk_feedback" name="bulk_feedback" rows="2" placeholder="Default feedback for all students..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Upload Marks</button>
                </div>
            </form>
        </div>
    </div>
</div>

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

<script>
function gradeSubmission(submissionId, studentName) {
    document.getElementById('gradeModalLabel').textContent = `Grade Submission - ${studentName}`;
    document.getElementById('gradeForm').action = `{{ route('teacher.exams.submissions', $exam) }}/${submissionId}/grade`;
    
    // Show modal with no backdrop
    const modal = new bootstrap.Modal(document.getElementById('gradeModal'), {
        backdrop: false,
        keyboard: true,
        focus: true
    });
    modal.show();
}

function showBulkUploadModal() {
    // Show modal with no backdrop
    const modal = new bootstrap.Modal(document.getElementById('bulkUploadModal'), {
        backdrop: false,
        keyboard: true,
        focus: true
    });
    modal.show();
}

function downloadStudentList() {
    window.location.href = '{{ route("teacher.exams.download-student-list", $exam) }}';
}

function downloadAllSubmissions() {
    // Show loading state
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Preparing Download...';
    button.disabled = true;
    
    // Download all exam submissions as ZIP
    window.location.href = '{{ route("teacher.exams.download-all-submissions", $exam) }}';
    
    // Reset button after a delay
    setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    }, 3000);
}

function filterByStatus(status) {
    const rows = document.querySelectorAll('#submissionsTable tbody tr');
    rows.forEach(row => {
        if (!status) {
            row.style.display = '';
        } else {
            const statusCell = row.querySelector('td:nth-child(3)');
            const statusBadge = statusCell.querySelector('.badge');
            if (statusBadge && statusBadge.textContent.toLowerCase().includes(status.toLowerCase())) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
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

