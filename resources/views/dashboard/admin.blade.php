@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h2 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</h2>

<!-- Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color: #0d6efd;">
            <div class="card-body">
                <div class="text-muted small">Total Students</div>
                <div class="fs-3 fw-bold text-primary">{{ $stats['total_students'] }}</div>
                <i class="bi bi-people-fill text-primary opacity-25" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color: #198754;">
            <div class="card-body">
                <div class="text-muted small">Instructors</div>
                <div class="fs-3 fw-bold text-success">{{ $stats['total_instructors'] }}</div>
                <i class="bi bi-person-video3 text-success opacity-25" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color: #fd7e14;">
            <div class="card-body">
                <div class="text-muted small">Total Courses</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['total_courses'] }}</div>
                <i class="bi bi-book-fill text-warning opacity-25" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color: #0dcaf0;">
            <div class="card-body">
                <div class="text-muted small">Published</div>
                <div class="fs-3 fw-bold text-info">{{ $stats['published_courses'] }}</div>
                <i class="bi bi-check-circle-fill text-info opacity-25" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color: #6f42c1;">
            <div class="card-body">
                <div class="text-muted small">Enrollments</div>
                <div class="fs-3 fw-bold" style="color:#6f42c1;">{{ $stats['total_enrollments'] }}</div>
                <i class="bi bi-journal-check opacity-25" style="font-size:2rem; color:#6f42c1;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card h-100" style="border-left-color: #dc3545;">
            <div class="card-body">
                <div class="text-muted small">Active</div>
                <div class="fs-3 fw-bold text-danger">{{ $stats['active_enrollments'] }}</div>
                <i class="bi bi-activity text-danger opacity-25" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Courses -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Courses</h5>
                <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Title</th><th>Instructor</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recent_courses as $course)
                        <tr>
                            <td><a href="{{ route('courses.show', $course) }}" class="text-decoration-none">{{ $course->title }}</a></td>
                            <td>{{ $course->instructor->name }}</td>
                            <td>
                                <span class="badge bg-{{ $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'secondary' : 'warning') }}">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No courses yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Enrollments -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Enrollments</h5>
                <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Student</th><th>Course</th><th>Progress</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recent_enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->user->name }}</td>
                            <td>{{ $enrollment->course->title }}</td>
                            <td>
                                <div class="progress" style="height:6px; width:80px;">
                                    <div class="progress-bar bg-success" style="width:{{ $enrollment->progress }}%"></div>
                                </div>
                                <small class="text-muted">{{ $enrollment->progress }}%</small>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No enrollments yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
