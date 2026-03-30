@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Today's Schedule</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('teacher.timetables.index') }}">Timetables</a></li>
                        @if(isset($timetable))
                            <li class="breadcrumb-item"><a href="{{ route('teacher.timetables.show', $timetable) }}">{{ $timetable->name }}</a></li>
                        @endif
                        <li class="breadcrumb-item active">Today's Schedule</li>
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
                        <h5 class="card-title mb-0">Today's Lessons - {{ now()->format('M d, Y') }}</h5>
                        <div>
                            @if(isset($timetable))
                                <a href="{{ route('teacher.timetables.show', $timetable) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Timetable
                                </a>
                            @else
                                <a href="{{ route('teacher.timetables.index') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Timetables
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($lessons->count() > 0)
                        <div class="row">
                            @foreach($lessons as $lesson)
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">{{ $lesson->lesson->title ?? 'N/A' }}</h6>
                                            <span class="badge bg-{{ $lesson->lesson_type === 'lecture' ? 'primary' : 'secondary' }}">
                                                {{ ucfirst($lesson->lesson_type) }}
                                            </span>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <strong>Course:</strong> {{ $lesson->course->title ?? 'N/A' }}
                                            </div>
                                            <div class="mb-2">
                                                <strong>Time:</strong> {{ $lesson->slot->start_time ?? 'N/A' }}
                                            </div>
                                            <div class="mb-2">
                                                <strong>Room:</strong> {{ $lesson->room ?? 'N/A' }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Status:</strong> 
                                                <span class="badge bg-{{ $lesson->status === 'completed' ? 'success' : ($lesson->status === 'ongoing' ? 'warning' : ($lesson->status === 'cancelled' ? 'danger' : 'primary')) }}">
                                                    {{ ucfirst($lesson->status) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="btn-group w-100" role="group">
                                                <a href="{{ route('teacher.timetable-lessons.show', $lesson) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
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
                                                                <i class="fas fa-check"></i> Complete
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
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="cancelLesson({{ $lesson->id }}, '{{ $lesson->lesson->title ?? 'N/A' }}')">
                                                        <i class="fas fa-times"></i> Cancel
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-day fa-3x text-muted mb-3"></i>
                            <h5>No lessons scheduled for today</h5>
                            <p class="text-muted">You don't have any lessons scheduled for today in this timetable.</p>
                        </div>
                    @endif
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
