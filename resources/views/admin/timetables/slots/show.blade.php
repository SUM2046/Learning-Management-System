@extends('layouts.admin')

@section('title', 'Time Slot Details - ' . $slot->slot_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">{{ $slot->slot_name ?? 'Time Slot Details' }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.show', $timetable) }}">{{ $timetable->name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.slots.index', $timetable) }}">Time Slots</a></li>
                        <li class="breadcrumb-item active">{{ $slot->slot_name ?? 'Slot Details' }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Slot Information -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Time Slot Information</h5>
                        <div>
                            <a href="{{ route('admin.timetables.slots.edit', [$timetable, $slot]) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Slot Name:</strong></td>
                                    <td>{{ $slot->slot_name ?? 'Unnamed Slot' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Day:</strong></td>
                                    <td>{{ $slot->day_of_week }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Time:</strong></td>
                                    <td>{{ $slot->start_time }} - {{ $slot->end_time }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td>{{ $slot->duration }} minutes</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>
                                        @if($slot->is_break)
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-coffee"></i> Break Period
                                            </span>
                                        @else
                                            <span class="badge bg-primary">
                                                <i class="fas fa-book"></i> Lesson Slot
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Order:</strong></td>
                                    <td>{{ $slot->slot_order }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Scheduled Lessons:</strong></td>
                                    <td>{{ $slot->lessons->count() }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $slot->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    @if($slot->notes)
                        <div class="mt-3">
                            <strong>Notes:</strong>
                            <p class="mt-1">{{ $slot->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Scheduled Lessons -->
    @if($slot->lessons->isNotEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Scheduled Lessons</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Course</th>
                                        <th>Lesson</th>
                                        <th>Teacher</th>
                                        <th>Room</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($slot->lessons as $lesson)
                                        <tr>
                                            <td>
                                                <strong>{{ $lesson->course->title }}</strong>
                                            </td>
                                            <td>{{ $lesson->lesson->title }}</td>
                                            <td>{{ $lesson->teacher->user->name }}</td>
                                            <td>{{ $lesson->room ?? 'TBD' }}</td>
                                            <td>
                                                <span class="badge bg-info">{{ ucfirst($lesson->lesson_type) }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $lesson->status === 'scheduled' ? 'primary' : ($lesson->status === 'ongoing' ? 'warning' : ($lesson->status === 'completed' ? 'success' : 'danger')) }}">
                                                    {{ ucfirst($lesson->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.timetables.lessons.show', [$timetable, $lesson]) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.timetables.lessons.edit', [$timetable, $lesson]) }}" class="btn btn-sm btn-outline-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-book fa-3x mb-3"></i>
                            <h5>No lessons scheduled</h5>
                            <p>This time slot is available for scheduling lessons.</p>
                            <a href="{{ route('admin.timetables.lessons.create', $timetable) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Schedule Lesson
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics -->
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $slot->lessons->count() }}</h4>
                            <p class="mb-0">Total Lessons</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-book fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $slot->lessons->where('status', 'completed')->count() }}</h4>
                            <p class="mb-0">Completed</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $slot->lessons->where('status', 'scheduled')->count() }}</h4>
                            <p class="mb-0">Scheduled</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
