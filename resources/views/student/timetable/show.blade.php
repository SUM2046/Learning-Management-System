@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-book me-2"></i>Lesson Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('student.timetable.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to Timetable
            </a>
        </div>
    </div>

    <!-- Lesson Details -->
    <div class="row">
        <div class="col-md-8">
            <div class="content-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Lesson Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong><i class="fas fa-book text-primary me-2"></i>Course:</strong>
                            <p class="mb-0">{{ $timetableLesson->course->title }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-user-tie text-success me-2"></i>Teacher:</strong>
                            <p class="mb-0">{{ $timetableLesson->teacher->user->name }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong><i class="fas fa-clock text-info me-2"></i>Time:</strong>
                            <p class="mb-0">
                                {{ $timetableLesson->slot->start_time->format('g:i A') }} - {{ $timetableLesson->slot->end_time->format('g:i A') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-calendar text-warning me-2"></i>Date:</strong>
                            <p class="mb-0">{{ $timetableLesson->slot->start_time->format('F d, Y') }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong><i class="fas fa-map-marker-alt text-danger me-2"></i>Room:</strong>
                            <p class="mb-0">{{ $timetableLesson->room ?? 'TBA' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-chalkboard-teacher text-secondary me-2"></i>Type:</strong>
                            <p class="mb-0">
                                <span class="badge bg-primary">{{ ucfirst($timetableLesson->lesson_type ?? 'Lecture') }}</span>
                                @if($timetableLesson->delivery_mode)
                                    <span class="badge bg-info">{{ ucfirst($timetableLesson->delivery_mode) }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($timetableLesson->notes)
                        <div class="alert alert-info">
                            <strong><i class="fas fa-sticky-note me-2"></i>Notes:</strong>
                            <p class="mb-0 mt-2">{{ $timetableLesson->notes }}</p>
                        </div>
                    @endif

                    @if($attendance)
                        <div class="alert alert-{{ $attendance->status === 'present' ? 'success' : 'warning' }}">
                            <strong><i class="fas fa-check-circle me-2"></i>Attendance Status:</strong>
                            <span class="badge bg-{{ $attendance->status === 'present' ? 'success' : 'warning' }} ms-2">
                                {{ ucfirst($attendance->status) }}
                            </span>
                            <small class="d-block mt-2">
                                Marked at: {{ $attendance->marked_at->format('Y-m-d g:i A') }}
                            </small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Lesson Content if available -->
            @if($timetableLesson->lesson)
                <div class="content-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Lesson Content</h5>
                    </div>
                    <div class="card-body">
                        <h5>{{ $timetableLesson->lesson->title }}</h5>
                        @if($timetableLesson->lesson->content)
                            <div class="mt-3">
                                {!! nl2br(e($timetableLesson->lesson->content)) !!}
                            </div>
                        @endif

                        @if($timetableLesson->lesson->video_url)
                            <div class="mt-3">
                                <a href="{{ $timetableLesson->lesson->video_url }}" target="_blank" class="btn btn-primary">
                                    <i class="fas fa-video me-2"></i>Watch Video
                                </a>
                            </div>
                        @endif

                        @if($timetableLesson->lesson->file_path)
                            <div class="mt-3">
                                <a href="{{ Storage::url($timetableLesson->lesson->file_path) }}" target="_blank" class="btn btn-outline-primary">
                                    <i class="fas fa-download me-2"></i>Download File
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Attendance Card -->
            <div class="content-card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-check me-2"></i>Mark Attendance</h5>
                </div>
                <div class="card-body">
                    @php
                        $now = now();
                        $startTime = $timetableLesson->slot->start_time;
                        $endTime = $timetableLesson->slot->end_time;
                        $canMarkAttendance = $now->between($startTime, $endTime);
                    @endphp

                    @if($canMarkAttendance)
                        @if($attendance && $attendance->status === 'present')
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Attendance Marked!</strong>
                                <p class="mb-0 mt-2 small">You have successfully marked your attendance for this class.</p>
                            </div>
                        @else
                            <form action="{{ route('student.timetable.mark-attendance', $timetableLesson->id) }}" method="POST" id="attendance-form">
                                @csrf
                                <div class="alert alert-info">
                                    <i class="fas fa-clock me-2"></i>
                                    <strong>Mark your attendance now!</strong>
                                    <p class="mb-0 mt-2 small">Click the button below to confirm your presence in this class.</p>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-user-check me-2"></i>Mark Attendance
                                </button>
                            </form>
                        @endif
                    @elseif($now->lt($startTime))
                        <div class="alert alert-warning">
                            <i class="fas fa-hourglass-start me-2"></i>
                            <strong>Not Yet Started</strong>
                            <p class="mb-0 mt-2 small">You can mark attendance when the class starts.</p>
                            <p class="mb-0 small"><strong>Starts:</strong> {{ $startTime->format('g:i A') }}</p>
                        </div>
                    @elseif($now->gt($endTime))
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle me-2"></i>
                            <strong>Class Ended</strong>
                            <p class="mb-0 mt-2 small">Attendance marking is no longer available.</p>
                            <p class="mb-0 small"><strong>Ended:</strong> {{ $endTime->format('g:i A') }}</p>
                        </div>
                    @endif

                    <hr class="my-4">

                    <!-- Time Info -->
                    <div class="small">
                        <p class="mb-2"><strong><i class="fas fa-calendar me-2"></i>Class Schedule:</strong></p>
                        <p class="mb-1"><i class="fas fa-play text-success me-2"></i>Start: {{ $startTime->format('g:i A') }}</p>
                        <p class="mb-0"><i class="fas fa-stop text-danger me-2"></i>End: {{ $endTime->format('g:i A') }}</p>
                    </div>
                </div>
            </div>

            <!-- Class Status -->
            <div class="content-card mt-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Class Status</h5>
                </div>
                <div class="card-body">
                    @if($timetableLesson->status === 'completed')
                        <span class="badge bg-success fs-6 w-100 py-2">Completed</span>
                    @elseif($timetableLesson->status === 'ongoing')
                        <span class="badge bg-warning fs-6 w-100 py-2">Ongoing</span>
                    @elseif($timetableLesson->status === 'scheduled')
                        <span class="badge bg-info fs-6 w-100 py-2">Scheduled</span>
                    @else
                        <span class="badge bg-secondary fs-6 w-100 py-2">{{ ucfirst($timetableLesson->status) }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('attendance-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (confirm('Are you sure you want to mark your attendance?')) {
        this.submit();
    }
});
</script>
@endpush
