@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>
                    <i class="fas fa-user-check"></i>{{ $course->title }} - Attendance
                </h1>
                <p class="text-muted mb-0">{{ $course->code ?? 'N/A' }} - Student Attendance Details</p>
            </div>
            <div>
                <a href="{{ route('teacher.attendance.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Attendance
                </a>
            </div>
        </div>
    </div>

    <!-- Course Information -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Course Information
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">COURSE TITLE</label>
                            <div class="form-control-plaintext">{{ $course->title }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">COURSE CODE</label>
                            <div class="form-control-plaintext">{{ $course->code ?? 'Not provided' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">TOTAL STUDENTS</label>
                            <div class="form-control-plaintext">{{ $students->count() }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">TOTAL LESSONS</label>
                            <div class="form-control-plaintext">{{ $lessons->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Summary -->
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Attendance Summary
                    </h5>
                </div>
                <div class="card-body-modern">
                    @if($attendanceData->count() > 0)
                        @php
                            $totalAttendance = $attendanceData->sum('attendance_percentage');
                            $averageAttendance = $totalAttendance / $attendanceData->count();
                        @endphp
                        <div class="text-center">
                            <h2 class="text-primary mb-2">{{ round($averageAttendance, 1) }}%</h2>
                            <p class="text-muted mb-3">Average Attendance</p>
                            
                            <div class="row text-center">
                                <div class="col-6">
                                    <h5 class="text-success">{{ $attendanceData->where('attendance_percentage', '>=', 75)->count() }}</h5>
                                    <small class="text-muted">Good (≥75%)</small>
                                </div>
                                <div class="col-6">
                                    <h5 class="text-warning">{{ $attendanceData->where('attendance_percentage', '<', 75)->where('attendance_percentage', '>=', 50)->count() }}</h5>
                                    <small class="text-muted">Fair (50-74%)</small>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <h5 class="text-danger">{{ $attendanceData->where('attendance_percentage', '<', 50)->count() }}</h5>
                                <small class="text-muted">Poor (<50%)</small>
                            </div>
                        </div>
                    @else
                        <div class="text-center">
                            <i class="fas fa-chart-bar text-muted mb-3" style="font-size: 3rem;"></i>
                            <p class="text-muted">No attendance data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-table me-2"></i>Student Attendance Details
                    </h5>
                </div>
                <div class="card-body-modern">
                    @if($attendanceData->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Student ID</th>
                                        <th>Present Lessons</th>
                                        <th>Total Lessons</th>
                                        <th>Attendance %</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendanceData as $data)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                    <span class="text-white fw-bold small">{{ substr($data['student']->user->name, 0, 2) }}</span>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $data['student']->user->name }}</div>
                                                    <small class="text-muted">{{ $data['student']->user->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $data['student']->student_id ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ $data['present_lessons'] }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $data['total_lessons'] }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress me-2" style="width: 60px; height: 8px;">
                                                    <div class="progress-bar 
                                                        @if($data['attendance_percentage'] >= 75) bg-success
                                                        @elseif($data['attendance_percentage'] >= 50) bg-warning
                                                        @else bg-danger
                                                        @endif" 
                                                        style="width: {{ $data['attendance_percentage'] }}%"></div>
                                                </div>
                                                <span class="fw-bold">{{ $data['attendance_percentage'] }}%</span>
                                            </div>
                                        </td>
                                        <td>
                                            @if($data['attendance_percentage'] >= 75)
                                                <span class="badge bg-success">Good</span>
                                            @elseif($data['attendance_percentage'] >= 50)
                                                <span class="badge bg-warning">Fair</span>
                                            @else
                                                <span class="badge bg-danger">Poor</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('teacher.attendance.student', $data['student']) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i> Details
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-user-check"></i>
                            <h5>No attendance data available</h5>
                            <p>No students are enrolled in this course or no lessons have been conducted yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Lesson Schedule -->
    @if($lessons->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-alt me-2"></i>Lesson Schedule
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Lesson</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>Attendance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lessons as $lesson)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $lesson->lesson->title ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ Str::limit($lesson->lesson->description ?? 'No description', 50) }}</small>
                                        </td>
                                        <td>{{ $lesson->created_at->format('M d, Y') }}</td>
                                        <td>
                                            @if($lesson->slot)
                                                {{ $lesson->slot->start_time }} - {{ $lesson->slot->end_time }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $lesson->status === 'completed' ? 'success' : ($lesson->status === 'ongoing' ? 'warning' : 'primary') }}">
                                                {{ ucfirst($lesson->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($lesson->attendance)
                                                <span class="badge bg-info">{{ $lesson->attendance->count() }} students</span>
                                            @else
                                                <span class="badge bg-secondary">No data</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .form-control-plaintext {
        padding: 0.375rem 0;
        margin-bottom: 0;
        line-height: 1.5;
        color: #6b7280;
        background-color: transparent;
        border: solid transparent;
        border-width: 1px 0;
        min-height: 1.5rem;
    }

    .form-label {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h5 {
        font-weight: 600;
        margin-bottom: 10px;
    }

    .empty-state p {
        margin-bottom: 25px;
        font-size: 1rem;
    }

    .progress {
        background-color: #e9ecef;
        border-radius: 4px;
    }

    .progress-bar {
        border-radius: 4px;
        transition: width 0.3s ease;
    }
</style>
@endsection


