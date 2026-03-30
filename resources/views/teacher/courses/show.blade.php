@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>
                    <i class="fas fa-book"></i>{{ $course->title }}
                </h1>
                <p class="text-muted mb-0">{{ $course->code ?? 'N/A' }} - {{ $course->description ?? 'Course Details' }}</p>
            </div>
            <div>
                <a href="{{ route('teacher.courses.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Courses
                </a>
            </div>
        </div>
    </div>

    <!-- Course Overview -->
    <div class="row mb-4">
        <!-- Course Information -->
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
                            <label class="form-label fw-bold">COURSE TYPE</label>
                            <div class="form-control-plaintext">{{ ucfirst($course->course_type ?? 'Regular') }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">CREDITS</label>
                            <div class="form-control-plaintext">{{ $course->credits ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold">DESCRIPTION</label>
                            <div class="form-control-plaintext">{{ $course->description ?? 'No description provided' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">CREATED DATE</label>
                            <div class="form-control-plaintext">{{ $course->created_at->format('M d, Y') }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">LAST UPDATED</label>
                            <div class="form-control-plaintext">{{ $course->updated_at->format('M d, Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Statistics -->
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Course Statistics
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="stats-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4 class="mb-1">{{ $course->studentCourses->count() }}</h4>
                            <small class="text-muted">Students</small>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stats-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <h4 class="mb-1">{{ $course->assignments->count() }}</h4>
                            <small class="text-muted">Assignments</small>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stats-icon bg-info text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                <i class="fas fa-play-circle"></i>
                            </div>
                            <h4 class="mb-1">{{ $course->lessons->count() }}</h4>
                            <small class="text-muted">Lessons</small>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stats-icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h4 class="mb-1">{{ $course->exams->count() }}</h4>
                            <small class="text-muted">Exams</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content Tabs -->
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <ul class="nav nav-tabs card-header-tabs" id="courseTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="students-tab" data-bs-toggle="tab" data-bs-target="#students" type="button" role="tab">
                                <i class="fas fa-users me-2"></i>Students ({{ $course->studentCourses->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">
                                <i class="fas fa-tasks me-2"></i>Assignments ({{ $course->assignments->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="lessons-tab" data-bs-toggle="tab" data-bs-target="#lessons" type="button" role="tab">
                                <i class="fas fa-play-circle me-2"></i>Lessons ({{ $course->lessons->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="exams-tab" data-bs-toggle="tab" data-bs-target="#exams" type="button" role="tab">
                                <i class="fas fa-clipboard-check me-2"></i>Exams ({{ $course->exams->count() }})
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body-modern">
                    <div class="tab-content" id="courseTabsContent">
                        <!-- Students Tab -->
                        <div class="tab-pane fade show active" id="students" role="tabpanel">
                            @if($course->studentCourses->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-modern">
                                        <thead>
                                            <tr>
                                                <th>Student Name</th>
                                                <th>Email</th>
                                                <th>Student ID</th>
                                                <th>Enrollment Date</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($course->studentCourses as $studentCourse)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                            <span class="text-white fw-bold small">{{ substr($studentCourse->student->user->name, 0, 2) }}</span>
                                                        </div>
                                                        {{ $studentCourse->student->user->name }}
                                                    </div>
                                                </td>
                                                <td>{{ $studentCourse->student->user->email }}</td>
                                                <td>{{ $studentCourse->student->student_id ?? 'N/A' }}</td>
                                                <td>{{ $studentCourse->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $studentCourse->status === 'active' ? 'success' : 'secondary' }}">
                                                        {{ ucfirst($studentCourse->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('teacher.grades.course', $course) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-chart-line"></i> Grades
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-users"></i>
                                    <h5>No students enrolled</h5>
                                    <p>No students have been enrolled in this course yet.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Assignments Tab -->
                        <div class="tab-pane fade" id="assignments" role="tabpanel">
                            @if($course->assignments->count() > 0)
                                <div class="row">
                                    @foreach($course->assignments as $assignment)
                                    <div class="col-md-6 mb-3">
                                        <div class="card border">
                                            <div class="card-body">
                                                <h6 class="card-title">{{ $assignment->title }}</h6>
                                                <p class="card-text text-muted small">{{ Str::limit($assignment->description, 100) }}</p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        Due: {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') : 'No due date' }}
                                                    </small>
                                                    <div>
                                                        <a href="{{ route('teacher.assignments.show', $assignment) }}" class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-tasks"></i>
                                    <h5>No assignments created</h5>
                                    <p>No assignments have been created for this course yet.</p>
                                    <a href="{{ route('teacher.assignments.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create Assignment
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Lessons Tab -->
                        <div class="tab-pane fade" id="lessons" role="tabpanel">
                            @if($course->lessons->count() > 0)
                                <div class="row">
                                    @foreach($course->lessons as $lesson)
                                    <div class="col-md-6 mb-3">
                                        <div class="card border">
                                            <div class="card-body">
                                                <h6 class="card-title">{{ $lesson->title }}</h6>
                                                <p class="card-text text-muted small">{{ Str::limit($lesson->description, 100) }}</p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        Duration: {{ $lesson->duration ?? 'Not specified' }} minutes
                                                    </small>
                                                    <div>
                                                        <a href="{{ route('teacher.lessons.show', $lesson) }}" class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-play-circle"></i>
                                    <h5>No lessons created</h5>
                                    <p>No lessons have been created for this course yet.</p>
                                    <a href="{{ route('teacher.lessons.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create Lesson
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Exams Tab -->
                        <div class="tab-pane fade" id="exams" role="tabpanel">
                            @if($course->exams->count() > 0)
                                <div class="row">
                                    @foreach($course->exams as $exam)
                                    <div class="col-md-6 mb-3">
                                        <div class="card border">
                                            <div class="card-body">
                                                <h6 class="card-title">{{ $exam->title }}</h6>
                                                <p class="card-text text-muted small">{{ Str::limit($exam->description, 100) }}</p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <small class="text-muted">
                                                        Date: {{ $exam->start_time ? \Carbon\Carbon::parse($exam->start_time)->format('M d, Y') : 'Not scheduled' }}
                                                    </small>
                                                    <div>
                                                        <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-outline-primary btn-sm">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-state">
                                    <i class="fas fa-clipboard-check"></i>
                                    <h5>No exams created</h5>
                                    <p>No exams have been created for this course yet.</p>
                                    <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create Exam
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('teacher.courses.students', $course) }}" class="btn btn-primary w-100">
                                <i class="fas fa-users"></i><br>
                                View All Students
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('teacher.assignments.create') }}" class="btn btn-success w-100">
                                <i class="fas fa-plus"></i><br>
                                Create Assignment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('teacher.lessons.create') }}" class="btn btn-info w-100">
                                <i class="fas fa-play-circle"></i><br>
                                Create Lesson
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('teacher.grades.course', $course) }}" class="btn btn-warning w-100">
                                <i class="fas fa-chart-line"></i><br>
                                View Grades
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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

    .nav-tabs .nav-link {
        border: none;
        color: #6b7280;
        font-weight: 500;
        padding: 12px 20px;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link:hover {
        border: none;
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
    }

    .nav-tabs .nav-link.active {
        border: none;
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
        border-bottom: 3px solid #10b981;
    }

    .card-header-tabs {
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 0;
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
</style>
@endsection
