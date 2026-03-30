@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-user-check me-2"></i>My Attendance</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                @if($attendanceByCourse && $attendanceByCourse->count() > 0)
                    <select class="form-select form-select-sm" onchange="if(this.value) window.location.href='/student/attendance?course_id=' + this.value">
                        <option value="">All Courses</option>
                        @foreach($attendanceByCourse as $courseData)
                            <option value="{{ $courseData['course']->id }}">
                                {{ $courseData['course']->title }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
        </div>
    </div>

    <!-- Attendance Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h3 class="mb-0">{{ $attendanceStats['present'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Present</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                    <h3 class="mb-0">{{ $attendanceStats['absent'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Absent</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                    <h3 class="mb-0">{{ $attendanceStats['late'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Late</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-percentage fa-3x text-info mb-3"></i>
                    <h3 class="mb-0">{{ number_format($attendanceStats['percentage'] ?? 0, 1) }}%</h3>
                    <p class="text-muted mb-0">Attendance Rate</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Attendance by Course -->
        <div class="col-md-6 mb-4">
            <div class="content-card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-book me-2"></i>Attendance by Course</h5>
                </div>
                <div class="card-body">
                    @if($attendanceByCourse && $attendanceByCourse->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th class="text-center">Rate</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendanceByCourse as $courseData)
                                        <tr>
                                            <td>
                                                <strong>{{ $courseData['course']->title }}</strong>
                                                <br><small class="text-muted">{{ $courseData['course']->code }}</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-{{ ($courseData['attendance_percentage'] ?? 0) >= 75 ? 'success' : (($courseData['attendance_percentage'] ?? 0) >= 50 ? 'warning' : 'danger') }}">
                                                    {{ number_format($courseData['attendance_percentage'] ?? 0, 1) }}%
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="/student/attendance?course_id={{ $courseData['course']->id }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-book fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No course attendance data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Monthly Trend -->
        <div class="col-md-6 mb-4">
            <div class="content-card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-chart-line me-2"></i>Monthly Trend</h5>
                </div>
                <div class="card-body">
                    @if($monthlyTrend && $monthlyTrend->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th class="text-center">Present</th>
                                        <th class="text-center">Absent</th>
                                        <th class="text-center">Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($monthlyTrend as $monthData)
                                        <tr>
                                            <td>{{ $monthData['month'] }}</td>
                                            <td class="text-center"><span class="badge bg-success">{{ $monthData['present'] }}</span></td>
                                            <td class="text-center"><span class="badge bg-danger">{{ $monthData['absent'] }}</span></td>
                                            <td class="text-center">
                                                <span class="badge bg-{{ ($monthData['attendance_percentage'] ?? 0) >= 75 ? 'success' : (($monthData['attendance_percentage'] ?? 0) >= 50 ? 'warning' : 'danger') }}">
                                                    {{ number_format($monthData['attendance_percentage'] ?? 0, 1) }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-line fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No trend data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance -->
    <div class="content-card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Recent Attendance</h5>
        </div>
        <div class="card-body">
            @if($recentAttendance && $recentAttendance->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Course</th>
                                <th>Teacher</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAttendance as $attendance)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($attendance->marked_at)->format('M d, Y') }}</td>
                                    <td>
                                        <strong>{{ $attendance->timetableLesson->course->title ?? 'N/A' }}</strong>
                                    </td>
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
                                        @else
                                            <span class="badge bg-secondary">{{ $attendance->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No attendance records yet.</p>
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
