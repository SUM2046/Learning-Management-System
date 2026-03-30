@extends('layouts.admin')

@section('title', 'Payment Statistics')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-chart-bar me-2"></i>
                    Payment Statistics
                </h1>
                <p class="page-subtitle">Comprehensive payment analytics and insights</p>
            </div>
            <div>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-primary-modern">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back to Payments
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-success">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-success">${{ number_format($totalPayments, 2) }}</h3>
                            <p class="stats-label">Total Payments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-warning">${{ number_format($pendingPayments, 2) }}</h3>
                            <p class="stats-label">Pending Payments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-danger">${{ number_format($overduePayments, 2) }}</h3>
                            <p class="stats-label">Overdue Payments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-info">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-info">${{ number_format($monthlyPayments, 2) }}</h3>
                            <p class="stats-label">This Month</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Payment Methods Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-credit-card me-2"></i>
                        Payment Methods Distribution
                    </h5>
                </div>
                <div class="card-body-modern">
                    @if($paymentMethods->count() > 0)
                        <div class="chart-container">
                            <canvas id="paymentMethodsChart" width="400" height="200"></canvas>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No payment method data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Payment Types Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-tags me-2"></i>
                        Payment Types Distribution
                    </h5>
                </div>
                <div class="card-body-modern">
                    @if($paymentTypes->count() > 0)
                        <div class="chart-container">
                            <canvas id="paymentTypesChart" width="400" height="200"></canvas>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No payment type data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Methods Table -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-list me-2"></i>
                        Payment Methods Summary
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Payment Method</th>
                                    <th>Total Amount</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($paymentMethods as $method)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary-modern">
                                                {{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}
                                            </span>
                                        </td>
                                        <td>${{ number_format($method->total, 2) }}</td>
                                        <td>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-primary-modern" 
                                                     style="width: {{ $totalPayments > 0 ? ($method->total / $totalPayments) * 100 : 0 }}%">
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                {{ $totalPayments > 0 ? number_format(($method->total / $totalPayments) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No payment methods data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Types Table -->
        <div class="col-lg-6 mb-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-list me-2"></i>
                        Payment Types Summary
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Payment Type</th>
                                    <th>Total Amount</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($paymentTypes as $type)
                                    <tr>
                                        <td>
                                            <span class="badge bg-info-modern">
                                                {{ ucfirst(str_replace('_', ' ', $type->payment_type)) }}
                                            </span>
                                        </td>
                                        <td>${{ number_format($type->total, 2) }}</td>
                                        <td>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-info-modern" 
                                                     style="width: {{ $totalPayments > 0 ? ($type->total / $totalPayments) * 100 : 0 }}%">
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                {{ $totalPayments > 0 ? number_format(($type->total / $totalPayments) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No payment types data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.stats-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stats-value {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
}

.stats-label {
    color: #6b7280;
    font-size: 0.9rem;
    margin: 0;
}

.chart-container {
    position: relative;
    height: 300px;
}

.bg-info-modern {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important;
}

.progress-bar.bg-info-modern {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment Methods Chart
    @if($paymentMethods->count() > 0)
    const paymentMethodsCtx = document.getElementById('paymentMethodsChart').getContext('2d');
    new Chart(paymentMethodsCtx, {
        type: 'doughnut',
        data: {
            labels: [
                @foreach($paymentMethods as $method)
                    '{{ ucfirst(str_replace("_", " ", $method->payment_method)) }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($paymentMethods as $method)
                        {{ $method->total }},
                    @endforeach
                ],
                backgroundColor: [
                    '#4f46e5',
                    '#06b6d4',
                    '#10b981',
                    '#f59e0b',
                    '#ef4444',
                    '#8b5cf6',
                    '#ec4899'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
    @endif

    // Payment Types Chart
    @if($paymentTypes->count() > 0)
    const paymentTypesCtx = document.getElementById('paymentTypesChart').getContext('2d');
    new Chart(paymentTypesCtx, {
        type: 'bar',
        data: {
            labels: [
                @foreach($paymentTypes as $type)
                    '{{ ucfirst(str_replace("_", " ", $type->payment_type)) }}',
                @endforeach
            ],
            datasets: [{
                label: 'Amount ($)',
                data: [
                    @foreach($paymentTypes as $type)
                        {{ $type->total }},
                    @endforeach
                ],
                backgroundColor: 'rgba(79, 70, 229, 0.8)',
                borderColor: 'rgba(79, 70, 229, 1)',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    @endif
});
</script>
@endpush
@endsection
