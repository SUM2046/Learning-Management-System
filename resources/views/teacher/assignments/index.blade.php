@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Assignment Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Assignments</li>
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
                        <h5 class="card-title mb-0">My Assignments</h5>
                        <div>
                            <a href="{{ route('teacher.assignments.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create Assignment
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search assignments..." value="{{ request('search') }}">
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

                    <!-- Assignments Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Title</th>
                                    <th>Course</th>
                                    <th>Due Date</th>
                                    <th>Max Points</th>
                                    <th>Submissions</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assignments as $assignment)
                                    <tr>
                                        <td>
                                            <strong>{{ $assignment->title }}</strong>
                                            @if($assignment->description)
                                                <br><small class="text-muted">{{ Str::limit($assignment->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $assignment->course->title ?? 'N/A' }}</td>
                                        <td>
                                            @if($assignment->due_date)
                                                {{ $assignment->due_date->format('M d, Y H:i') }}
                                                @if($assignment->due_date->isPast())
                                                    <br><small class="text-danger">Overdue</small>
                                                @elseif($assignment->due_date->diffInDays() <= 1)
                                                    <br><small class="text-warning">Due Soon</small>
                                                @endif
                                            @else
                                                No due date
                                            @endif
                                        </td>
                                        <td>{{ $assignment->max_points ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $totalSubmissions = $assignment->submissions->count();
                                                $gradedSubmissions = $assignment->submissions->where('status', 'graded')->count();
                                            @endphp
                                            <span class="badge bg-info">{{ $totalSubmissions }} total</span>
                                            @if($gradedSubmissions > 0)
                                                <br><small class="text-success">{{ $gradedSubmissions }} graded</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $assignment->status === 'published' ? 'success' : ($assignment->status === 'draft' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($assignment->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('teacher.assignments.show', $assignment) }}" class="btn btn-outline-primary btn-sm" title="View Assignment">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('teacher.assignments.edit', $assignment) }}" class="btn btn-outline-warning btn-sm" title="Edit Assignment">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('teacher.assignments.submissions', $assignment) }}" class="btn btn-outline-info btn-sm" title="View Submissions">
                                                    <i class="fas fa-file-alt"></i>
                                                </a>
                                                @if($assignment->status === 'draft')
                                                    <form method="POST" action="{{ route('teacher.assignments.update', $assignment) }}" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="published">
                                                        <button type="submit" class="btn btn-outline-success btn-sm" title="Publish Assignment">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-file-alt fa-3x mb-3 text-muted"></i>
                                                <h5>No assignments found</h5>
                                                <p class="text-muted">You haven't created any assignments yet.</p>
                                                <a href="{{ route('teacher.assignments.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus me-2"></i>Create Your First Assignment
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @include('components.pagination-with-options', ['collection' => $assignments, 'perPage' => $perPage])
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function applyFilters() {
    const status = document.getElementById('statusFilter').value;
    const search = document.getElementById('searchInput').value;
    
    const url = new URL(window.location);
    if (status) url.searchParams.set('status', status);
    if (search) url.searchParams.set('search', search);
    
    window.location.href = url.toString();
}

function clearFilters() {
    window.location.href = '{{ route("teacher.assignments.index") }}';
}

// Auto-submit on filter change
document.getElementById('statusFilter').addEventListener('change', applyFilters);
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        applyFilters();
    }
});
</script>
@endsection
