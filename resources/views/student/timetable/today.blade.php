@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-calendar-day me-2"></i>Today's Schedule</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.timetable.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Timetable
                </a>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-calendar-day me-2"></i>{{ \Carbon\Carbon::today()->format('l, F d, Y') }}
            </h5>
        </div>
        <div class="card-body">
            @if($todayClasses->count() > 0)
                <div class="row">
                    @foreach($todayClasses as $lesson)
                        <div class="col-md-6 mb-4">
                            <div class="border rounded p-3">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="mb-0">{{ $lesson->course->title ?? 'N/A' }}</h5>
                                    @if($lesson->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($lesson->status === 'ongoing')
                                        <span class="badge bg-warning">Ongoing</span>
                                    @else
                                        <span class="badge bg-info">Scheduled</span>
                                    @endif
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-12 mb-2">
                                        <i class="fas fa-clock me-2 text-primary"></i>
                                        <strong>Time:</strong> {{ $lesson->slot->start_time ?? 'N/A' }} - {{ $lesson->slot->end_time ?? 'N/A' }}
                                    </div>
                                    @if($lesson->teacher)
                                        <div class="col-12 mb-2">
                                            <i class="fas fa-user-tie me-2 text-info"></i>
                                            <strong>Teacher:</strong> {{ $lesson->teacher->user->name }}
                                        </div>
                                    @endif
                                    @if($lesson->slot && $lesson->slot->location)
                                        <div class="col-12 mb-2">
                                            <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                            <strong>Location:</strong> {{ $lesson->slot->location }}
                                        </div>
                                    @endif
                                </div>

                                @if($lesson->status === 'completed' && $lesson->actual_end_time)
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Class completed at {{ \Carbon\Carbon::parse($lesson->actual_end_time)->format('H:i') }}
                                    </div>
                                @elseif($lesson->status === 'ongoing')
                                    <div class="alert alert-warning">
                                        <i class="fas fa-hourglass-half me-2"></i>Class is currently in progress
                                    </div>
                                    
                                    <!-- Mark Attendance Button for Ongoing Classes -->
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
                                        $canMarkAttendance = (
                                            $lesson->status === 'ongoing'
                                        ) && !in_array($lesson->status, ['completed', 'cancelled']);
                                    @endphp
                                    
                                    @if(in_array($lesson->id, $attendanceRecords ?? []))
                                        <div class="alert alert-success p-2 mt-2">
                                            <i class="fas fa-check-circle me-1"></i>
                                            <small>Attendance Already Marked</small>
                                        </div>
                                    @elseif($canMarkAttendance)
                                        <form action="{{ route('student.timetable.mark-attendance', $lesson->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100">
                                                <i class="fas fa-user-check me-1"></i>Mark Attendance
                                            </button>
                                        </form>
                                    @endif
                                @elseif($lesson->status === 'scheduled')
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
                                        $canMarkAttendance = (
                                            $lesson->status === 'ongoing'
                                        ) && !in_array($lesson->status, ['completed', 'cancelled']);
                                    @endphp
                                    
                                    @if(in_array($lesson->id, $attendanceRecords ?? []))
                                        <div class="alert alert-success p-2 mt-2">
                                            <i class="fas fa-check-circle me-1"></i>
                                            <small>Attendance Already Marked</small>
                                        </div>
                                    @elseif($canMarkAttendance)
                                        <div class="alert alert-info">
                                            <i class="fas fa-clock me-2"></i>Class is in session - Mark your attendance
                                        </div>
                                        <form action="{{ route('student.timetable.mark-attendance', $lesson->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm w-100">
                                                <i class="fas fa-user-check me-1"></i>Mark Attendance
                                            </button>
                                        </form>
                                    @elseif($now->lt($startTime))
                                        <div class="alert alert-info">
                                            <i class="fas fa-hourglass-start me-2"></i>Class starts at {{ $startTime->format('H:i') }}
                                        </div>
                                    @elseif($now->gt($endTime))
                                        <div class="alert alert-danger">
                                            <i class="fas fa-times-circle me-2"></i>Class ended at {{ $endTime->format('H:i') }}
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No classes scheduled for today</h4>
                    <p class="text-muted">Enjoy your free time!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
