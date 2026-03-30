@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Timetable Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('teacher.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item active">{{ $timetable->name }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">{{ $timetable->name }}</h5>
                        <div>
                            <a href="{{ route('teacher.timetables.today', $timetable) }}" class="btn btn-success btn-sm">
                                <i class="fas fa-calendar-day me-1"></i>Today's Schedule
                            </a>
                            <a href="{{ route('teacher.timetables.upcoming.specific', $timetable) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-calendar-plus me-1"></i>Upcoming
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Timetable Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="fas fa-info-circle me-2"></i>Timetable Information</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Batch:</strong></td>
                                    <td>{{ $timetable->batch->batch_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Degree:</strong></td>
                                    <td>{{ $timetable->batch->degree->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Semester:</strong></td>
                                    <td>{{ $timetable->semester->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $timetable->status === 'active' ? 'success' : ($timetable->status === 'draft' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($timetable->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-calendar me-2"></i>Schedule Period</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Start Date:</strong></td>
                                    <td>{{ $timetable->start_date ? $timetable->start_date->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>End Date:</strong></td>
                                    <td>{{ $timetable->end_date ? $timetable->end_date->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td>
                                        @if($timetable->start_date && $timetable->end_date)
                                            {{ $timetable->start_date->diffInDays($timetable->end_date) + 1 }} days
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($timetable->description)
                        <div class="mb-4">
                            <h6><i class="fas fa-file-text me-2"></i>Description</h6>
                            <div class="border rounded p-3 bg-light">
                                {{ $timetable->description }}
                            </div>
                        </div>
                    @endif

                    <!-- My Lessons in this Timetable -->
                    <div class="mb-4">
                        <h6><i class="fas fa-chalkboard-teacher me-2"></i>My Lessons</h6>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Lesson</th>
                                        <th>Course</th>
                                        <th>Type</th>
                                        <th>Time</th>
                                        <th>Room</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($timetable->lessons()->where('teacher_id', auth()->user()->teacher->id)->with(['course', 'lesson', 'slot'])->get() as $lesson)
                                        <tr>
                                            <td>{{ $lesson->lesson->title ?? 'N/A' }}</td>
                                            <td>{{ $lesson->course->title ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $lesson->lesson_type === 'lecture' ? 'primary' : 'secondary' }}">
                                                    {{ ucfirst($lesson->lesson_type) }}
                                                </span>
                                            </td>
                                            <td>{{ $lesson->slot->start_time ?? 'N/A' }}</td>
                                            <td>{{ $lesson->room ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $lesson->status === 'completed' ? 'success' : ($lesson->status === 'ongoing' ? 'warning' : ($lesson->status === 'cancelled' ? 'danger' : 'primary')) }}">
                                                    {{ ucfirst($lesson->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('teacher.timetable-lessons.show', $lesson) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($lesson->status === 'scheduled')
                                                        @if($lesson->lesson_type === 'lecture')
                                                            <form method="POST" action="{{ route('teacher.timetable-lessons.start', $lesson->id) }}" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-success btn-sm">
                                                                    <i class="fas fa-play"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form method="POST" action="{{ route('teacher.timetable-lessons.complete', $lesson->id) }}" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-primary btn-sm">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="cancelLesson({{ $lesson->id }}, '{{ $lesson->lesson->title ?? 'N/A' }}')">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    @elseif($lesson->status === 'ongoing')
                                                        <form method="POST" action="{{ route('teacher.timetable-lessons.end', $lesson->id) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-warning btn-sm">
                                                                <i class="fas fa-stop"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="cancelLesson({{ $lesson->id }}, '{{ $lesson->lesson->title ?? 'N/A' }}')">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">
                                                <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i>
                                                <p>No lessons assigned to you in this timetable</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Quick Stats -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Lesson Statistics</h6>
                </div>
                <div class="card-body">
                    @php
                        $myLessons = $timetable->lessons()->where('teacher_id', auth()->user()->teacher->id);
                        $totalLessons = $myLessons->count();
                        $completedLessons = $myLessons->where('status', 'completed')->count();
                        $scheduledLessons = $myLessons->where('status', 'scheduled')->count();
                        $ongoingLessons = $myLessons->where('status', 'ongoing')->count();
                        $cancelledLessons = $myLessons->where('status', 'cancelled')->count();
                    @endphp
                    
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border rounded p-2">
                                <h4 class="text-primary mb-0">{{ $totalLessons }}</h4>
                                <small class="text-muted">Total Lessons</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-2">
                                <h4 class="text-success mb-0">{{ $completedLessons }}</h4>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-2">
                                <h4 class="text-info mb-0">{{ $scheduledLessons }}</h4>
                                <small class="text-muted">Scheduled</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-2">
                                <h4 class="text-warning mb-0">{{ $ongoingLessons }}</h4>
                                <small class="text-muted">Ongoing</small>
                            </div>
                        </div>
                    </div>

                    @if($totalLessons > 0)
                        <div class="progress mb-2">
                            <div class="progress-bar bg-success" style="width: {{ ($completedLessons / $totalLessons) * 100 }}%"></div>
                        </div>
                        <small class="text-muted">Completion Rate: {{ round(($completedLessons / $totalLessons) * 100, 1) }}%</small>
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
                        <a href="{{ route('teacher.timetables.today', $timetable) }}" class="btn btn-success">
                            <i class="fas fa-calendar-day me-2"></i>Today's Schedule
                        </a>
                        <a href="{{ route('teacher.timetables.upcoming.specific', $timetable) }}" class="btn btn-info">
                            <i class="fas fa-calendar-plus me-2"></i>Upcoming Lessons
                        </a>
                        <a href="{{ route('teacher.timetables.history.specific', $timetable) }}" class="btn btn-secondary">
                            <i class="fas fa-history me-2"></i>Lesson History
                        </a>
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
