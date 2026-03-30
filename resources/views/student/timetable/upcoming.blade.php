@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-calendar-check me-2"></i>Upcoming Classes</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.timetable.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Timetable
                </a>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-arrow-up me-2"></i>Next Classes
            </h5>
        </div>
        <div class="card-body">
            @if($upcomingClasses->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Teacher</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingClasses as $lesson)
                                <tr>
                                    <td>
                                        <strong>{{ $lesson->course->title ?? 'N/A' }}</strong>
                                    </td>
                                    <td>
                                        @if($lesson->teacher)
                                            {{ $lesson->teacher->user->name }}
                                        @else
                                            <span class="text-muted">TBA</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($lesson->actual_start_time)
                                            {{ \Carbon\Carbon::parse($lesson->actual_start_time)->format('M d, Y') }}
                                        @elseif($lesson->slot)
                                            {{ \Carbon\Carbon::parse($lesson->slot->start_time)->format('M d, Y') }}
                                        @else
                                            TBA
                                        @endif
                                    </td>
                                    <td>
                                        @if($lesson->slot)
                                            {{ $lesson->slot->start_time }} - {{ $lesson->slot->end_time }}
                                        @else
                                            TBA
                                        @endif
                                    </td>
                                    <td>
                                        @if($lesson->slot && $lesson->slot->location)
                                            <i class="fas fa-map-marker-alt me-1 text-danger"></i>{{ $lesson->slot->location }}
                                        @else
                                            <span class="text-muted">TBA</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($lesson->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($lesson->status === 'ongoing')
                                            <span class="badge bg-warning">Ongoing</span>
                                        @elseif($lesson->status === 'scheduled')
                                            <span class="badge bg-info">Scheduled</span>
                                        @elseif($lesson->status === 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No upcoming classes</h4>
                    <p class="text-muted">Check back later for new schedules.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }
</style>
@endpush
