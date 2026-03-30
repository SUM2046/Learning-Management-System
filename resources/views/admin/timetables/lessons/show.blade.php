@extends('layouts.admin')

@section('title', 'View Lesson')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-book"></i> Lesson Details
                    </h3>
                    <div>
                        <a href="{{ route('admin.timetables.lessons.index', $timetable) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Lessons
                        </a>
                        <a href="{{ route('admin.timetables.lessons.edit', [$timetable, $lesson]) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Lesson
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Lesson Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Course:</strong></td>
                                    <td>{{ $lesson->course->title }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Lesson:</strong></td>
                                    <td>{{ $lesson->lesson->title }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Teacher:</strong></td>
                                    <td>{{ $lesson->teacher->user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Lesson Type:</strong></td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($lesson->lesson_type) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Delivery Mode:</strong></td>
                                    <td>
                                        @if($lesson->delivery_mode === 'physical')
                                            <span class="badge bg-success">
                                                <i class="fas fa-building"></i> Physical
                                            </span>
                                        @elseif($lesson->delivery_mode === 'online')
                                            <span class="badge bg-primary">
                                                <i class="fas fa-video"></i> Online
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-exchange-alt"></i> Hybrid
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($lesson->status === 'scheduled')
                                            <span class="badge bg-info">Scheduled</span>
                                        @elseif($lesson->status === 'ongoing')
                                            <span class="badge bg-warning">Ongoing</span>
                                        @elseif($lesson->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($lesson->status === 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($lesson->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Schedule Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Day:</strong></td>
                                    <td>{{ $lesson->slot->day_of_week }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Time:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($lesson->slot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($lesson->slot->end_time)->format('H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Room:</strong></td>
                                    <td>{{ $lesson->room ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Max Students:</strong></td>
                                    <td>{{ $lesson->max_students ?? 'No limit' }}</td>
                                </tr>
                                @if($lesson->actual_start_time)
                                <tr>
                                    <td><strong>Actual Start:</strong></td>
                                    <td>{{ $lesson->actual_start_time->format('Y-m-d H:i:s') }}</td>
                                </tr>
                                @endif
                                @if($lesson->actual_end_time)
                                <tr>
                                    <td><strong>Actual End:</strong></td>
                                    <td>{{ $lesson->actual_end_time->format('Y-m-d H:i:s') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                    
                    @if($lesson->notes)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Notes</h5>
                            <div class="alert alert-info">
                                {{ $lesson->notes }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($lesson->reschedule_reason)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Reschedule Information</h5>
                            <div class="alert alert-warning">
                                <strong>Reason:</strong> {{ $lesson->reschedule_reason }}
                                @if($lesson->rescheduled_to)
                                    <br><strong>Rescheduled to:</strong> {{ $lesson->rescheduled_to->format('Y-m-d H:i:s') }}
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($lesson->attendances->count() > 0)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Attendance</h5>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lesson->attendances as $attendance)
                                        <tr>
                                            <td>{{ $attendance->student->user->name }}</td>
                                            <td>
                                                @if($attendance->status === 'present')
                                                    <span class="badge bg-success">Present</span>
                                                @elseif($attendance->status === 'absent')
                                                    <span class="badge bg-danger">Absent</span>
                                                @elseif($attendance->status === 'late')
                                                    <span class="badge bg-warning">Late</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($attendance->status) }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $attendance->attendance_date->format('Y-m-d H:i') }}</td>
                                            <td>{{ $attendance->notes ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
