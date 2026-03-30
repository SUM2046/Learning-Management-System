@extends('layouts.teacher')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1><i class="fas fa-tasks me-3"></i>Assignment Reports</h1>
                        <p class="text-muted mb-0">Detailed assignment submission statistics</p>
                    </div>
                    <a href="{{ route('teacher.reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Reports
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card-modern mb-4">
        <div class="card-body-modern">
            <form method="GET" action="{{ route('teacher.reports.assignments') }}">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Filter by Course</label>
                        <select name="course_id" class="form-select">
                            <option value="">All Courses</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary-modern me-2">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <a href="{{ route('teacher.reports.assignments') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Assignment Statistics -->
    <div class="card-modern mb-4">
        <div class="card-header-modern">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Assignment Details</h5>
        </div>
        <div class="card-body-modern">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Course</th>
                            <th>Due Date</th>
                            <th class="text-center">Expected</th>
                            <th class="text-center">Submitted</th>
                            <th class="text-center">Graded</th>
                            <th class="text-center">Pending</th>
                            <th class="text-center">Submission Rate</th>
                            <th class="text-center">Avg Grade</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $data)
                        <tr>
                            <td>
                                <strong>{{ $data['assignment']->title }}</strong>
                            </td>
                            <td>{{ $data['assignment']->course->title }}</td>
                            <td>{{ $data['assignment']->due_date->format('M d, Y') }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $data['expected_submissions'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $data['total_submissions'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success">{{ $data['graded_submissions'] }}</span>
                            </td>
                            <td class="text-center">
                                @if($data['pending_submissions'] > 0)
                                    <span class="badge bg-danger">{{ $data['pending_submissions'] }}</span>
                                @else
                                    <span class="text-success">0</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <strong class="{{ $data['submission_rate'] >= 80 ? 'text-success' : ($data['submission_rate'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                    {{ number_format($data['submission_rate'], 2) }}%
                                </strong>
                            </td>
                            <td class="text-center">
                                @if($data['avg_grade'])
                                    <strong class="{{ $data['avg_grade'] >= 70 ? 'text-success' : ($data['avg_grade'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($data['avg_grade'], 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($data['assignment']->isOverdue())
                                    <span class="badge bg-danger">Overdue</span>
                                @else
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-tasks fa-3x text-muted mb-3 d-block"></i>
                                <h5>No assignments found</h5>
                                <p class="text-muted mb-0">There are no assignments in your courses yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="stats-card primary">
                <div class="stats-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="mb-1">{{ $assignments->count() }}</h3>
                <p class="text-muted mb-0">Total Assignments</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-icon">
                    <i class="fas fa-upload"></i>
                </div>
                <h3 class="mb-1 text-primary">{{ $assignments->sum('total_submissions') }}</h3>
                <p class="text-muted mb-0">Total Submissions</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="stats-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="mb-1 text-success">{{ $assignments->sum('graded_submissions') }}</h3>
                <p class="text-muted mb-0">Graded</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="mb-1 text-warning">{{ $assignments->sum('pending_submissions') }}</h3>
                <p class="text-muted mb-0">Pending</p>
            </div>
        </div>
    </div>
</div>
@endsection



