@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-book me-2"></i>Courses</h2>
    @if(auth()->user()->isAdmin() || auth()->user()->isInstructor())
    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus me-1"></i>Add Course
    </a>
    @endif
</div>

<div class="row g-4">
    @forelse($courses as $course)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="badge bg-{{ $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'secondary' : 'warning') }}">{{ ucfirst($course->status) }}</span>
                    <span class="badge bg-light text-dark">{{ ucfirst($course->level) }}</span>
                </div>
                <h5 class="card-title fw-bold">
                    <a href="{{ route('courses.show', $course) }}" class="text-decoration-none text-dark">{{ $course->title }}</a>
                </h5>
                <p class="card-text text-muted small">{{ Str::limit($course->description, 100) }}</p>
                <div class="d-flex align-items-center gap-2 mt-auto">
                    <i class="bi bi-person text-muted"></i>
                    <small class="text-muted">{{ $course->instructor->name }}</small>
                    @if(isset($course->enrollments_count))
                    <span class="ms-auto badge bg-light text-dark"><i class="bi bi-people me-1"></i>{{ $course->enrollments_count }}</span>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-white border-top-0 d-flex gap-2">
                <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-primary btn-sm flex-grow-1">View</a>
                @if(auth()->user()->isAdmin() || $course->instructor_id === auth()->id())
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Delete this course?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-book text-muted" style="font-size:3rem;"></i>
                <p class="text-muted mt-2">No courses found.</p>
                @if(auth()->user()->isInstructor() || auth()->user()->isAdmin())
                <a href="{{ route('courses.create') }}" class="btn btn-primary">Create First Course</a>
                @endif
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($courses->hasPages())
<div class="mt-4 d-flex justify-content-center">
    {{ $courses->links() }}
</div>
@endif
@endsection
