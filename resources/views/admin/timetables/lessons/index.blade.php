@extends('layouts.admin')

@section('title', 'Scheduled Lessons - ' . $timetable->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Scheduled Lessons - {{ $timetable->name }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.show', $timetable) }}">{{ $timetable->name }}</a></li>
                        <li class="breadcrumb-item active">Lessons</li>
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
                        <h5 class="card-title mb-0">Scheduled Lessons</h5>
                        <div>
                            <a href="{{ route('admin.timetables.lessons.create', $timetable) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Schedule Lesson
                            </a>
                            <a href="{{ route('admin.timetables.lessons.bulk.create', $timetable) }}" class="btn btn-success">
                                <i class="fas fa-copy"></i> Bulk Schedule
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Pagination Controls -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <label for="per_page" class="form-label me-2 mb-0">Show:</label>
               <select class="form-select form-select-sm" id="per_page" name="per_page" style="width: auto;" onchange="updatePagination()">
                   <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                   <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                   <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                   <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                   <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>All Records</option>
               </select>
                            <span class="ms-2 text-muted">per page</span>
                        </div>
                        <div class="text-muted">
                            @if(request('per_page') == 'all')
                                Showing all {{ $lessons->total() }} entries
                            @else
                                Showing {{ $lessons->firstItem() ?? 0 }} to {{ $lessons->lastItem() ?? 0 }} of {{ $lessons->total() }} entries
                            @endif
                        </div>
                    </div>

                    @if($lessons->isEmpty())
                        <div class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-book fa-3x mb-3"></i>
                                <h5>No lessons scheduled</h5>
                                <p>Schedule lessons to populate your timetable.</p>
                                <a href="{{ route('admin.timetables.lessons.create', $timetable) }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Schedule First Lesson
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Day</th>
                                        <th>Time</th>
                                        <th>Course</th>
                                        <th>Lesson</th>
                                        <th>Teacher</th>
                                        <th>Room</th>
                                        <th>Type</th>
                                        <th>Delivery</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lessons as $lesson)
                                        <tr>
                                            <td>{{ $lesson->slot->day_of_week }}</td>
                                            <td>
                                                <strong>{{ $lesson->slot->start_time }}</strong> - {{ $lesson->slot->end_time }}
                                            </td>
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
                                                @if($lesson->delivery_mode === 'physical')
                                                    <span class="badge bg-primary">
                                                        <i class="fas fa-building"></i> Physical
                                                    </span>
                                                @elseif($lesson->delivery_mode === 'online')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-video"></i> Online
                                                    </span>
                                                @elseif($lesson->delivery_mode === 'hybrid')
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-users"></i> Hybrid
                                                    </span>
                                                @endif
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
                                                    @if($lesson->status === 'scheduled')
                                                        <form action="{{ route('admin.timetables.lessons.cancel', [$timetable, $lesson]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancel this lesson?')">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($lessons->hasPages() && request('per_page') != 'all')
        <div class="d-flex justify-content-center mt-4">
            {{ $lessons->links() }}
        </div>
    @endif

    <!-- Statistics -->
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $lessons->count() }}</h4>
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
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $lessons->where('status', 'completed')->count() }}</h4>
                            <p class="mb-0">Completed</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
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
                            <h4>{{ $lessons->where('status', 'scheduled')->count() }}</h4>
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
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $lessons->where('status', 'cancelled')->count() }}</h4>
                            <p class="mb-0">Cancelled</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


<script>
function updatePagination() {
    const perPage = document.getElementById('per_page').value;
    const url = new URL(window.location);
    url.searchParams.set('per_page', perPage);
    window.location.href = url.toString();
}
</script>
