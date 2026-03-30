@extends('layouts.teacher')

@section('title', 'View Exam')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">{{ $exam->title }}</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('teacher.exams.index') }}">Exams</a></li>
                            <li class="breadcrumb-item active">View</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    @if(!$exam->hasStarted())
                        <a href="{{ route('teacher.exams.edit', $exam) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit me-2"></i>Edit Exam
                        </a>
                    @endif
                    <a href="{{ route('teacher.exams.submissions', $exam) }}" class="btn btn-info me-2">
                        <i class="fas fa-file-alt me-2"></i>View Submissions
                    </a>
                    <a href="{{ route('teacher.exams.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Exams
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Exam Details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Exam Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Course:</strong> {{ $exam->course->title }}<br>
                                    <strong>Type:</strong> 
                                    @if($exam->type === 'physical')
                                        <span class="badge bg-info">
                                            <i class="fas fa-map-marker-alt me-1"></i>Physical Exam
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            <i class="fas fa-laptop me-1"></i>Online Exam
                                        </span>
                                    @endif
                                    <br>
                                    <strong>Status:</strong> 
                                    @if($exam->status === 'draft')
                                        <span class="badge bg-secondary">DRAFT</span>
                                    @elseif($exam->status === 'published')
                                        <span class="badge bg-success">PUBLISHED</span>
                                    @else
                                        <span class="badge bg-primary">COMPLETED</span>
                                    @endif
                                    <br>
                                    <strong>Max Points:</strong> {{ $exam->max_points ?? 'N/A' }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Start Time:</strong> 
                                    {{ $exam->start_time->format('M d, Y H:i') }}
                                    @if($exam->start_time->isFuture())
                                        <br><small class="text-info">Upcoming</small>
                                    @elseif($exam->start_time->isPast())
                                        <br><small class="text-success">Started</small>
                                    @endif
                                    <br>
                                    <strong>End Time:</strong> 
                                    {{ $exam->end_time->format('M d, Y H:i') }}
                                    @if($exam->end_time->isPast())
                                        <br><small class="text-danger">Ended</small>
                                    @elseif($exam->end_time->diffInHours() <= 24)
                                        <br><small class="text-warning">Ending Soon</small>
                                    @endif
                                    <br>
                                    @if($exam->duration_minutes)
                                        <strong>Duration:</strong> {{ $exam->duration_minutes }} minutes
                                    @endif
                                </div>
                            </div>

                            @if($exam->description)
                                <hr>
                                <h6>Description:</h6>
                                <p>{{ $exam->description }}</p>
                            @endif

                            @if($exam->instructions)
                                <hr>
                                <h6>Instructions:</h6>
                                <div class="alert alert-info">
                                    {{ $exam->instructions }}
                                </div>
                            @endif

                            @if($exam->type === 'physical' && $exam->location)
                                <hr>
                                <h6>Exam Location:</h6>
                                <div class="alert alert-warning">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    <strong>{{ $exam->location }}</strong>
                                </div>
                            @endif

                            @if($exam->type === 'online' && $exam->file_path)
                                <hr>
                                <h6>Exam File:</h6>
                                <div class="alert alert-success">
                                    <i class="fas fa-file-pdf me-2"></i>
                                    <strong>{{ basename($exam->file_path) }}</strong>
                                    <br><small>PDF file uploaded for online exam</small>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Time Status -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Exam Timeline</h6>
                        </div>
                        <div class="card-body">
                            @php
                                $timeStatus = $exam->getTimeStatus();
                                $now = now();
                            @endphp
                            
                            <div class="timeline">
                                <div class="timeline-item {{ $exam->start_time->isPast() ? 'completed' : ($exam->start_time->isFuture() ? 'upcoming' : 'current') }}">
                                    <div class="timeline-marker">
                                        <i class="fas fa-play"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Exam Start</h6>
                                        <p class="text-muted">{{ $exam->start_time->format('M d, Y H:i') }}</p>
                                        @if($exam->start_time->isPast())
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($exam->start_time->isFuture())
                                            <span class="badge bg-info">Upcoming</span>
                                        @else
                                            <span class="badge bg-warning">Current</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="timeline-item {{ $exam->end_time->isPast() ? 'completed' : ($exam->isActive() ? 'current' : 'upcoming') }}">
                                    <div class="timeline-marker">
                                        <i class="fas fa-stop"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6>Exam End</h6>
                                        <p class="text-muted">{{ $exam->end_time->format('M d, Y H:i') }}</p>
                                        @if($exam->end_time->isPast())
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($exam->isActive())
                                            <span class="badge bg-warning">Current</span>
                                        @else
                                            <span class="badge bg-info">Upcoming</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Statistics -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Exam Statistics</h6>
                        </div>
                        <div class="card-body">
                            @php
                                $totalSubmissions = $exam->getSubmissionCount();
                                $gradedSubmissions = $exam->getGradedSubmissionCount();
                                $pendingSubmissions = $exam->getPendingSubmissionCount();
                                $absentCount = $exam->getAbsentCount();
                                $totalStudents = $exam->course->enrollments()->where('status', 'active')->count();
                            @endphp
                            
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="stat-item">
                                        <h3 class="text-primary">{{ $totalStudents }}</h3>
                                        <small class="text-muted">Total Students</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="stat-item">
                                        <h3 class="text-info">{{ $totalSubmissions }}</h3>
                                        <small class="text-muted">Submissions</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="stat-item">
                                        <h3 class="text-success">{{ $gradedSubmissions }}</h3>
                                        <small class="text-muted">Graded</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="stat-item">
                                        <h3 class="text-warning">{{ $pendingSubmissions }}</h3>
                                        <small class="text-muted">Pending</small>
                                    </div>
                                </div>
                                @if($absentCount > 0)
                                    <div class="col-12 mb-3">
                                        <div class="stat-item">
                                            <h3 class="text-danger">{{ $absentCount }}</h3>
                                            <small class="text-muted">Absent</small>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <hr>
                            
                            <div class="progress mb-2">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $totalStudents > 0 ? ($gradedSubmissions / $totalStudents) * 100 : 0 }}%">
                                    {{ $totalStudents > 0 ? round(($gradedSubmissions / $totalStudents) * 100) : 0 }}%
                                </div>
                            </div>
                            <small class="text-muted">Grading Progress</small>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('teacher.exams.submissions', $exam) }}" class="btn btn-info">
                                    <i class="fas fa-file-alt me-2"></i>View Submissions
                                </a>
                                
                                <a href="{{ route('teacher.exams.download-student-list', $exam) }}" class="btn btn-success">
                                    <i class="fas fa-download me-2"></i>Download Student List
                                </a>
                                
                                @if($exam->type === 'online')
                                    <a href="{{ route('teacher.exams.download-all-submissions', $exam) }}" class="btn btn-warning">
                                        <i class="fas fa-file-archive me-2"></i>Download All Files
                                    </a>
                                @endif
                                
                                @if(!$exam->hasStarted())
                                    <a href="{{ route('teacher.exams.edit', $exam) }}" class="btn btn-warning">
                                        <i class="fas fa-edit me-2"></i>Edit Exam
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Recent Submissions -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Submissions</h6>
                        </div>
                        <div class="card-body">
                            @if($exam->submissions->count() > 0)
                                @foreach($exam->submissions->take(5) as $submission)
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <strong>{{ $submission->student->user->name }}</strong>
                                            <br><small class="text-muted">{{ $submission->student->student_id }}</small>
                                        </div>
                                        <div class="text-end">
                                            @if($submission->status === 'graded')
                                                <span class="badge bg-success">Graded</span>
                                                @if($submission->grade)
                                                    <br><small class="text-primary">{{ $submission->grade }}/{{ $submission->max_points }}</small>
                                                @endif
                                            @elseif($submission->status === 'submitted')
                                                <span class="badge bg-info">Submitted</span>
                                            @elseif($submission->status === 'absent')
                                                <span class="badge bg-danger">Absent</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if(!$loop->last)
                                        <hr>
                                    @endif
                                @endforeach
                                
                                @if($exam->submissions->count() > 5)
                                    <div class="text-center mt-3">
                                        <a href="{{ route('teacher.exams.submissions', $exam) }}" class="btn btn-sm btn-outline-primary">
                                            View All Submissions
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                    <p>No submissions yet</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
}

.timeline-item.completed .timeline-marker {
    background: #28a745;
    color: white;
}

.timeline-item.current .timeline-marker {
    background: #ffc107;
    color: white;
}

.timeline-item.upcoming .timeline-marker {
    background: #17a2b8;
    color: white;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-weight: 600;
}

.stat-item h3 {
    margin-bottom: 5px;
    font-weight: bold;
}
</style>
@endsection

