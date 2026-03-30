@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-user-check me-2"></i>Course Attendance</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.attendance.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Attendance
                </a>
            </div>
        </div>
    </div>

    <!-- Course Header -->
    <div class="content-card mb-4">
        <div class="card-body">
            <h3>{{ $course->title }}</h3>
            <p class="text-muted mb-0">{{ $course->code }}</p>
        </div>
    </div>

    <!-- Course Stats -->
    @if($courseStats)
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="content-card text-center">
                    <div class="card-body">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h3 class="mb-0">{{ $courseStats['present'] ?? 0 }}</h3>
                        <p class="text-muted mb-0">Present</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="content-card text-center">
                    <div class="card-body">
                        <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                        <h3 class="mb-0">{{ $courseStats['absent'] ?? 0 }}</h3>
                        <p class="text-muted mb-0">Absent</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="content-card text-center">
                    <div class="card-body">
                        <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                        <h3 class="mb-0">{{ $courseStats['late'] ?? 0 }}</h3>
                        <p class="text-muted mb-0">Late</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="content-card text-center">
                    <div class="card-body">
                        <i class="fas fa-percentage fa-3x text-info mb-3"></i>
                        <h3 class="mb-0">{{ number_format($courseStats['attendance_percentage'] ?? 0, 1) }}%</h3>
                        <p class="text-muted mb-0">Attendance Rate</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Attendance Records -->
    <div class="content-card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Attendance Records</h5>
        </div>
        <div class="card-body">
            @if($attendanceRecords && $attendanceRecords->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Teacher</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Marked By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attendanceRecords as $attendance)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($attendance->marked_at)->format('M d, Y') }}</td>
                                    <td>
                                        @if($attendance->timetableLesson->teacher)
                                            {{ $attendance->timetableLesson->teacher->user->name }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($attendance->timetableLesson->slot)
                                            {{ $attendance->timetableLesson->slot->start_time }} - {{ $attendance->timetableLesson->slot->end_time }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($attendance->status === 'present')
                                            <span class="badge bg-success">Present</span>
                                        @elseif($attendance->status === 'absent')
                                            <span class="badge bg-danger">Absent</span>
                                        @elseif($attendance->status === 'late')
                                            <span class="badge bg-warning">Late</span>
                                        @elseif($attendance->status === 'excused')
                                            <span class="badge bg-info">Excused</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $attendance->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($attendance->markedBy)
                                            {{ $attendance->markedBy->name }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-user-check fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No attendance records for this course yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }
</style>
@endpush
