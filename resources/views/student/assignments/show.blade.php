@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-tasks me-2"></i>Assignment Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.courses.show', $assignment->course_id) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Course
                </a>
            </div>
        </div>
    </div>

    <div class="content-card mb-4">
        <div class="card-header">
            <h5 class="mb-0">{{ $assignment->title }}</h5>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">{{ $assignment->description }}</p>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Course:</strong> {{ $assignment->course->title }}</p>
                    <p><strong>Due Date:</strong> <span class="{{ $assignment->due_date < now() ? 'text-danger' : '' }}">
                        {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y H:i') }}
                    </span></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Max Points:</strong> {{ $assignment->max_points ?? 'N/A' }}</p>
                    @if($assignment->file_path)
                        <p>
                            <a href="{{ route('student.assignments.download', $assignment->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Download File
                            </a>
                        </p>
                    @endif
                </div>
            </div>

            @if($submission)
                <div class="alert alert-{{ $submission->isLate() ? 'warning' : ($submission->isGraded() ? 'success' : 'info') }}">
                    @if($submission->isGraded())
                        <i class="fas fa-check-circle me-2"></i>Assignment graded: <strong>{{ $submission->final_grade }} / {{ $assignment->max_points }}</strong> 
                        ({{ $submission->getGradePercentage() }}% - {{ $submission->getGradeLetter() }})
                    @elseif($submission->isLate())
                        <i class="fas fa-exclamation-triangle me-2"></i>Submitted late on {{ \Carbon\Carbon::parse($submission->submitted_at)->format('M d, Y H:i') }}
                    @else
                        <i class="fas fa-clock me-2"></i>Submitted on {{ \Carbon\Carbon::parse($submission->submitted_at)->format('M d, Y H:i') }} - Pending grading
                    @endif
                </div>

                @if($submission->file_path)
                    <div class="mb-3">
                        <strong>Your Submission:</strong>
                        <a href="{{ route('student.assignments.submission.download', ['assignment' => $assignment->id, 'submission' => $submission->id]) }}" 
                           class="btn btn-sm btn-outline-primary ms-2">
                            <i class="fas fa-download me-1"></i>Download Submission
                        </a>
                    </div>
                @endif
            @else
                <div class="alert alert-warning">
                    @if($assignment->due_date < now())
                        <i class="fas fa-exclamation-circle me-2"></i>This assignment is overdue.
                    @else
                        <i class="fas fa-info-circle me-2"></i>This assignment has not been submitted yet.
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if(!$submission || $submission->isLate())
        <div class="content-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Submit Assignment</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('student.assignments.submit', $assignment->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="file" class="form-label">Upload File</label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Supported formats: PDF, DOC, DOCX, TXT (Max 10MB)</div>
                    </div>

                    <div class="mb-3">
                        <label for="comments" class="form-label">Comments (Optional)</label>
                        <textarea class="form-control @error('comments') is-invalid @enderror" 
                                  id="comments" 
                                  name="comments" 
                                  rows="3" 
                                  placeholder="Add any comments about your submission...">{{ old('comments') }}</textarea>
                        @error('comments')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>Submit Assignment
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
