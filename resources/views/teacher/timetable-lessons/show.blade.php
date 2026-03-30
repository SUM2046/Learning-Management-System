@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-calendar-alt me-2"></i>Timetable Lesson Details</h4>
                        <div>
                            <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="mb-3">{{ $timetableLesson->lesson->title ?? 'N/A' }}</h2>
                            
                            <div class="mb-4">
                                <h5>Lesson Information</h5>
                                <div class="border rounded p-3 bg-light">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Course:</strong> {{ $timetableLesson->course->title ?? 'N/A' }}<br>
                                            <strong>Lesson Type:</strong> 
                                            <span class="badge bg-{{ $timetableLesson->lesson_type === 'lecture' ? 'primary' : 'secondary' }}">
                                                {{ ucfirst($timetableLesson->lesson_type) }}
                                            </span><br>
                                            <strong>Room:</strong> {{ $timetableLesson->room ?? 'N/A' }}<br>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Scheduled Time:</strong> {{ $timetableLesson->slot->start_time ?? 'N/A' }}<br>
                                            <strong>Duration:</strong> {{ $timetableLesson->slot->duration ?? 'N/A' }}<br>
                                            <strong>Status:</strong> 
                                            <span class="badge bg-{{ $timetableLesson->status === 'completed' ? 'success' : ($timetableLesson->status === 'ongoing' ? 'warning' : ($timetableLesson->status === 'cancelled' ? 'danger' : 'primary')) }}">
                                                {{ ucfirst($timetableLesson->status) }}
                                            </span><br>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($timetableLesson->notes)
                                <div class="mb-4">
                                    <h5>Notes</h5>
                                    <div class="border rounded p-3 bg-light">
                                        {{ $timetableLesson->notes }}
                                    </div>
                                </div>
                            @endif

                            @if($timetableLesson->status === 'ongoing' && $timetableLesson->attendances->count() > 0)
                                <div class="mb-4">
                                    <h5>Attendance</h5>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Student</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($timetableLesson->attendances as $attendance)
                                                    <tr>
                                                        <td>{{ $attendance->student->user->name ?? 'N/A' }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $attendance->status === 'present' ? 'success' : ($attendance->status === 'late' ? 'warning' : ($attendance->status === 'excused' ? 'info' : 'danger')) }}">
                                                                {{ ucfirst($attendance->status) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group btn-group-sm">
                                                                <button class="btn btn-outline-success" onclick="markAttendance({{ $attendance->id }}, 'present')">Present</button>
                                                                <button class="btn btn-outline-warning" onclick="markAttendance({{ $attendance->id }}, 'late')">Late</button>
                                                                <button class="btn btn-outline-danger" onclick="markAttendance({{ $attendance->id }}, 'absent')">Absent</button>
                                                                <button class="btn btn-outline-info" onclick="markAttendance({{ $attendance->id }}, 'excused')">Excused</button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Lesson Actions</h6>
                                </div>
                                <div class="card-body">
                                    @if($timetableLesson->status === 'scheduled')
                                        @if($timetableLesson->lesson_type === 'lecture')
                                            <form method="POST" action="{{ route('teacher.timetable-lessons.start', $timetableLesson->id) }}" class="mb-2">
                                                @csrf
                                                <button type="submit" class="btn btn-success w-100">
                                                    <i class="fas fa-play me-2"></i>Start Lesson
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('teacher.timetable-lessons.complete', $timetableLesson->id) }}" class="mb-2">
                                                @csrf
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-check me-2"></i>Mark Complete
                                                </button>
                                            </form>
                                        @endif
                                        <button type="button" class="btn btn-danger w-100" onclick="cancelLesson({{ $timetableLesson->id }}, '{{ $timetableLesson->lesson->title ?? 'N/A' }}')">
                                            <i class="fas fa-times me-2"></i>Cancel Lesson
                                        </button>
                                    @elseif($timetableLesson->status === 'ongoing')
                                        <form method="POST" action="{{ route('teacher.timetable-lessons.end', $timetableLesson->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-warning w-100">
                                                <i class="fas fa-stop me-2"></i>End Lesson
                                            </button>
                                        </form>
                                    @else
                                        <div class="text-center text-muted">
                                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                                            <p>Lesson {{ ucfirst($timetableLesson->status) }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-clock me-2"></i>Timing Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Scheduled Start:</strong></td>
                                            <td>{{ $timetableLesson->slot->start_time ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Scheduled End:</strong></td>
                                            <td>{{ $timetableLesson->slot->end_time ?? 'N/A' }}</td>
                                        </tr>
                                        @if($timetableLesson->actual_start_time)
                                        <tr>
                                            <td><strong>Actual Start:</strong></td>
                                            <td>{{ $timetableLesson->actual_start_time->format('H:i') }}</td>
                                        </tr>
                                        @endif
                                        @if($timetableLesson->actual_end_time)
                                        <tr>
                                            <td><strong>Actual End:</strong></td>
                                            <td>{{ $timetableLesson->actual_end_time->format('H:i') }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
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
function markAttendance(attendanceId, status) {
    // This would need to be implemented with AJAX
    console.log('Mark attendance:', attendanceId, status);
    // You can implement AJAX call here to update attendance
}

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
