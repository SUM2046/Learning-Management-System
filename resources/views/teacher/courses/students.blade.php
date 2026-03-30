@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header fade-in-up">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-users"></i> Course Students</h1>
                <p class="mb-0 text-muted">{{ $course->title }} - {{ $course->code ?? 'N/A' }}</p>
            </div>
            <div>
                <a href="{{ route('teacher.courses.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Courses
                </a>
            </div>
        </div>
    </div>

    <!-- Course Info Card -->
    <div class="card-modern fade-in-up mb-4">
        <div class="card-body-modern">
            <div class="row">
                <div class="col-md-8">
                    <h5>{{ $course->title }}</h5>
                    <p class="text-muted mb-2">{{ $course->description }}</p>
                    <div class="row">
                        <div class="col-sm-3">
                            <small class="text-muted d-block">Course Code</small>
                            <strong>{{ $course->code ?? 'N/A' }}</strong>
                        </div>
                        <div class="col-sm-3">
                            <small class="text-muted d-block">Type</small>
                            <strong>{{ ucfirst($course->course_type ?? 'regular') }}</strong>
                        </div>
                        <div class="col-sm-3">
                            <small class="text-muted d-block">Total Students</small>
                            <strong>{{ $students->total() }}</strong>
                        </div>
                        <div class="col-sm-3">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-md-end gap-2">
                        {{-- status / students badge --}}
                        <div class="me-md-3">
                            @if($students->total() === 0)
                                <span class="badge bg-secondary d-inline-block py-2 px-3">NO STUDENTS</span>
                            @else
                                <span class="badge bg-info text-dark d-inline-block py-2 px-3">{{ $students->total() }} Students</span>
                            @endif
                        </div>

                        {{-- action buttons (stack on xs, row on sm+) --}}
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <a href="{{ route('teacher.courses.show', $course) }}" class="btn btn-success mb-2 mb-sm-0" style="position:relative; z-index:2; display:inline-flex; align-items:center;">
                                <i class="fas fa-eye"></i>
                                <span class="d-none d-sm-inline ms-1">View</span>
                            </a>

                            <a href="{{ route('teacher.courses.students', $course) }}" class="btn btn-outline-primary mb-2 mb-sm-0" style="position:relative; z-index:1; display:inline-flex; align-items:center;">
                                <i class="fas fa-users"></i>
                                <span class="d-none d-sm-inline ms-1">Students</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Students List -->
    @if($students->count() > 0)
        <div class="card-modern fade-in-up">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="fas fa-users"></i> Enrolled Students ({{ $students->total() }})</h5>
            </div>
            <div class="card-body-modern">
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $enrollment)
                            <tr>
                                <td>
                                    <strong>{{ $enrollment->student->student_id ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $enrollment->student->user->name }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $enrollment->student->user->email }}</td>
                                <td>{{ $enrollment->created_at->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-success">{{ ucfirst($enrollment->status) }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('teacher.students.show', $enrollment->student) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ route('teacher.grades.student', ['course' => $course, 'student' => $enrollment->student]) }}" class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-chart-line"></i> Grades
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <h5>No students enrolled</h5>
            <p>This course doesn't have any active student enrollments yet.</p>
            <a href="{{ route('teacher.courses.show', $course) }}" class="btn btn-primary">
                <i class="fas fa-eye"></i> View Course Details
            </a>
        </div>
    @endif
</div>
@endsection