@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-file-alt me-2"></i>{{ $assignment->title }}</h4>
                        <div>
                            <a href="{{ route('teacher.assignments.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Assignments
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Assignment Details -->
                            <div class="mb-4">
                                <h5>Assignment Information</h5>
                                <div class="border rounded p-3 bg-light">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Course:</strong> {{ $assignment->course->title ?? 'N/A' }}<br>
                                            <strong>Status:</strong> 
                                            <span class="badge bg-{{ $assignment->status === 'published' ? 'success' : ($assignment->status === 'draft' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($assignment->status) }}
                                            </span><br>
                                            <strong>Created:</strong> {{ $assignment->created_at->format('M d, Y H:i') }}<br>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Starting Date:</strong> 
                                            @if($assignment->start_date)
                                                {{ $assignment->start_date->format('M d, Y H:i') }}
                                                @if($assignment->start_date->isFuture())
                                                    <br><small class="text-info">Not yet open</small>
                                                @elseif($assignment->start_date->isPast())
                                                    <br><small class="text-success">Open for submissions</small>
                                                @endif
                                            @else
                                                No starting date
                                            @endif<br>
                                            <strong>Due Date:</strong> 
                                            @if($assignment->due_date)
                                                {{ $assignment->due_date->format('M d, Y H:i') }}
                                                @if($assignment->due_date->isPast())
                                                    <br><small class="text-danger">Overdue</small>
                                                @elseif($assignment->due_date->diffInDays() <= 1)
                                                    <br><small class="text-warning">Due Soon</small>
                                                @endif
                                            @else
                                                No due date
                                            @endif<br>
                                            <strong>Max Points:</strong> {{ $assignment->max_points ?? 'N/A' }}<br>
                                            <strong>Late Submissions:</strong> 
                                            @if($assignment->allow_late_submission)
                                                <span class="text-success">Allowed</span>
                                                @if($assignment->late_penalty_percentage)
                                                    ({{ $assignment->late_penalty_percentage }}% penalty)
                                                @endif
                                            @else
                                                <span class="text-danger">Not Allowed</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($assignment->description)
                                <div class="mb-4">
                                    <h5>Description</h5>
                                    <div class="border rounded p-3 bg-light">
                                        {!! nl2br(e($assignment->description)) !!}
                                    </div>
                                </div>
                            @endif

                            @if($assignment->file_path)
                                <div class="mb-4">
                                    <h5>Assignment File</h5>
                                    <div class="border rounded p-3 bg-light">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-alt fa-2x text-primary me-3"></i>
                                            <div>
                                                <strong>File:</strong> {{ basename($assignment->file_path) }}<br>
                                                <small class="text-muted">Uploaded on {{ $assignment->created_at->format('M d, Y H:i') }}</small>
                                            </div>
                                            <div class="ms-auto">
                                                <a href="{{ Storage::url($assignment->file_path) }}" class="btn btn-outline-primary btn-sm" target="_blank">
                                                    <i class="fas fa-download me-1"></i>Download
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <!-- Submission Statistics -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Submission Statistics</h6>
                                </div>
                                <div class="card-body">
                                    @php
                                        $totalSubmissions = $assignment->submissions->count();
                                        $gradedSubmissions = $assignment->submissions->where('status', 'graded')->count();
                                        $pendingSubmissions = $assignment->submissions->where('status', 'pending')->count();
                                        $lateSubmissions = $assignment->submissions->where('is_late', true)->count();
                                    @endphp
                                    
                                    <div class="row text-center">
                                        <div class="col-6 mb-3">
                                            <div class="border rounded p-2">
                                                <h4 class="text-primary mb-0">{{ $totalSubmissions }}</h4>
                                                <small class="text-muted">Total Submissions</small>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <div class="border rounded p-2">
                                                <h4 class="text-success mb-0">{{ $gradedSubmissions }}</h4>
                                                <small class="text-muted">Graded</small>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <div class="border rounded p-2">
                                                <h4 class="text-warning mb-0">{{ $pendingSubmissions }}</h4>
                                                <small class="text-muted">Pending</small>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <div class="border rounded p-2">
                                                <h4 class="text-danger mb-0">{{ $lateSubmissions }}</h4>
                                                <small class="text-muted">Late</small>
                                            </div>
                                        </div>
                                    </div>

                                    @if($totalSubmissions > 0)
                                        <div class="progress mb-2">
                                            <div class="progress-bar bg-success" style="width: {{ ($gradedSubmissions / $totalSubmissions) * 100 }}%"></div>
                                        </div>
                                        <small class="text-muted">Grading Progress: {{ round(($gradedSubmissions / $totalSubmissions) * 100, 1) }}%</small>
                                    @endif
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('teacher.assignments.edit', $assignment) }}" class="btn btn-warning">
                                            <i class="fas fa-edit me-2"></i>Edit Assignment
                                        </a>
                                        <a href="{{ route('teacher.assignments.submissions', $assignment) }}" class="btn btn-info">
                                            <i class="fas fa-file-alt me-2"></i>View Submissions
                                        </a>
                                        @if($assignment->status === 'draft')
                                            <form method="POST" action="{{ route('teacher.assignments.update', $assignment) }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="published">
                                                <button type="submit" class="btn btn-success w-100">
                                                    <i class="fas fa-check me-2"></i>Publish Assignment
                                                </button>
                                            </form>
                                        @elseif($assignment->status === 'published')
                                            <form method="POST" action="{{ route('teacher.assignments.update', $assignment) }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="closed">
                                                <button type="submit" class="btn btn-secondary w-100">
                                                    <i class="fas fa-lock me-2"></i>Close Assignment
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
