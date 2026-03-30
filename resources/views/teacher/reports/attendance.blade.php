@extends('layouts.teacher')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1><i class="fas fa-calendar-check me-3"></i>Attendance Reports</h1>
                        <p class="text-muted mb-0">Monitor student attendance in your courses</p>
                    </div>
                    <a href="{{ route('teacher.reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Reports
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card-modern mb-4">
        <div class="card-body-modern">
            <form method="GET" action="{{ route('teacher.reports.attendance') }}">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Filter by Course</label>
                        <select name="course_id" class="form-select">
                            <option value="">All Courses</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary-modern me-2">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <a href="{{ route('teacher.reports.attendance') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance by Course -->
    <div class="card-modern mb-4">
        <div class="card-header-modern">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Attendance Summary by Course</h5>
        </div>
        <div class="card-body-modern">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th class="text-center">Total Records</th>
                            <th class="text-center">Present</th>
                            <th class="text-center">Absent</th>
                            <th class="text-center">Attendance %</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courseAttendance as $data)
                        <tr>
                            <td>
                                <strong>{{ $data['course']->title }}</strong>
                                <br><small class="text-muted">{{ $data['course']->studentCourses()->where('status', 'active')->count() }} students</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $data['total_records'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success">{{ $data['present'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger">{{ $data['absent'] }}</span>
                            </td>
                            <td class="text-center">
                                <strong class="{{ $data['attendance_percentage'] >= 75 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($data['attendance_percentage'], 2) }}%
                                </strong>
                            </td>
                            <td class="text-center">
                                @if($data['attendance_percentage'] >= 90)
                                    <span class="badge bg-success">Excellent</span>
                                @elseif($data['attendance_percentage'] >= 75)
                                    <span class="badge bg-primary">Good</span>
                                @elseif($data['attendance_percentage'] >= 60)
                                    <span class="badge bg-warning">Fair</span>
                                @else
                                    <span class="badge bg-danger">Poor</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3 d-block"></i>
                                <h5>No attendance data available</h5>
                                <p class="text-muted mb-0">There are no attendance records for your courses yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Attendance Students -->
    @if($lowAttendanceStudents->count() > 0)
    <div class="card-modern">
        <div class="card-header-modern bg-danger text-white">
            <h5 class="mb-0">
                <i class="fas fa-exclamation-triangle me-2"></i>Students with Low Attendance (Below 75%)
            </h5>
        </div>
        <div class="card-body-modern">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th class="text-center">Total Lessons</th>
                            <th class="text-center">Present</th>
                            <th class="text-center">Attendance %</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowAttendanceStudents as $data)
                        <tr>
                            <td>
                                <strong>{{ $data['student']->user->name }}</strong>
                                <br><small class="text-muted">{{ $data['student']->student_id }}</small>
                            </td>
                            <td>{{ $data['course']->title }}</td>
                            <td class="text-center">{{ $data['total_lessons'] }}</td>
                            <td class="text-center text-success"><strong>{{ $data['present_lessons'] }}</strong></td>
                            <td class="text-center">
                                <strong class="text-danger">{{ number_format($data['attendance_percentage'], 2) }}%</strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger">Needs Attention</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection



