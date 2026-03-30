@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-clipboard-check me-2"></i>My Exams</h1>
    </div>

    <div class="row">
        @forelse($exams as $examData)
            @php
                $exam = $examData['exam'];
                $submission = $examData['submission'];
                $isSubmitted = $examData['is_submitted'];
                $isGraded = $examData['is_graded'];
                $canTake = $examData['can_take'];
            @endphp
            <div class="col-md-6 mb-4">
                <div class="content-card">
                    <div class="card-body">
                        <h5 class="mb-2">{{ $exam->title }}</h5>
                        <p class="text-muted mb-3">{{ $exam->course->title }}</p>
                        
                        <div class="mb-3">
                            <div class="mb-2">
                                <i class="fas fa-calendar me-2"></i>
                                <strong>Date:</strong> {{ \Carbon\Carbon::parse($exam->start_time)->format('M d, Y H:i') }}
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-clock me-2"></i>
                                <strong>Duration:</strong> {{ $exam->duration ?? 'N/A' }} minutes
                            </div>
                            <div>
                                <i class="fas fa-star me-2"></i>
                                <strong>Points:</strong> {{ $exam->max_points }} points
                            </div>
                        </div>

                        <div class="mb-3">
                            @if($isGraded)
                                <span class="badge bg-success">Graded</span>
                                <a href="{{ route('student.exams.result', $exam->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i>View Result
                                </a>
                            @elseif($isSubmitted)
                                <span class="badge bg-info">Submitted</span>
                            @elseif($canTake)
                                <span class="badge bg-warning">Available</span>
                                <a href="{{ route('student.exams.show', $exam->id) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-play me-1"></i>Take Exam
                                </a>
                            @else
                                <span class="badge bg-secondary">Not Available</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="content-card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-clipboard-check fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No exams available yet.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
