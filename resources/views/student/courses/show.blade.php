@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <!-- Course Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <div>
            <h1 class="h2 text-primary"><i class="fas fa-book me-2"></i>{{ $course->title }}</h1>
            <p class="text-muted mb-0">{{ $course->description }}</p>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.courses.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Courses
                </a>
            </div>
        </div>
    </div>

    <!-- Course Info Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card info text-white">
                <div class="stats-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="h5 mb-0">{{ $course->teacher->user->name ?? 'N/A' }}</div>
                <div class="small">Course Teacher</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success text-white">
                <div class="stats-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="h5 mb-0">{{ $courseGrade['overall_letter'] ?? 'N/A' }}</div>
                <div class="small">Overall Grade</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning text-white">
                <div class="stats-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="h5 mb-0">{{ number_format($courseGrade['overall_gpa'] ?? 0, 2) }}</div>
                <div class="small">GPA</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card primary text-white">
                <div class="stats-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="h5 mb-0">{{ number_format($courseGrade['overall_percentage'] ?? 0, 1) }}%</div>
                <div class="small">Total Score</div>
            </div>
        </div>
    </div>

    <!-- Course Grade Breakdown -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="content-card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-tasks me-2"></i>Assignments (40%)</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Marks from Assignments:</span>
                        <strong>{{ number_format($courseGrade['assignment_marks'] ?? 0, 2) }} / 40</strong>
                    </div>
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar bg-success" 
                             style="width: {{ min(($courseGrade['assignment_marks'] ?? 0) / 40 * 100, 100) }}%;">
                            {{ number_format($courseGrade['assignment_marks'] ?? 0, 2) }}
                        </div>
                    </div>
                    <p class="text-muted small mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        Assignments contribute 40% to your final grade
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="content-card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-clipboard-check me-2"></i>Exams (60%)</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Marks from Exams:</span>
                        <strong>{{ number_format($courseGrade['exam_marks'] ?? 0, 2) }} / 60</strong>
                    </div>
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar bg-info" 
                             style="width: {{ min(($courseGrade['exam_marks'] ?? 0) / 60 * 100, 100) }}%;">
                            {{ number_format($courseGrade['exam_marks'] ?? 0, 2) }}
                        </div>
                    </div>
                    <p class="text-muted small mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        Exams contribute 60% to your final grade
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs for Assignments and Exams -->
    <div class="content-card">
        <ul class="nav nav-tabs" id="courseTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">
                    <i class="fas fa-tasks me-2"></i>Assignments ({{ $assignments->count() }})
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="exams-tab" data-bs-toggle="tab" data-bs-target="#exams" type="button" role="tab">
                    <i class="fas fa-clipboard-check me-2"></i>Exams ({{ $exams->count() }})
                </button>
            </li>
        </ul>
        
        <div class="tab-content" id="courseTabsContent">
            <!-- Assignments Tab -->
            <div class="tab-pane fade show active" id="assignments" role="tabpanel">
                <div class="card-body">
                    @if($assignments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Assignment</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Grade</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assignments as $assignment)
                                        @php
                                            $submission = $assignmentSubmissions->get($assignment->id);
                                            $isSubmitted = $submission ? true : false;
                                            $isGraded = $submission && $submission->isGraded();
                                            $isLate = $submission ? $submission->isLate() : false;
                                            $isOverdue = !$isSubmitted && $assignment->due_date < now();
                                        @endphp
                                        <tr>
                                            <td>
                                                <strong>{{ $assignment->title }}</strong>
                                                @if($assignment->max_points)
                                                    <br><small class="text-muted">{{ $assignment->max_points }} points</small>
                                                @endif
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}</td>
                                            <td>
                                                @if($isOverdue)
                                                    <span class="badge bg-danger">Overdue</span>
                                                @elseif($isLate)
                                                    <span class="badge bg-warning">Submitted Late</span>
                                                @elseif($isGraded)
                                                    <span class="badge bg-success">Graded</span>
                                                @elseif($isSubmitted)
                                                    <span class="badge bg-info">Submitted</span>
                                                @else
                                                    <span class="badge bg-secondary">Not Submitted</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($isGraded)
                                                    <strong class="text-success">{{ $submission->final_grade }} / {{ $assignment->max_points }}</strong>
                                                    <br><small>{{ $submission->getGradePercentage() }}% - {{ $submission->getGradeLetter() }}</small>
                                                @elseif($isSubmitted)
                                                    <span class="text-muted">Pending Grading</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('student.assignments.show', $assignment->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No assignments available yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Exams Tab -->
            <div class="tab-pane fade" id="exams" role="tabpanel">
                <div class="card-body">
                    @if($exams->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Exam</th>
                                        <th>Date</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Grade</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($exams as $exam)
                                        @php
                                            $submission = $examSubmissions->get($exam->id);
                                            $isSubmitted = $submission ? true : false;
                                            $isGraded = $submission && $submission->isGraded();
                                        @endphp
                                        <tr>
                                            <td>
                                                <strong>{{ $exam->title }}</strong>
                                                @if($exam->max_points)
                                                    <br><small class="text-muted">{{ $exam->max_points }} points</small>
                                                @endif
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($exam->start_time)->format('M d, Y H:i') }}</td>
                                            <td>{{ $exam->duration ?? 'N/A' }} minutes</td>
                                            <td>
                                                @if($isGraded)
                                                    <span class="badge bg-success">Graded</span>
                                                @elseif($isSubmitted)
                                                    <span class="badge bg-info">Submitted</span>
                                                @else
                                                    <span class="badge bg-secondary">Not Taken</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($isGraded)
                                                    <strong class="text-success">{{ $submission->final_grade }} / {{ $exam->max_points }}</strong>
                                                    <br><small>{{ $submission->getGradePercentage() }}% - {{ $submission->getGradeLetter() }}</small>
                                                @elseif($isSubmitted)
                                                    <span class="text-muted">Pending Grading</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($isSubmitted)
                                                    <a href="{{ route('student.exams.show', $exam->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye me-1"></i>View Result
                                                    </a>
                                                @else
                                                    <a href="{{ route('student.exams.show', $exam->id) }}" class="btn btn-sm btn-success">
                                                        <i class="fas fa-play me-1"></i>Take Exam
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-check fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No exams scheduled yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .nav-tabs .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #6c757d;
        transition: all 0.3s ease;
    }
    
    .nav-tabs .nav-link:hover {
        border-bottom-color: #dee2e6;
        color: #495057;
    }
    
    .nav-tabs .nav-link.active {
        border-bottom-color: #4f46e5;
        color: #4f46e5;
        font-weight: 600;
    }
    
    .table-modern tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-modern tbody tr:hover {
        transform: translateX(5px);
    }
</style>
@endpush
