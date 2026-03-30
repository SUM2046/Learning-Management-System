@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0"><i class="fas fa-book me-2"></i>Course Performance Reports</h1>
                    <p class="text-muted">Detailed course statistics and performance metrics</p>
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
            <form method="GET" action="{{ route('admin.reports.courses') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Teacher</label>
                        <select name="teacher_id" class="form-select">
                            <option value="">All Teachers</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <a href="{{ route('admin.reports.courses') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Course Performance Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Course Performance Details</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Teacher</th>
                            <th class="text-center">Students</th>
                            <th class="text-center">Assignments</th>
                            <th class="text-center">Exams</th>
                            <th class="text-center">Submissions</th>
                            <th class="text-center">Graded</th>
                            <th class="text-center">Avg Grade</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $courseData)
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ $courseData['course']->title }}</strong>
                                    @if($courseData['course']->credits)
                                        <br><small class="text-muted">{{ $courseData['course']->credits }} credits</small>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $courseData['course']->teacher->user->name ?? 'N/A' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">{{ $courseData['enrollment_count'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info rounded-pill">{{ $courseData['assignment_count'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning rounded-pill">{{ $courseData['exam_count'] }}</span>
                            </td>
                            <td class="text-center">{{ $courseData['total_submissions'] }}</td>
                            <td class="text-center text-success">{{ $courseData['graded_submissions'] }}</td>
                            <td class="text-center">
                                @if($courseData['average_grade'])
                                    <strong class="{{ $courseData['average_grade'] >= 70 ? 'text-success' : ($courseData['average_grade'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($courseData['average_grade'], 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($courseData['course']->status == 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($courseData['course']->status == 'draft')
                                    <span class="badge bg-warning">Draft</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($courseData['course']->status) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.courses.show', $courseData['course']->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">No courses found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Course Performance Summary -->
    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Courses</h6>
                    <h3 class="mb-0">{{ $courses->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-primary border-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Students Enrolled</h6>
                    <h3 class="mb-0 text-primary">{{ $courses->sum(function($c) { return $c['enrollment_count']; }) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Assignments & Exams</h6>
                    <h3 class="mb-0 text-success">
                        {{ $courses->sum(function($c) { return $c['assignment_count'] + $c['exam_count']; }) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



