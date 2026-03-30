@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header fade-in-up">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-user-check"></i> Attendance Management</h1>
                <p class="mb-0 text-muted">Monitor and manage student attendance across your courses</p>
            </div>
            <div>
                <span class="badge bg-primary fs-6">{{ count($attendanceStats) }} Courses</span>
            </div>
        </div>
    </div>

    <!-- Attendance Overview -->
    @if(count($attendanceStats) > 0)
        <div class="row">
            @foreach($attendanceStats as $courseId => $stats)
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="card-modern fade-in-up">
                    <div class="card-header-modern">
                        <h5 class="mb-0">{{ $stats['course']->title }}</h5>
                        <small class="text-white-50">{{ $stats['course']->code ?? 'N/A' }}</small>
                    </div>
                    <div class="card-body-modern">
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <div class="stats-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h4 class="mb-1">{{ $stats['total_students'] }}</h4>
                                <small class="text-muted">Students</small>
                            </div>
                            <div class="col-4">
                                <div class="stats-icon">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                                <h4 class="mb-1">{{ $stats['total_lessons'] }}</h4>
                                <small class="text-muted">Lessons</small>
                            </div>
                            <div class="col-4">
                                <div class="stats-icon">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <h4 class="mb-1">{{ $stats['average_attendance'] }}%</h4>
                                <small class="text-muted">Avg Attendance</small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                @if($stats['total_students'] > 0)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">No Students</span>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('teacher.attendance.course', $stats['course']) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Summary Statistics -->
        <div class="row">
            <div class="col-12">
                <div class="card-modern fade-in-up">
                    <div class="card-header-modern">
                        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Attendance Summary</h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <h3 class="text-primary">{{ count($attendanceStats) }}</h3>
                                    <p class="mb-0 text-muted">Total Courses</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <h3 class="text-success">{{ array_sum(array_column($attendanceStats, 'total_students')) }}</h3>
                                    <p class="mb-0 text-muted">Total Students</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <h3 class="text-info">{{ array_sum(array_column($attendanceStats, 'total_lessons')) }}</h3>
                                    <p class="mb-0 text-muted">Total Lessons</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <h3 class="text-warning">
                                        {{ count($attendanceStats) > 0 ? round(array_sum(array_column($attendanceStats, 'average_attendance')) / count($attendanceStats), 1) : 0 }}%
                                    </h3>
                                    <p class="mb-0 text-muted">Overall Average</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-user-check"></i>
            <h5>No attendance data available</h5>
            <p>You haven't been assigned any courses yet, or no lessons have been scheduled.</p>
            <a href="{{ route('teacher.courses.index') }}" class="btn btn-primary">
                <i class="fas fa-book"></i> View My Courses
            </a>
        </div>
    @endif
</div>
@endsection