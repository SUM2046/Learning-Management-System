@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0"><i class="fas fa-user-graduate me-2"></i>Enrollment Reports</h1>
                    <p class="text-muted">Detailed enrollment statistics and trends</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Enrollment Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-md-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="mb-1">{{ number_format($enrollmentStats['total']) }}</h4>
                    <p class="text-muted small mb-0">Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-success">{{ number_format($enrollmentStats['active']) }}</h4>
                    <p class="text-muted small mb-0">Active</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-warning border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-warning">{{ number_format($enrollmentStats['pending']) }}</h4>
                    <p class="text-muted small mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-info border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-info">{{ number_format($enrollmentStats['completed']) }}</h4>
                    <p class="text-muted small mb-0">Completed</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-danger border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-danger">{{ number_format($enrollmentStats['suspended']) }}</h4>
                    <p class="text-muted small mb-0">Suspended</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-primary border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-primary">{{ number_format($enrollmentStats['this_month']) }}</h4>
                    <p class="text-muted small mb-0">This Month</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.enrollments') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Batch</label>
                        <select name="batch_id" class="form-select">
                            <option value="">All Batches</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                    {{ $batch->batch_id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Date From</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Date To</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <a href="{{ route('admin.reports.enrollments') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Monthly Trend Chart -->
    @if($monthlyTrend->count() > 0)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Enrollment Trend (Last 6 Months)</h5>
        </div>
        <div class="card-body">
            <canvas id="enrollmentTrendChart" height="80"></canvas>
        </div>
    </div>
    @endif

    <!-- Enrollments by Batch -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="fas fa-users me-2"></i>Enrollments by Batch</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Degree</th>
                            <th class="text-center">Total Enrollments</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollmentsByBatch as $batch)
                        <tr>
                            <td><strong>{{ $batch->batch_id }}</strong></td>
                            <td>{{ $batch->degree->name ?? 'N/A' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">{{ $batch->student_enrollments_count }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.batches.show', $batch->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No data available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Enrollment Details Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Enrollment Details</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Batch</th>
                            <th>Degree</th>
                            <th>Enrollment Date</th>
                            <th>Total Fee</th>
                            <th>Paid</th>
                            <th>Remaining</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->student->user->name ?? 'N/A' }}</td>
                            <td>{{ $enrollment->batch->batch_id ?? 'N/A' }}</td>
                            <td>{{ $enrollment->degree->name ?? 'N/A' }}</td>
                            <td>{{ $enrollment->enrollment_date->format('M d, Y') }}</td>
                            <td>${{ number_format($enrollment->total_fee, 2) }}</td>
                            <td class="text-success">${{ number_format($enrollment->paid_amount, 2) }}</td>
                            <td class="text-danger">${{ number_format($enrollment->remaining_amount, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $enrollment->status_badge_color }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No enrollments found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($enrollments->hasPages())
            <div class="mt-3">
                {{ $enrollments->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@if($monthlyTrend->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('enrollmentTrendChart').getContext('2d');
    const monthlyData = @json($monthlyTrend);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => item.month),
            datasets: [{
                label: 'Enrollments',
                data: monthlyData.map(item => item.count),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endif
@endsection



