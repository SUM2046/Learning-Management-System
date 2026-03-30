@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-modern">
                    <i class="fas fa-user-graduate me-3"></i>Student Enrollments
                </h1>
                <p class="page-subtitle-modern">Manage student enrollments in batches and degrees</p>
            </div>
            <div>
                <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary-modern">
                    <i class="fas fa-plus me-2"></i>New Enrollment
                </a>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success-modern alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger-modern alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search and Filter Section -->
    <div class="card-modern mb-4">
        <div class="card-body-modern">
            <form method="GET" action="{{ route('admin.enrollments.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Search enrollments...">
                </div>
                <div class="col-md-2">
                    <label for="status_filter" class="form-label">Status</label>
                    <select class="form-control" id="status_filter" name="status_filter">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status_filter') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="active" {{ request('status_filter') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status_filter') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="suspended" {{ request('status_filter') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="cancelled" {{ request('status_filter') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="batch_filter" class="form-label">Batch</label>
                    <select class="form-control" id="batch_filter" name="batch_filter">
                        <option value="">All Batches</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_filter') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->batch_id }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="degree_filter" class="form-label">Degree</label>
                    <select class="form-control" id="degree_filter" name="degree_filter">
                        <option value="">All Degrees</option>
                        @foreach($degrees as $degree)
                            <option value="{{ $degree->id }}" {{ request('degree_filter') == $degree->id ? 'selected' : '' }}>
                                {{ $degree->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label">Per Page</label>
                    <select class="form-control" id="per_page" name="per_page">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Enrollments Table -->
    <div class="card-modern">
        <div class="card-header-modern">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Enrollments List
            </h5>
        </div>
        <div class="card-body-modern p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-2"></i>ID</th>
                            <th><i class="fas fa-user me-2"></i>Student</th>
                            <th><i class="fas fa-users me-2"></i>Batch</th>
                            <th><i class="fas fa-graduation-cap me-2"></i>Degree</th>
                            <th><i class="fas fa-circle me-2"></i>Status</th>
                            <th><i class="fas fa-calendar me-2"></i>Enrollment Date</th>
                            <th><i class="fas fa-dollar-sign me-2"></i>Total Fee</th>
                            <th><i class="fas fa-dollar-sign me-2"></i>Paid</th>
                            <th><i class="fas fa-dollar-sign me-2"></i>Remaining</th>
                            <th><i class="fas fa-book me-2"></i>Courses</th>
                            <th><i class="fas fa-cogs me-2"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollments as $enrollment)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $enrollment->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $enrollment->student->user->name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $enrollment->student->student_id ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info px-3 py-2">
                                        <i class="fas fa-users me-1"></i>
                                        {{ $enrollment->batch->batch_id ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary px-3 py-2">
                                        <i class="fas fa-graduation-cap me-1"></i>
                                        {{ $enrollment->degree->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $enrollment->status_badge_color }} px-3 py-2">
                                        <i class="fas fa-{{ $enrollment->status === 'active' ? 'check-circle' : ($enrollment->status === 'pending' ? 'clock' : ($enrollment->status === 'completed' ? 'check' : 'times')) }} me-1"></i>
                                        {{ ucfirst($enrollment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $enrollment->enrollment_date->format('M d, Y') }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary">${{ number_format($enrollment->total_fee, 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">${{ number_format($enrollment->paid_amount, 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-{{ $enrollment->remaining_amount > 0 ? 'danger' : 'success' }}">
                                        ${{ number_format($enrollment->remaining_amount, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary px-3 py-2">
                                        <i class="fas fa-book me-1"></i>
                                        {{ $enrollment->batch_courses_count }} Course{{ $enrollment->batch_courses_count != 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.enrollments.show', $enrollment) }}" class="btn btn-sm btn-outline-primary btn-modern" title="View Enrollment">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.enrollments.edit', $enrollment) }}" class="btn btn-sm btn-outline-secondary btn-modern" title="Edit Enrollment">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($enrollment->payments()->count() > 0 || $enrollment->installments()->count() > 0 || in_array($enrollment->status, ['active', 'completed']))
                                            <button type="button" class="btn btn-sm btn-outline-secondary btn-modern" 
                                                    title="Cannot delete - Enrollment has payments, installments, or is active/completed" disabled>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <form action="{{ route('admin.enrollments.destroy', $enrollment) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-modern"
                                                        onclick="return confirmDelete('{{ $enrollment->student->user->name ?? 'Unknown Student' }}')"
                                                        title="Delete Enrollment">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-user-graduate fa-3x mb-3"></i>
                                        <h5>No enrollments found</h5>
                                        <p>Start by creating your first student enrollment.</p>
                                        <a href="{{ route('admin.enrollments.create') }}" class="btn btn-modern btn-primary-modern">
                                            <i class="fas fa-plus me-2"></i>Create First Enrollment
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
            Showing {{ $enrollments->firstItem() }} to {{ $enrollments->lastItem() }} of {{ $enrollments->total() }} results
        </div>
        <div>
            {{ $enrollments->links() }}
        </div>
    </div>
</div>

<script>
function confirmDelete(studentName) {
    return confirm(`Are you sure you want to delete the enrollment for "${studentName}"?\n\nThis action cannot be undone.`);
}
</script>
@endsection
