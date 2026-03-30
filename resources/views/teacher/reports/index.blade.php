@extends('layouts.teacher')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-chart-line me-3"></i>My Reports Dashboard</h1>
                <p class="text-muted mb-0">Comprehensive overview of your teaching activities</p>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-2">
            <div class="stats-card primary">
                <div class="stats-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3 class="mb-1">{{ $stats['total_courses'] }}</h3>
                <p class="text-muted mb-0">Courses</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stats-card success">
                <div class="stats-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h3 class="mb-1">{{ $stats['total_students'] }}</h3>
                <p class="text-muted mb-0">Students</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stats-card info">
                <div class="stats-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3 class="mb-1">{{ $stats['total_assignments'] }}</h3>
                <p class="text-muted mb-0">Assignments</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stats-card warning">
                <div class="stats-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="mb-1">{{ $stats['total_exams'] }}</h3>
                <p class="text-muted mb-0">Exams</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stats-card success">
                <div class="stats-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="mb-1">{{ $stats['pending_submissions'] }}</h3>
                <p class="text-muted mb-0">Pending</p>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stats-card primary">
                <div class="stats-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="mb-1">{{ $stats['completed_lessons'] }}</h3>
                <p class="text-muted mb-0">Lessons</p>
            </div>
        </div>
    </div>

    <!-- Course Performance Summary -->
    <div class="card-modern mb-4">
        <div class="card-header-modern">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Course Performance Summary</h5>
        </div>
        <div class="card-body-modern">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th class="text-center">Students</th>
                            <th class="text-center">Assignments</th>
                            <th class="text-center">Average Grade</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coursePerformance as $data)
                        <tr>
                            <td>
                                <strong>{{ $data['course']->title }}</strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $data['enrollment_count'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $data['assignment_count'] }}</span>
                            </td>
                            <td class="text-center">
                                @if($data['average_grade'])
                                    <strong class="{{ $data['average_grade'] >= 70 ? 'text-success' : ($data['average_grade'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($data['average_grade'], 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('teacher.reports.course-performance', $data['course']->id) }}" class="btn btn-sm btn-primary-modern">
                                    <i class="fas fa-eye me-1"></i>Details
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                <h5>No courses found</h5>
                                <p class="mb-0">You don't have any courses assigned yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Report Categories -->
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card-modern">
                <div class="card-body-modern text-center">
                    <div class="stats-icon bg-primary text-white mx-auto mb-3">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h5 class="card-title mb-2">Attendance Reports</h5>
                    <p class="text-muted small mb-4">Monitor student attendance in your courses</p>
                    <a href="{{ route('teacher.reports.attendance') }}" class="btn btn-primary-modern btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card-modern">
                <div class="card-body-modern text-center">
                    <div class="stats-icon bg-success text-white mx-auto mb-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5 class="card-title mb-2">Grade Reports</h5>
                    <p class="text-muted small mb-4">Track student performance and grades</p>
                    <a href="{{ route('teacher.reports.grades') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card-modern">
                <div class="card-body-modern text-center">
                    <div class="stats-icon bg-info text-white mx-auto mb-3">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h5 class="card-title mb-2">Assignment Reports</h5>
                    <p class="text-muted small mb-4">View assignment submission statistics</p>
                    <a href="{{ route('teacher.reports.assignments') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card-modern">
                <div class="card-body-modern text-center">
                    <div class="stats-icon bg-warning text-white mx-auto mb-3">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h5 class="card-title mb-2">Exam Reports</h5>
                    <p class="text-muted small mb-4">Analyze exam results and performance</p>
                    <a href="{{ route('teacher.reports.exams') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection



