@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<h2 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2"></i>My Learning Dashboard</h2>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card h-100" style="border-left-color: #0d6efd;">
            <div class="card-body">
                <div class="text-muted small">Enrolled Courses</div>
                <div class="fs-3 fw-bold text-primary">{{ $enrollments->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100" style="border-left-color: #198754;">
            <div class="card-body">
                <div class="text-muted small">Completed</div>
                <div class="fs-3 fw-bold text-success">{{ $enrollments->where('status', 'completed')->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100" style="border-left-color: #fd7e14;">
            <div class="card-body">
                <div class="text-muted small">In Progress</div>
                <div class="fs-3 fw-bold text-warning">{{ $enrollments->where('status', 'active')->count() }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Current Enrollments -->
@if($enrollments->isNotEmpty())
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">My Courses</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Course</th><th>Instructor</th><th>Progress</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($enrollments as $enrollment)
                <tr>
                    <td><a href="{{ route('courses.show', $enrollment->course) }}" class="text-decoration-none fw-semibold">{{ $enrollment->course->title }}</a></td>
                    <td>{{ $enrollment->course->instructor->name }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:8px; max-width:120px;">
                                <div class="progress-bar bg-success" style="width:{{ $enrollment->progress }}%"></div>
                            </div>
                            <small class="text-muted">{{ $enrollment->progress }}%</small>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-{{ $enrollment->status === 'completed' ? 'success' : ($enrollment->status === 'active' ? 'primary' : 'secondary') }}">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('enrollments.update-progress', $enrollment) }}" class="d-inline-flex gap-1">
                            @csrf @method('PATCH')
                            <input type="number" name="progress" value="{{ $enrollment->progress }}" min="0" max="100" class="form-control form-control-sm" style="width:70px;">
                            <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check2"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Available Courses -->
@if($available_courses->isNotEmpty())
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Available Courses</h5>
        <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-primary">Browse All</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($available_courses as $course)
            <div class="col-md-4">
                <div class="card h-100 border">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $course->title }}</h6>
                        <p class="text-muted small mb-2">{{ Str::limit($course->description, 80) }}</p>
                        <div class="d-flex gap-1 mb-3">
                            <span class="badge bg-light text-dark">{{ ucfirst($course->level) }}</span>
                            @if($course->category)
                            <span class="badge bg-light text-dark">{{ $course->category }}</span>
                            @endif
                        </div>
                        <p class="small text-muted mb-2"><i class="bi bi-person me-1"></i>{{ $course->instructor->name }}</p>
                        <form method="POST" action="{{ route('enrollments.store') }}">
                            @csrf
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-plus-circle me-1"></i>Enroll
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
