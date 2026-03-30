@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header fade-in-up">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-tachometer-alt"></i> Teacher Dashboard</h1>
                <p class="mb-0 text-muted">Welcome back, {{ Auth::user()->name }}! Here's your teaching overview.</p>
            </div>
            <div>
                <span class="badge bg-primary fs-6">{{ now()->format('l, F j, Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card primary fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3 class="mb-1">{{ $courses->count() }}</h3>
                <p class="mb-0 text-muted">My Courses</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card success fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="mb-1">{{ $totalStudents }}</h3>
                <p class="mb-0 text-muted">Total Students</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card info fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-play-circle"></i>
                </div>
                <h3 class="mb-1">{{ $completedLessons }}</h3>
                <p class="mb-0 text-muted">Completed Lessons</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stats-card warning fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3 class="mb-1">{{ $pendingAssignments->count() }}</h3>
                <p class="mb-0 text-muted">Pending Grading</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Today's Schedule -->
        <div class="col-lg-6 mb-4">
            <div class="card-modern fade-in-up">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="fas fa-calendar-day"></i> Today's Schedule</h5>
                </div>
                <div class="card-body-modern">
                    @if($todayLessons->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($todayLessons as $lesson)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <h6 class="mb-1">{{ $lesson->course->title ?? 'N/A' }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $lesson->slot->start_time ?? 'N/A' }} - {{ $lesson->slot->end_time ?? 'N/A' }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $lesson->room ?? 'TBA' }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-{{ $lesson->status === 'ongoing' ? 'success' : 'primary' }} mb-2">
                                        {{ ucfirst($lesson->status) }}
                                    </span>
                                    <br>
                                    @if($lesson->status === 'scheduled')
                                        @if($lesson->lesson_type === 'lecture')
                                            <form method="POST" action="{{ route('teacher.timetable-lessons.start', $lesson->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-play"></i> Start
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('teacher.timetable-lessons.complete', $lesson->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-check"></i> Mark Complete
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" class="btn btn-danger btn-sm" onclick="cancelLesson({{ $lesson->id }}, '{{ $lesson->lesson->title ?? 'N/A' }}')">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    @elseif($lesson->status === 'ongoing')
                                        <form method="POST" action="{{ route('teacher.timetable-lessons.end', $lesson->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm">
                                                <i class="fas fa-stop"></i> End
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <h5>No lessons scheduled for today</h5>
                            <p>Enjoy your free day!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Upcoming Lessons -->
        <div class="col-lg-6 mb-4">
            <div class="card-modern fade-in-up">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Upcoming Lessons</h5>
                </div>
                <div class="card-body-modern">
                    @if($upcomingLessons->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($upcomingLessons as $lesson)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <h6 class="mb-1">{{ $lesson->course->title ?? 'N/A' }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $lesson->created_at->format('M j, Y') }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $lesson->slot->start_time ?? 'N/A' }} - {{ $lesson->slot->end_time ?? 'N/A' }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-info mb-2">Scheduled</span>
                                    <br>
                                    <a href="{{ route('teacher.lessons.show', $lesson->id) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('teacher.timetables.upcoming') }}" class="btn btn-primary">
                                <i class="fas fa-calendar-alt"></i> View All Upcoming
                            </a>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-calendar-check"></i>
                            <h5>No upcoming lessons</h5>
                            <p>All lessons are completed or scheduled!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Lessons -->
        <div class="col-lg-6 mb-4">
            <div class="card-modern fade-in-up">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Recent Lessons</h5>
                </div>
                <div class="card-body-modern">
                    @if($recentLessons->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentLessons as $lesson)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <h6 class="mb-1">{{ $lesson->course->title ?? 'N/A' }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $lesson->created_at->format('M j, Y') }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $lesson->slot->start_time ?? 'N/A' }} - {{ $lesson->slot->end_time ?? 'N/A' }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-{{ $lesson->status === 'completed' ? 'success' : 'danger' }} mb-2">
                                        {{ ucfirst($lesson->status) }}
                                    </span>
                                    <br>
                                    <a href="{{ route('teacher.lessons.show', $lesson->id) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-history"></i>
                            <h5>No recent lessons</h5>
                            <p>Start teaching to see your lesson history!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Pending Assignments -->
        <div class="col-lg-6 mb-4">
            <div class="card-modern fade-in-up">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="fas fa-tasks"></i> Pending Grading</h5>
                </div>
                <div class="card-body-modern">
                    @if($pendingAssignments->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($pendingAssignments as $assignment)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <h6 class="mb-1">{{ $assignment->title }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-book me-1"></i>
                                        {{ $assignment->course->title ?? 'N/A' }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-users me-1"></i>
                                        {{ $assignment->submissions->count() }} submissions
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning mb-2">Pending</span>
                                    <br>
                                    <a href="{{ route('teacher.assignments.submissions', $assignment->id) }}" class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-edit"></i> Grade
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('teacher.assignments.index') }}" class="btn btn-warning">
                                <i class="fas fa-tasks"></i> View All Assignments
                            </a>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-check-circle"></i>
                            <h5>All caught up!</h5>
                            <p>No pending assignments to grade.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card-modern fade-in-up">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('teacher.timetables.today') }}" class="btn btn-primary w-100">
                                <i class="fas fa-calendar-day"></i><br>
                                Today's Schedule
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('teacher.assignments.create') }}" class="btn btn-success w-100">
                                <i class="fas fa-plus"></i><br>
                                Create Assignment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('teacher.attendance.index') }}" class="btn btn-info w-100">
                                <i class="fas fa-user-check"></i><br>
                                Mark Attendance
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('teacher.grades.index') }}" class="btn btn-warning w-100">
                                <i class="fas fa-chart-line"></i><br>
                                View Grades
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Lesson Modal -->
<div class="modal fade" id="cancelLessonModal" tabindex="-1" aria-labelledby="cancelLessonModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelLessonModalLabel">Cancel Lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> Students will be notified via email about this cancellation.
                </div>
                <p>You are about to cancel the lesson: <strong id="cancelLessonTitle"></strong></p>
                <div class="mb-3">
                    <label for="cancelReason" class="form-label">Reason for cancellation <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="cancelReason" rows="3" placeholder="Please provide a reason for cancelling this lesson..." required></textarea>
                </div>
                <input type="hidden" id="cancelLessonId" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitCancelLesson()">
                    <i class="fas fa-times me-2"></i>Cancel Lesson
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh dashboard every 5 minutes
setInterval(function() {
    location.reload();
}, 300000);

