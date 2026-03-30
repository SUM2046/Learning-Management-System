@extends('layouts.admin')

@section('title', 'Time Slots - ' . $timetable->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Time Slots - {{ $timetable->name }}</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.show', $timetable) }}">{{ $timetable->name }}</a></li>
                        <li class="breadcrumb-item active">Time Slots</li>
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
                        <h5 class="card-title mb-0">Time Slots Management</h5>
                        <div>
                            <a href="{{ route('admin.timetables.slots.create', $timetable) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Time Slot
                            </a>
                            <a href="{{ route('admin.timetables.slots.bulk.create', $timetable) }}" class="btn btn-success">
                                <i class="fas fa-copy"></i> Bulk Add
                            </a>
                            <form action="{{ route('admin.timetables.slots.generate.default', $timetable) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-info" onclick="return confirm('Generate default time slots? This will add standard slots for all working days.')">
                                    <i class="fas fa-magic"></i> Generate Default
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-filter"></i> Filters
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="{{ route('admin.timetables.slots.index', $timetable) }}" id="filter-form">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <label for="day_of_week" class="form-label">Day</label>
                                                <select class="form-select form-select-sm" id="day_of_week" name="day_of_week">
                                                    <option value="">All Days</option>
                                                    @foreach($daysOfWeek as $day)
                                                        <option value="{{ $day }}" {{ request('day_of_week') == $day ? 'selected' : '' }}>
                                                            {{ $day }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="slot_type" class="form-label">Type</label>
                                                <select class="form-select form-select-sm" id="slot_type" name="slot_type">
                                                    <option value="">All Types</option>
                                                    <option value="lesson" {{ request('slot_type') == 'lesson' ? 'selected' : '' }}>Lesson</option>
                                                    <option value="break" {{ request('slot_type') == 'break' ? 'selected' : '' }}>Break</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="start_time" class="form-label">Start Time</label>
                                                <input type="time" class="form-control form-control-sm" id="start_time" name="start_time" value="{{ request('start_time') }}">
                                            </div>
                                            <div class="col-md-2">
                                                <label for="end_time" class="form-label">End Time</label>
                                                <input type="time" class="form-control form-control-sm" id="end_time" name="end_time" value="{{ request('end_time') }}">
                                            </div>
                                            <div class="col-md-2">
                                                <label for="slot_name" class="form-label">Slot Name</label>
                                                <input type="text" class="form-control form-control-sm" id="slot_name" name="slot_name" value="{{ request('slot_name') }}" placeholder="Search by name">
                                            </div>
                                            <div class="col-md-2">
                                                <label for="lessons_status" class="form-label">Lessons</label>
                                                <select class="form-select form-select-sm" id="lessons_status" name="lessons_status">
                                                    <option value="">All</option>
                                                    <option value="with_lessons" {{ request('lessons_status') == 'with_lessons' ? 'selected' : '' }}>With Lessons</option>
                                                    <option value="without_lessons" {{ request('lessons_status') == 'without_lessons' ? 'selected' : '' }}>Without Lessons</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-filter"></i> Apply Filters
                                                </button>
                                                <a href="{{ route('admin.timetables.slots.index', $timetable) }}" class="btn btn-secondary btn-sm">
                                                    <i class="fas fa-times"></i> Clear Filters
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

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
                                Showing all {{ $slots->total() }} entries
                            @else
                                Showing {{ $slots->firstItem() ?? 0 }} to {{ $slots->lastItem() ?? 0 }} of {{ $slots->total() }} entries
                            @endif
                        </div>
                    </div>

                    @if($slots->isEmpty())
                        <div class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-clock fa-3x mb-3"></i>
                                <h5>No time slots found</h5>
                                <p>Create time slots to organize your timetable.</p>
                                <a href="{{ route('admin.timetables.slots.create', $timetable) }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add First Time Slot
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
                                        <th>Slot Name</th>
                                        <th>Duration</th>
                                        <th>Type</th>
                                        <th>Scheduled Lessons</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($slots as $slot)
                                        <tr>
                                            <td>
                                                <span class="badge bg-info">{{ $slot->day_of_week }}</span>
                                            </td>
                                            <td>
                                                <strong>{{ $slot->start_time }}</strong> - {{ $slot->end_time }}
                                            </td>
                                            <td>{{ $slot->slot_name ?? 'Unnamed Slot' }}</td>
                                            <td>{{ $slot->duration }} minutes</td>
                                            <td>
                                                @if($slot->is_break)
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-coffee"></i> Break
                                                    </span>
                                                @else
                                                    <span class="badge bg-primary">
                                                        <i class="fas fa-book"></i> Lesson
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($slot->lessons->count() > 0)
                                                    <span class="badge bg-success">{{ $slot->lessons->count() }} lesson(s)</span>
                                                    @foreach($slot->lessons as $lesson)
                                                        <div class="small text-muted">
                                                            {{ $lesson->course->title }} - {{ $lesson->teacher->user->name }}
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">No lessons scheduled</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.timetables.slots.show', [$timetable, $slot]) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.timetables.slots.edit', [$timetable, $slot]) }}" class="btn btn-sm btn-outline-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @if($slot->lessons->count() == 0)
                                                        <form action="{{ route('admin.timetables.slots.destroy', [$timetable, $slot]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this time slot?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete slot with scheduled lessons">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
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
    @if($slots->hasPages() && request('per_page') != 'all')
        <div class="d-flex justify-content-center mt-4">
            {{ $slots->links() }}
        </div>
    @endif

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
                            <h4>{{ $timetable->slots()->where('is_break', false)->count() }}</h4>
                            <p class="mb-0">Lesson Slots</p>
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
                            <h4>{{ $timetable->slots()->where('is_break', true)->count() }}</h4>
                            <p class="mb-0">Break Slots</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-coffee fa-2x"></i>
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
                            <h4>{{ $timetable->slots()->whereHas('lessons')->count() }}</h4>
                            <p class="mb-0">Scheduled Slots</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-check fa-2x"></i>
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

// Auto-submit form when filters change
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-form');
    const filterInputs = filterForm.querySelectorAll('select, input[type="text"], input[type="time"]');
    
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Add a small delay to prevent multiple rapid submissions
            setTimeout(() => {
                filterForm.submit();
            }, 300);
        });
    });
});
</script>
