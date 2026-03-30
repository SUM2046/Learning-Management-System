@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-calendar-alt me-2"></i>My Timetable</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.timetable.today') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-calendar-day me-1"></i>Today
                </a>
                <a href="{{ route('student.timetable.upcoming') }}" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-calendar-check me-1"></i>Upcoming
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                    <h4 class="mb-0">{{ $todayClasses->count() }}</h4>
                    <p class="text-muted mb-0">Today's Classes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-arrow-up fa-3x text-success mb-3"></i>
                    <h4 class="mb-0">{{ $upcomingClasses->count() }}</h4>
                    <p class="text-muted mb-0">Upcoming Classes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-calendar-week fa-3x text-info mb-3"></i>
                    <h4 class="mb-0">{{ $lessonsByDay->sum(function($day) { return $day->count(); }) }}</h4>
                    <p class="text-muted mb-0">Weekly Classes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Weekly Timetable -->
    <div class="content-card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-calendar-week me-2"></i>Weekly Schedule</h5>
        </div>
        <div class="card-body">
            @if($lessonsByDay && $lessonsByDay->count() > 0)
                @php
                    $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                @endphp
                <div class="row">
                    @foreach($daysOfWeek as $day)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="border rounded p-3">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fas fa-calendar-day me-2"></i>{{ $day }}
                                </h6>
                                @if($lessonsByDay->has($day) && $lessonsByDay[$day]->count() > 0)
                                    @foreach($lessonsByDay[$day] as $lesson)
                                        <div class="mb-3 p-2 border rounded">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <strong>{{ $lesson->course->title ?? 'N/A' }}</strong>
                                                @if($lesson->status === 'completed')
                                                    <span class="badge bg-success">Completed</span>
                                                @elseif($lesson->status === 'ongoing')
                                                    <span class="badge bg-warning">Ongoing</span>
                                                @elseif($lesson->status === 'scheduled')
                                                    <span class="badge bg-info">Scheduled</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted">
                                                <div><i class="fas fa-clock me-1"></i>{{ $lesson->slot->start_time ?? 'N/A' }} - {{ $lesson->slot->end_time ?? 'N/A' }}</div>
                                                @if($lesson->teacher)
                                                    <div><i class="fas fa-user-tie me-1"></i>{{ $lesson->teacher->user->name }}</div>
                                                @endif
                                                @if($lesson->slot)
                                                    <div><i class="fas fa-map-marker-alt me-1"></i>{{ $lesson->slot->location ?? 'TBA' }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted small mb-0">No classes scheduled</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No timetable available yet.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Today's Classes -->
    @if($todayClasses->count() > 0)
        <div class="content-card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-calendar-day me-2"></i>Today's Classes</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($todayClasses as $lesson)
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0">{{ $lesson->course->title ?? 'N/A' }}</h6>
                                    @if($lesson->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($lesson->status === 'ongoing')
                                        <span class="badge bg-warning">Ongoing</span>
                                    @else
                                        <span class="badge bg-info">Scheduled</span>
                                    @endif
                                </div>
                                <div class="small text-muted mb-2">
                                    <div><i class="fas fa-clock me-1"></i>{{ $lesson->slot->start_time ?? 'N/A' }} - {{ $lesson->slot->end_time ?? 'N/A' }}</div>
                                    @if($lesson->teacher)
                                        <div><i class="fas fa-user-tie me-1"></i>{{ $lesson->teacher->user->name }}</div>
                                    @endif
                                </div>
                                
                                <!-- Mark Attendance Button for Ongoing/Scheduled Lessons -->
                                @php
                                    $now = now();
                                    $startTime = $lesson->slot->start_time;
                                    $endTime = $lesson->slot->end_time;
                                    
                                    // Calculate time buffer for more flexible attendance marking
                                    $timeBuffer = 30; // 30 minutes buffer
                                    $extendedStartTime = $startTime->copy()->subMinutes($timeBuffer);
                                    $extendedEndTime = $endTime->copy()->addMinutes($timeBuffer);
                                    
                                    // Allow attendance marking ONLY if:
                                    // 1. Lesson status is 'ongoing' (teacher has started the class)
                                    // 2. Lesson is not completed or cancelled
                                    $canMark = (
                                        $lesson->status === 'ongoing'
                                    ) && !in_array($lesson->status, ['completed', 'cancelled']);
                                @endphp
                                
                                @if(in_array($lesson->id, $attendanceRecords ?? []))
                                    <div class="alert alert-success p-2 mt-2">
                                        <i class="fas fa-check-circle me-1"></i>
                                        <small>Attendance Marked</small>
                                    </div>
                                @elseif($canMark)
                                    <form action="{{ route('student.timetable.mark-attendance', $lesson->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100 mt-2">
                                            <i class="fas fa-user-check me-1"></i>Mark Attendance
                                        </button>
                                    </form>
                                @elseif($lesson->status === 'completed')
                                    <a href="{{ route('student.timetable.show', $lesson->id) }}" class="btn btn-secondary btn-sm w-100 mt-2">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                @else
                                    <a href="{{ route('student.timetable.show', $lesson->id) }}" class="btn btn-outline-primary btn-sm w-100 mt-2">
                                        <i class="fas fa-info-circle me-1"></i>View Details
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .border.rounded.p-3:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: box-shadow 0.3s ease;
    }
</style>
@endpush
