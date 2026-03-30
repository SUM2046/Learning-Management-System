@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-tasks me-2"></i>My Assignments</h1>
    </div>

    <div class="row">
        @forelse($assignments as $assignmentData)
            @php
                $assignment = $assignmentData['assignment'];
                $submission = $assignmentData['submission'];
                $isSubmitted = $assignmentData['is_submitted'];
                $isGraded = $assignmentData['is_graded'];
                $isLate = $assignmentData['is_late'];
                $isOverdue = $assignmentData['is_overdue'];
                $daysRemaining = $assignmentData['days_remaining'];
                $daysOverdue = $assignmentData['days_overdue'];
            @endphp
            <div class="col-md-6 mb-4">
                <div class="content-card">
                    <div class="card-body">
                        <h5 class="mb-2">{{ $assignment->title }}</h5>
                        <p class="text-muted mb-3">{{ $assignment->course->title }}</p>
                        
                        <div class="mb-3">
                            <div class="mb-2">
                                <i class="fas fa-calendar me-2"></i>
                                <strong>Due:</strong> 
                                <span class="{{ $isOverdue ? 'text-danger' : '' }}">
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y H:i') }}
                                </span>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-star me-2"></i>
                                <strong>Points:</strong> {{ $assignment->max_points ?? 'N/A' }} points
                            </div>
                            <div>
                                @if($isOverdue)
                                    <span class="badge bg-danger">Overdue ({{ $daysOverdue }} day{{ $daysOverdue != 1 ? 's' : '' }})</span>
                                @elseif($daysRemaining == 0)
                                    <span class="badge bg-warning">Due Today</span>
                                @elseif($daysRemaining == 1)
                                    <span class="badge bg-warning">Due Tomorrow</span>
                                @elseif($daysRemaining > 0)
                                    <span class="badge bg-info">+{{ $daysRemaining }} day{{ $daysRemaining != 1 ? 's' : '' }} remaining</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            @if($isGraded)
                                <span class="badge bg-success">Graded</span>
                                @if($submission)
                                    <span class="text-success">{{ $submission->final_grade }} / {{ $assignment->max_points }}</span>
                                @endif
                            @elseif($isLate)
                                <span class="badge bg-warning">Submitted Late</span>
                            @elseif($isSubmitted)
                                <span class="badge bg-info">Submitted</span>
                            @else
                                <span class="badge bg-secondary">Not Submitted</span>
                            @endif
                        </div>

                        <a href="{{ route('student.assignments.show', $assignment->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye me-1"></i>View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="content-card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No assignments available yet.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
