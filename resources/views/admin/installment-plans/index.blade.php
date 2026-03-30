@extends('layouts.admin')

@section('title', 'Installment Plans')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-calendar-check me-2"></i>
                    Installment Plans
                </h1>
                <p class="page-subtitle">Manage installment payment plans</p>
            </div>
            <div>
                <a href="{{ route('admin.installment-plans.create') }}" class="btn btn-primary-modern">
                    <i class="fas fa-plus me-2"></i>
                    Create Plan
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
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-search me-2"></i>
                        Search & Filter Plans
                    </h5>
                </div>
                <div class="card-body-modern">
                    <form method="GET" action="{{ route('admin.installment-plans.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Search plans...">
                        </div>
                        <div class="col-md-3">
                            <label for="status_filter" class="form-label">Status</label>
                            <select class="form-select" id="status_filter" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status_filter') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status_filter') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="per_page" class="form-label">Per Page</label>
                            <select class="form-select" id="per_page" name="per_page">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-modern">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('admin.installment-plans.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Installment Plans Table -->
    <div class="card-modern">
        <div class="card-header-modern">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Installment Plans
            </h5>
        </div>
        <div class="card-body-modern p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0 installment-plans-table">
                    <thead>
                        <tr>
                            <th class="col-name">Name</th>
                            <th class="col-installments">Installments</th>
                            <th class="col-rates">Interest Rate</th>
                            <th class="col-fee">Processing Fee</th>
                            <th class="col-interval">Interval</th>
                            <th class="col-late-fee">Late Fee</th>
                            <th class="col-status">Status</th>
                            <th class="col-default">Default</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td class="col-name">
                                    <div class="plan-name">
                                        <div class="fw-bold text-primary-modern">{{ $plan->name }}</div>
                                        @if($plan->description)
                                            <small class="text-muted">{{ Str::limit($plan->description, 40) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td class="col-installments">
                                    @if($plan->total_installments)
                                        <span class="badge bg-info-modern px-2 py-1">
                                            {{ $plan->total_installments }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="col-rates">
                                    <span class="fw-bold text-success-modern">{{ $plan->interest_rate ?? '0' }}%</span>
                                </td>
                                <td class="col-fee">
                                    <span class="fw-bold">${{ number_format($plan->processing_fee ?? 0, 2) }}</span>
                                </td>
                                <td class="col-interval">
                                    @if($plan->interval_days)
                                        <span class="badge bg-secondary-modern px-2 py-1">
                                            {{ $plan->interval_days }}d
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="col-late-fee">
                                    @if($plan->late_fee_percentage || $plan->late_fee_fixed)
                                        <div class="late-fee-info">
                                            <div class="fw-bold">{{ $plan->late_fee_percentage ?? 0 }}% + ${{ number_format($plan->late_fee_fixed ?? 0, 2) }}</div>
                                            @if($plan->grace_period_days)
                                                <small class="text-muted">{{ $plan->grace_period_days }}d grace</small>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="col-status">
                                    @if(isset($plan->is_active))
                                        <span class="badge bg-{{ $plan->is_active ? 'success' : 'danger' }}-modern px-2 py-1">
                                            {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="col-default">
                                    @if(isset($plan->is_default) && $plan->is_default)
                                        <span class="badge bg-warning-modern px-2 py-1">
                                            <i class="fas fa-star"></i>
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="col-actions">
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.installment-plans.show', $plan) }}" class="btn btn-sm btn-outline-info-modern" title="View Plan">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.installment-plans.edit', $plan) }}" class="btn btn-sm btn-outline-secondary-modern" title="Edit Plan">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($plan->installments()->exists() || $plan->studentEnrollments()->exists())
                                            <button type="button" class="btn btn-sm btn-outline-secondary-modern" title="Cannot delete - Plan has active installments or enrollments" disabled>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <form action="{{ route('admin.installment-plans.destroy', $plan) }}" method="POST" onsubmit="return confirmDelete('{{ $plan->name }}')" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger-modern" title="Delete Plan">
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
                                    <div class="text-center my-3">
                                        <i class="fas fa-calendar-check fa-4x text-muted mb-3"></i>
                                        <p class="lead text-muted">No installment plans found.</p>
                                        <p class="text-muted">Create your first installment plan to get started.</p>
                                        <a href="{{ route('admin.installment-plans.create') }}" class="btn btn-primary-modern mt-3">
                                            <i class="fas fa-plus me-2"></i>Create First Plan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer-modern d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Showing {{ $plans->firstItem() }} to {{ $plans->lastItem() }} of {{ $plans->total() }} results
            </div>
            <div>
                {{ $plans->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(planName) {
    return confirm(`Are you sure you want to delete the installment plan "${planName}"?\n\nThis action cannot be undone.`);
}
</script>
@endsection
