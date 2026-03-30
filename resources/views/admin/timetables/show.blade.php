@extends('layouts.admin')

@section('title', 'Timetable Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">{{ $timetable->name }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item active">{{ $timetable->name }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Timetable Info -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Timetable Information</h5>
                        <div>
                            <a href="{{ route('admin.timetables.edit', $timetable) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            @if($timetable->status === 'draft')
                                <form action="{{ route('admin.timetables.activate', $timetable) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Activate this timetable?')">
                                        <i class="fas fa-play"></i> Activate
                                    </button>
                                </form>
                            @elseif($timetable->status === 'active')
                                <form action="{{ route('admin.timetables.archive', $timetable) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary" onclick="return confirm('Archive this timetable?')">
                                        <i class="fas fa-archive"></i> Archive
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $timetable->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Batch:</strong></td>
                                    <td>{{ $timetable->batch->batch_id }} - {{ $timetable->batch->degree->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Semester:</strong></td>
                                    <td>{{ $timetable->semester->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Degree:</strong></td>
                                    <td>{{ $timetable->degree->name }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Duration:</strong></td>
                                    <td>{{ $timetable->start_date->format('M d, Y') }} - {{ $timetable->end_date->format('M d, Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $timetable->status === 'active' ? 'success' : ($timetable->status === 'draft' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($timetable->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>
                                        @if($timetable->lecture_type === 'physical')
                                            <span class="badge bg-primary">
                                                <i class="fas fa-building"></i> Physical (In-Person)
                                            </span>
                                        @elseif($timetable->lecture_type === 'online')
                                            <span class="badge bg-success">
                                                <i class="fas fa-video"></i> Online (Virtual)
                                            </span>
                                        @elseif($timetable->lecture_type === 'hybrid')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-users"></i> Hybrid (Mixed)
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Template:</strong></td>
                                    <td>
                                        @if($timetable->is_template)
                                            <span class="badge bg-info">Template</span>
                                        @else
                                            <span class="badge bg-secondary">Regular</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Created By:</strong></td>
                                    <td>{{ $timetable->creator->name }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    @if($timetable->description)
                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p class="mt-1">{{ $timetable->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Timetable Schedule -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Weekly Schedule</h5>
                        <div>
                            <a href="{{ route('admin.timetables.slots.index', $timetable) }}" class="btn btn-primary">
                                <i class="fas fa-clock"></i> Manage Time Slots
                            </a>
                            <a href="{{ route('admin.timetables.lessons.index', $timetable) }}" class="btn btn-success">
                                <i class="fas fa-book"></i> Manage Lessons
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 120px;">Time</th>
                                    @foreach($daysOfWeek as $day)
                                        <th class="text-center">{{ $day }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $allSlots = $timetable->slots()->orderBy('start_time')->get()->groupBy('start_time');
                                @endphp
                                @foreach($allSlots as $time => $slots)
                                    <tr>
                                        <td class="fw-bold">{{ $time }}</td>
                                        @foreach($daysOfWeek as $day)
                                            <td class="text-center">
                                                @php
                                                    $daySlot = $slots->where('day_of_week', $day)->first();
                                                @endphp
                                                @if($daySlot)
                                                    @if($daySlot->is_break)
                                                        <span class="badge bg-secondary">{{ $daySlot->slot_name }}</span>
                                                    @else
                                                        @php
                                                            $lesson = $daySlot->lessons->first();
                                                        @endphp
                                                        @if($lesson)
                                                            <div class="lesson-card p-2 border rounded">
                                                                <div class="fw-bold text-primary">{{ $lesson->course->title }}</div>
                                                                <div class="small text-muted">{{ $lesson->lesson->title }}</div>
                                                                <div class="small">
                                                                    <i class="fas fa-user"></i> {{ $lesson->teacher->user->name }}
                                                                </div>
                                                                @if($lesson->room)
                                                                    <div class="small">
                                                                        <i class="fas fa-door-open"></i> {{ $lesson->room }}
                                                                    </div>
                                                                @endif
                                                                <div class="small">
                                                                    <span class="badge bg-{{ $lesson->status === 'scheduled' ? 'primary' : ($lesson->status === 'ongoing' ? 'warning' : ($lesson->status === 'completed' ? 'success' : 'danger')) }}">
                                                                        {{ ucfirst($lesson->status) }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">{{ $daySlot->slot_name }}</span>
                                                        @endif
                                                    @endif
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $timetable->slots()->count() }}</h4>
                            <p class="mb-0">Total Slots</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $timetable->lessons()->count() }}</h4>
                            <p class="mb-0">Total Lessons</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-book fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $timetable->lessons()->where('status', 'scheduled')->count() }}</h4>
                            <p class="mb-0">Scheduled</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $timetable->lessons()->where('status', 'completed')->count() }}</h4>
                            <p class="mb-0">Completed</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.lesson-card {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
}

.lesson-card:hover {
    background-color: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>
@endsection
