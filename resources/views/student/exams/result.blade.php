@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-award me-2"></i>Exam Results</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.courses.show', $exam->course_id) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Course
                </a>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="card-body">
            <h5 class="mb-3">{{ $exam->title }}</h5>
            
            @if($submission && $submission->isGraded())
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="stats-card success text-white">
                            <div class="h3 mb-0">{{ $submission->getGradeLetter() }}</div>
                            <div>Grade</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stats-card primary text-white">
                            <div class="h3 mb-0">{{ $submission->getGradePercentage() }}%</div>
                            <div>Percentage</div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <strong>Score:</strong> {{ $submission->final_grade }} / {{ $exam->max_points }} points
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="fas fa-clock me-2"></i>Your exam submission is being graded.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