// Add some interactive features
document.addEventListener('DOMContentLoaded', function() {
    // Add click animations to cards
    const cards = document.querySelectorAll('.stats-card, .card-modern');
    cards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
});

// Cancel Lesson Function
function cancelLesson(lessonId, lessonTitle) {
    // Set the lesson details in the modal
    document.getElementById('cancelLessonTitle').textContent = lessonTitle;
    document.getElementById('cancelLessonId').value = lessonId;
    document.getElementById('cancelReason').value = '';
    
    // Show the modal with no backdrop
    const modal = new bootstrap.Modal(document.getElementById('cancelLessonModal'), {
        backdrop: false,
        keyboard: true,
        focus: true
    });
    modal.show();
}

// Submit cancel lesson form
function submitCancelLesson() {
    const reason = document.getElementById('cancelReason').value.trim();
    const lessonId = document.getElementById('cancelLessonId').value;
    const lessonTitle = document.getElementById('cancelLessonTitle').textContent;
    
    if (!reason) {
        alert('Please provide a reason for cancelling the lesson.');
        return;
    }
    
    // Create a form and submit it
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/teacher/timetable-lessons/${lessonId}/cancel`;
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfToken);
    
    // Add reason
    const reasonInput = document.createElement('input');
    reasonInput.type = 'hidden';
    reasonInput.name = 'reason';
    reasonInput.value = reason;
    form.appendChild(reasonInput);
    
    // Submit form
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection