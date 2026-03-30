@extends('layouts.app')

@section('title', 'Instructor Dashboard')

@section('content')
<h2 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2"></i>Instructor Dashboard</h2>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card h-100" style="border-left-color: #0d6efd;">
            <div class="card-body">
                <div class="text-muted small">My Courses</div>
                <div class="fs-3 fw-bold text-primary">{{ $my_courses->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100" style="border-left-color: #198754;">
            <div class="card-body">
                <div class="text-muted small">Total Students</div>
                <div class="fs-3 fw-bold text-success">{{ $total_students }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100" style="border-left-color: #fd7e14;">
            <div class="card-body">
                <div class="text-muted small">Published Courses</div>
                <div class="fs-3 fw-bold text-warning">{{ $my_courses->where('status', 'published')->count() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">My Courses</h5>
        <a href="{{ route('courses.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus me-1"></i>New Course
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Title</th><th>Category</th><th>Level</th><th>Enrollments</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($my_courses as $course)
                <tr>
                    <td><a href="{{ route('courses.show', $course) }}" class="text-decoration-none fw-semibold">{{ $course->title }}</a></td>
                    <td>{{ $course->category ?? '–' }}</td>
                    <td><span class="badge bg-light text-dark">{{ ucfirst($course->level) }}</span></td>
                    <td><span class="badge bg-info text-dark">{{ $course->enrollments_count }}</span></td>
                    <td>
                        <span class="badge bg-{{ $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'secondary' : 'warning') }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No courses yet. <a href="{{ route('courses.create') }}">Create your first course</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
