@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header fade-in-up">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-book"></i> My Courses</h1>
                <p class="mb-0 text-muted">Manage and view all courses assigned to you</p>
            </div>
            <div>
                <span class="badge bg-primary fs-6">{{ $courses->count() }} Courses</span>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    @if($courses->count() > 0)
        <div class="row">
            @foreach($courses as $course)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card-modern fade-in-up">
                    <div class="card-header-modern">
                        <h5 class="mb-0">{{ $course->title }}</h5>
                        <small class="text-white-50">{{ $course->code ?? 'N/A' }}</small>
                    </div>
                    <div class="card-body-modern">
                        <p class="text-muted mb-3">{{ Str::limit($course->description, 100) }}</p>

                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted d-block">Students</small>
                                <strong>{{ $course->studentCourses->count() }}</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Type</small>
                                <strong>{{ ucfirst($course->course_type ?? 'regular') }}</strong>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-2 mt-2">
                            <div>
                                @if($course->studentCourses->count() > 0)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">No Students</span>
                                @endif
                            </div>
                            <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-md-auto">
                                <a href="{{ route('teacher.courses.show', $course) }}" class="btn btn-primary btn-sm d-flex align-items-center justify-content-center">
                                    <i class="fas fa-eye"></i>
                                    <span class="d-none d-sm-inline ms-1">View</span>
                                </a>
                                <a href="{{ route('teacher.courses.students', $course) }}" class="btn btn-outline-info btn-sm d-flex align-items-center justify-content-center">
                                    <i class="fas fa-users"></i>
                                    <span class="d-none d-sm-inline ms-1">Students</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $courses->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-book"></i>
            <h5>No courses assigned</h5>
            <p>You haven't been assigned any courses yet. Contact your administrator for course assignments.</p>
        </div>
    @endif
</div>
@endsection