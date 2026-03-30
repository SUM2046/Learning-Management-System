@extends('layouts.admin')

@section('title', 'Timetable Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Timetable Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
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
                        <h5 class="card-title mb-0">All Timetables</h5>
                        <div>
                            <a href="{{ route('admin.timetables.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create Timetable
                            </a>
                            <a href="{{ route('admin.timetables.bulk.create') }}" class="btn btn-success">
                                <i class="fas fa-copy"></i> Bulk Create
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-select" id="batchFilter">
                                <option value="">All Batches</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                        {{ $batch->batch_id }} - {{ $batch->degree->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="semesterFilter">
                                <option value="">All Semesters</option>
                                @foreach($semesters as $semester)
                                    <option value="{{ $semester->id }}" {{ request('semester_id') == $semester->id ? 'selected' : '' }}>
                                        {{ $semester->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-secondary" onclick="applyFilters()">
                                <i class="fas fa-filter"></i> Apply Filters
                            </button>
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
                                Showing all {{ $timetables->total() }} entries
                            @else
                                Showing {{ $timetables->firstItem() ?? 0 }} to {{ $timetables->lastItem() ?? 0 }} of {{ $timetables->total() }} entries
                            @endif
                        </div>
                    </div>

                    <!-- Timetables Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Batch</th>
                                    <th>Semester</th>
                                    <th>Degree</th>
                                    <th>Duration</th>
                                    <th>Lecture Type</th>
                                    <th>Status</th>
                                    <th>Type</th>
                                    <th>Created By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($timetables as $timetable)
                                    <tr>
                                        <td>
                                            <strong>{{ $timetable->name }}</strong>
                                            @if($timetable->description)
                                                <br><small class="text-muted">{{ Str::limit($timetable->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $timetable->batch->batch_id }}</td>
                                        <td>{{ $timetable->semester->name }}</td>
                                        <td>{{ $timetable->degree->name }}</td>
                                        <td>
                                            {{ $timetable->start_date->format('M d') }} - {{ $timetable->end_date->format('M d, Y') }}
                                        </td>
                                        <td>
                                            @if($timetable->lecture_type === 'physical')
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-building"></i> Physical
                                                </span>
                                            @elseif($timetable->lecture_type === 'online')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-video"></i> Online
                                                </span>
                                            @elseif($timetable->lecture_type === 'hybrid')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-users"></i> Hybrid
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $timetable->status === 'active' ? 'success' : ($timetable->status === 'draft' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($timetable->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($timetable->is_template)
                                                <span class="badge bg-info">Template</span>
                                            @else
                                                <span class="badge bg-primary">Regular</span>
                                            @endif
                                        </td>
                                        <td>{{ $timetable->creator->name }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.timetables.show', $timetable) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.timetables.edit', $timetable) }}" class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($timetable->status === 'draft')
                                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="activateTimetableAjax({{ $timetable->id }})">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                @elseif($timetable->status === 'active')
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="archiveTimetable({{ $timetable->id }})">
                                                        <i class="fas fa-archive"></i>
                                                    </button>
                                                @endif
                                                <form action="{{ route('admin.timetables.clone', $timetable) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-info" onclick="return confirm('Clone this timetable?')">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </form>
                                                @if($timetable->status !== 'active')
                                                    <form action="{{ route('admin.timetables.destroy', $timetable) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this timetable?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                                                <h5>No timetables found</h5>
                                                <p>Create your first timetable to get started.</p>
                                                <a href="{{ route('admin.timetables.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus"></i> Create Timetable
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

    <!-- Pagination -->
    @if($timetables->hasPages() && request('per_page') != 'all')
        <div class="d-flex justify-content-center mt-4">
            {{ $timetables->links() }}
        </div>
    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function applyFilters() {
    const batchId = document.getElementById('batchFilter').value;
    const semesterId = document.getElementById('semesterFilter').value;
    const status = document.getElementById('statusFilter').value;
    
    const params = new URLSearchParams();
    if (batchId) params.append('batch_id', batchId);
    if (semesterId) params.append('semester_id', semesterId);
    if (status) params.append('status', status);
    
    window.location.href = '{{ route("admin.timetables.index") }}?' + params.toString();
}
</script>
@endsection


<script>
function updatePagination() {
    const perPage = document.getElementById('per_page').value;
    const url = new URL(window.location);
    url.searchParams.set('per_page', perPage);
    window.location.href = url.toString();
}

function confirmActivation() {
    return confirm('Activate this timetable?');
}

function activateTimetableAjax(timetableId) {
    if (confirm('Activate this timetable?')) {
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        fetch(`/admin/timetables/${timetableId}/test-activate`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                alert('Timetable activated successfully!');
                // Reload the page to show updated status
                window.location.reload();
            } else {
                alert('Error: ' + data.message);
                button.innerHTML = originalContent;
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while activating the timetable.');
            button.innerHTML = originalContent;
            button.disabled = false;
        });
    }
}

function archiveTimetable(timetableId) {
    if (confirm('Archive this timetable?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/timetables/${timetableId}/archive`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
