@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Lesson History</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('teacher.timetables.index') }}">Timetables</a></li>
                        @if(isset($timetable))
                            <li class="breadcrumb-item"><a href="{{ route('teacher.timetables.show', $timetable) }}">{{ $timetable->name }}</a></li>
                        @endif
                        <li class="breadcrumb-item active">Lesson History</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Lesson History (Last 30 Days)</h5>
                        <div>
                            @if(isset($timetable))
                                <a href="{{ route('teacher.timetables.show', $timetable) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Timetable
                                </a>
                            @else
                                <a href="{{ route('teacher.timetables.index') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Timetables
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($lessons->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Lesson</th>
                                        <th>Course</th>
                                        <th>Type</th>
                                        <th>Room</th>
                                        <th>Status</th>
                                        <th>Duration</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lessons as $lesson)
                                        <tr>
                                            <td>{{ $lesson->created_at->format('M d, Y') }}</td>
                                            <td>{{ $lesson->slot->start_time ?? 'N/A' }}</td>
                                            <td>{{ $lesson->lesson->title ?? 'N/A' }}</td>
                                            <td>{{ $lesson->course->title ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $lesson->lesson_type === 'lecture' ? 'primary' : 'secondary' }}">
                                                    {{ ucfirst($lesson->lesson_type) }}
                                                </span>
                                            </td>
                                            <td>{{ $lesson->room ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $lesson->status === 'completed' ? 'success' : 'danger' }}">
                                                    {{ ucfirst($lesson->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($lesson->actual_start_time && $lesson->actual_end_time)
                                                    {{ $lesson->actual_start_time->diffInMinutes($lesson->actual_end_time) }} min
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('teacher.timetable-lessons.show', $lesson) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <h5>No lesson history</h5>
                            <p class="text-muted">You don't have any completed or cancelled lessons in the last 30 days for this timetable.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

