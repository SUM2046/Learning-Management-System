@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-graduation-cap me-2"></i>Course Grades</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.grades.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Grades
                </a>
            </div>
        </div>
    </div>

    <!-- Course Info -->
    <div class="content-card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h3>{{ $course->title }}</h3>
                    <p class="text-muted mb-0">{{ $course->code }}</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="stats-card {{ $courseGrade['grade_color'] }} text-white">
                        <div class="h2 mb-0">{{ $courseGrade['overall_letter'] }}</div>
                        <div class="small">Grade</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grade Summary -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <h4 class="text-success">{{ number_format($courseGrade['assignment_marks'], 1) }}</h4>
                    <p class="text-muted mb-0">Assignment Marks (40%)</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <h4 class="text-info">{{ number_format($courseGrade['exam_marks'], 1) }}</h4>
                    <p class="text-muted mb-0">Exam Marks (60%)</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <h4 class="text-primary">{{ number_format($courseGrade['overall_gpa'], 2) }}</h4>
                    <p class="text-muted mb-0">GPA</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Assignments -->
    <div class="content-card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-tasks me-2"></i>Assignments</h5>
        </div>
        <div class="card-body">
            @if($assignments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Assignment</th>
                                <th>Due Date</th>
                                <th>Marks</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assignments as $assignment)
                                @php
                                    $submission = $assignmentSubmissions->get($assignment->id);
                                @endphp
                                <tr>
                                    <td>{{ $assignment->title }}</td>
                                    <td>{{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}</td>
                                    <td>
                                        @if($submission && $submission->isGraded())
                                            <strong>{{ $submission->final_grade }}</strong> / {{ $assignment->max_points }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($submission && $submission->isGraded())
                                            <span class="badge bg-success">{{ $submission->getGradeLetter() }}</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No assignments available.</p>
            @endif
        </div>
    </div>

    <!-- Exams -->
    <div class="content-card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-clipboard-check me-2"></i>Exams</h5>
        </div>
        <div class="card-body">
            @if($exams->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Exam</th>
                                <th>Date</th>
                                <th>Marks</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($exams as $exam)
                                @php
                                    $submission = $examSubmissions->get($exam->id);
                                @endphp
                                <tr>
                                    <td>{{ $exam->title }}</td>
                                    <td>{{ \Carbon\Carbon::parse($exam->start_time)->format('M d, Y') }}</td>
                                    <td>
                                        @if($submission && $submission->isGraded())
                                            <strong>{{ $submission->final_grade }}</strong> / {{ $exam->max_points }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($submission && $submission->isGraded())
                                            <span class="badge bg-success">{{ $submission->getGradeLetter() }}</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No exams available.</p>
            @endif
        </div>
    </div>
</div>
@endsection
