@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-clipboard-check me-2"></i>Exam Details</h1>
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
            <p class="text-muted">{{ $exam->description }}</p>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Course:</strong> {{ $exam->course->title }}</p>
                    <p><strong>Max Points:</strong> {{ $exam->max_points }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Start Time:</strong> {{ \Carbon\Carbon::parse($exam->start_time)->format('M d, Y H:i') }}</p>
                    <p><strong>End Time:</strong> {{ \Carbon\Carbon::parse($exam->end_time)->format('M d, Y H:i') }}</p>
                </div>
            </div>

            @if($timeStatus === 'available')
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>The exam is now available. You can start taking it.
                </div>
                <a href="#" class="btn btn-success">
                    <i class="fas fa-play me-2"></i>Start Exam
                </a>
            @elseif($timeStatus === 'submitted')
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>You have already submitted this exam.
                </div>
                <a href="{{ route('student.exams.result', $exam->id) }}" class="btn btn-primary">
                    <i class="fas fa-eye me-2"></i>View Results
                </a>
            @elseif($timeStatus === 'not_started')
                <div class="alert alert-warning">
                    <i class="fas fa-clock me-2"></i>The exam has not started yet.
                </div>
            @elseif($timeStatus === 'ended')
                <div class="alert alert-danger">
                    <i class="fas fa-times-circle me-2"></i>The exam submission deadline has passed.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
