@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">My Timetables</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Timetables</li>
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
                        <h5 class="card-title mb-0">Assigned Timetables</h5>
                        <div class="text-muted">
                            <small>You can only view timetables assigned to you by admin</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search timetables..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" id="perPageSelect">
                                <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10 per page</option>
                                <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20 per page</option>
                                <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 per page</option>
                                <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100 per page</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary" onclick="applyFilters()">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <button class="btn btn-secondary" onclick="clearFilters()">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                    </div>

                    <!-- Timetables Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Batch</th>
                                    <th>Degree</th>
                                    <th>Semester</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th>My Lessons</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($timetables as $timetable)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $timetable->id }}</span></td>
                                        <td>
                                            <strong>{{ $timetable->name }}</strong>
                                            @if($timetable->description)
                                                <br><small class="text-muted">{{ Str::limit($timetable->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $timetable->batch->batch_id ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>{{ $timetable->batch->degree->name ?? 'N/A' }}</td>
                                        <td>{{ $timetable->semester->name ?? 'N/A' }}</td>
                                        <td>{{ $timetable->start_date ? $timetable->start_date->format('M d, Y') : 'N/A' }}</td>
                                        <td>{{ $timetable->end_date ? $timetable->end_date->format('M d, Y') : 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $timetable->status === 'active' ? 'success' : ($timetable->status === 'draft' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($timetable->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $myLessonsCount = $timetable->lessons()->where('teacher_id', auth()->user()->teacher->id)->count();
                                            @endphp
                                            <span class="badge bg-primary">{{ $myLessonsCount }} lessons</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('teacher.timetables.show', $timetable) }}" class="btn btn-sm btn-outline-primary" title="View Timetable">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('teacher.timetables.today', $timetable) }}" class="btn btn-sm btn-outline-success" title="Today's Schedule">
                                                    <i class="fas fa-calendar-day"></i>
                                                </a>
                                                <a href="{{ route('teacher.timetables.upcoming.specific', $timetable) }}" class="btn btn-sm btn-outline-info" title="Upcoming Lessons">
                                                    <i class="fas fa-calendar-plus"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-calendar-alt fa-3x mb-3 text-muted"></i>
                                                <h5>No timetables assigned</h5>
                                                <p class="text-muted">You don't have any timetables assigned to you yet.</p>
                                                <small class="text-muted">Contact your administrator to get timetables assigned.</small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($timetables->hasPages())
                        <div class="pagination-container">
                            <div class="pagination-info">
                                Showing {{ $timetables->firstItem() }} to {{ $timetables->lastItem() }} of {{ $timetables->total() }} results
                            </div>
                            <div class="pagination-nav">
                                {{ $timetables->links('pagination.bootstrap-4-custom') }}
                            </div>
                        </div>
                    @else
                        <div class="text-center mt-4">
                            <div class="pagination-info">
                                Showing {{ $timetables->count() }} results
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function applyFilters() {
    const status = document.getElementById('statusFilter').value;
    const search = document.getElementById('searchInput').value;
    const perPage = document.getElementById('perPageSelect').value;

    const url = new URL(window.location);
    if (status) url.searchParams.set('status', status);
    if (search) url.searchParams.set('search', search);
    if (perPage && perPage !== '10') url.searchParams.set('per_page', perPage);

    window.location.href = url.toString();
}

function clearFilters() {
    window.location.href = '{{ route("teacher.timetables.index") }}';
}

// Auto-submit on filter change
document.getElementById('statusFilter').addEventListener('change', applyFilters);
document.getElementById('perPageSelect').addEventListener('change', applyFilters);
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        applyFilters();
    }
});
</script>
@endsection

