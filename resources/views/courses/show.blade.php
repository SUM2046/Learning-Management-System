@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="mb-3">
    <a href="{{ route('courses.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left me-1"></i>Back to Courses
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex gap-2 mb-3">
                    <span class="badge bg-{{ $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'secondary' : 'warning') }}">{{ ucfirst($course->status) }}</span>
                    <span class="badge bg-light text-dark border">{{ ucfirst($course->level) }}</span>
                    @if($course->category)
                    <span class="badge bg-light text-dark border">{{ $course->category }}</span>
                    @endif
                </div>
                <h2 class="fw-bold">{{ $course->title }}</h2>
                <p class="text-muted"><i class="bi bi-person-circle me-1"></i>By <strong>{{ $course->instructor->name }}</strong></p>
                <hr>
                <p class="lead">{{ $course->description }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Course Info</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="bi bi-people me-2 text-muted"></i>{{ $course->enrollments->count() }} students enrolled</li>
                    <li class="mb-2"><i class="bi bi-bar-chart me-2 text-muted"></i>Level: {{ ucfirst($course->level) }}</li>
                    @if($course->category)
                    <li class="mb-2"><i class="bi bi-tag me-2 text-muted"></i>{{ $course->category }}</li>
                    @endif
                    <li class="mb-2"><i class="bi bi-calendar me-2 text-muted"></i>Created {{ $course->created_at->format('M d, Y') }}</li>
                </ul>
            </div>
        </div>

        @auth
        @if(auth()->user()->isStudent())
            @if($isEnrolled)
                <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i>You are enrolled in this course.</div>
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-primary w-100">View My Progress</a>
            @elseif($course->status === 'published')
                <form method="POST" action="{{ route('enrollments.store') }}">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-plus-circle me-2"></i>Enroll Now
                    </button>
                </form>
            @else
                <div class="alert alert-warning">This course is not currently open for enrollment.</div>
            @endif
        @endif

        @if(auth()->user()->isAdmin() || $course->instructor_id === auth()->id())
        <div class="d-flex gap-2 mt-2">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-outline-secondary flex-grow-1">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Delete this course?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
        </div>
        @endif
        @endauth
    </div>
</div>
@endsection
