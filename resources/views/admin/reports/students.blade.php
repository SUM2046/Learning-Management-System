@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0"><i class="fas fa-user-graduate me-2"></i>Student Performance Reports</h1>
                    <p class="text-muted">Comprehensive student analytics and performance tracking</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.students') }}">
                <div class="row g-3">
                    <div class="col-md-6">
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
                    <div class="col-md-4">
                        <label class="form-label small">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="">Default</option>
                            <option value="grade_desc" {{ request('sort') == 'grade_desc' ? 'selected' : '' }}>Highest Grade</option>
                            <option value="grade_asc" {{ request('sort') == 'grade_asc' ? 'selected' : '' }}>Lowest Grade</option>
                            <option value="attendance_desc" {{ request('sort') == 'attendance_desc' ? 'selected' : '' }}>Highest Attendance</option>
                            <option value="attendance_asc" {{ request('sort') == 'attendance_asc' ? 'selected' : '' }}>Lowest Attendance</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <a href="{{ route('admin.reports.students') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Student Performance Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Student Performance Details</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Batch</th>
                            <th class="text-center">Submissions</th>
                            <th class="text-center">Graded</th>
                            <th class="text-center">Avg Grade</th>
                            <th class="text-center">Attendance %</th>
                            <th class="text-center">Total Paid</th>
                            <th class="text-center">Due Amount</th>
                            <th class="text-center">Performance</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $studentData)
                        <tr>
                            <td><strong>{{ $studentData['student']->student_id }}</strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div>
                                        <div><strong>{{ $studentData['student']->user->name }}</strong></div>
                                        <small class="text-muted">{{ $studentData['student']->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $studentData['student']->batch->batch_id ?? 'N/A' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">{{ $studentData['total_submissions'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success rounded-pill">{{ $studentData['graded_submissions'] }}</span>
                            </td>
                            <td class="text-center">
                                @if($studentData['average_grade'])
                                    <strong class="{{ $studentData['average_grade'] >= 70 ? 'text-success' : ($studentData['average_grade'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($studentData['average_grade'], 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <strong class="{{ $studentData['attendance_percentage'] >= 75 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($studentData['attendance_percentage'], 2) }}%
                                </strong>
                            </td>
                            <td class="text-center text-success">
                                ${{ number_format($studentData['total_paid'], 2) }}
                            </td>
                            <td class="text-center {{ $studentData['total_due'] > 0 ? 'text-danger' : 'text-success' }}">
                                ${{ number_format($studentData['total_due'], 2) }}
                            </td>
                            <td class="text-center">
                                @php
                                    $avgGrade = $studentData['average_grade'] ?? 0;
                                    $attendance = $studentData['attendance_percentage'];
                                    $performanceScore = ($avgGrade + $attendance) / 2;
                                @endphp
                                @if($performanceScore >= 80)
                                    <span class="badge bg-success">Excellent</span>
                                @elseif($performanceScore >= 65)
                                    <span class="badge bg-primary">Good</span>
                                @elseif($performanceScore >= 50)
                                    <span class="badge bg-warning">Average</span>
                                @else
                                    <span class="badge bg-danger">Poor</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.users.show', $studentData['student']->user_id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-muted">No students found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Student Summary -->
    <div class="row g-4 mt-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Students</h6>
                    <h3 class="mb-0">{{ $students->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Excellent Performance</h6>
                    <h3 class="mb-0 text-success">
                        {{ $students->filter(function($s) { 
                            return (($s['average_grade'] ?? 0) + $s['attendance_percentage']) / 2 >= 80; 
                        })->count() }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-warning border-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Need Attention</h6>
                    <h3 class="mb-0 text-warning">
                        {{ $students->filter(function($s) { 
                            return (($s['average_grade'] ?? 0) + $s['attendance_percentage']) / 2 < 65; 
                        })->count() }}
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-info border-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Average Performance</h6>
                    <h3 class="mb-0 text-info">
                        {{ $students->avg(function($s) { 
                            return (($s['average_grade'] ?? 0) + $s['attendance_percentage']) / 2; 
                        }) ? number_format($students->avg(function($s) { 
                            return (($s['average_grade'] ?? 0) + $s['attendance_percentage']) / 2; 
                        }), 2) : 'N/A' }}%
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


