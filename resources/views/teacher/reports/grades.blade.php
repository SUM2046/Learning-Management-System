@extends('layouts.teacher')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1><i class="fas fa-chart-line me-3"></i>Grade Reports</h1>
                        <p class="text-muted mb-0">Track student performance and grades across courses</p>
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
            <form method="GET" action="{{ route('teacher.reports.grades') }}">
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
                        <a href="{{ route('teacher.reports.grades') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Grade Statistics by Course -->
    <div class="card-modern">
        <div class="card-header-modern">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Grade Statistics by Course</h5>
        </div>
        <div class="card-body-modern">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th class="text-center">Assignments</th>
                            <th class="text-center">Exams</th>
                            <th class="text-center">Submissions</th>
                            <th class="text-center">Graded</th>
                            <th class="text-center">Pending</th>
                            <th class="text-center">Avg Assignment Grade</th>
                            <th class="text-center">Avg Exam Grade</th>
                            <th class="text-center">Overall</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courseGrades as $data)
                        <tr>
                            <td>
                                <strong>{{ $data['course']->title }}</strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $data['total_assignments'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning">{{ $data['total_exams'] }}</span>
                            </td>
                            <td class="text-center">
                                {{ $data['assignment_submissions'] + $data['exam_submissions'] }}
                            </td>
                            <td class="text-center text-success">
                                <strong>{{ $data['graded_assignments'] + $data['graded_exams'] }}</strong>
                            </td>
                            <td class="text-center">
                                @php
                                    $pending = ($data['assignment_submissions'] - $data['graded_assignments']) + 
                                              ($data['exam_submissions'] - $data['graded_exams']);
                                @endphp
                                @if($pending > 0)
                                    <span class="badge bg-danger">{{ $pending }}</span>
                                @else
                                    <span class="text-success">0</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($data['avg_assignment_grade'])
                                    <strong class="{{ $data['avg_assignment_grade'] >= 70 ? 'text-success' : ($data['avg_assignment_grade'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($data['avg_assignment_grade'], 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($data['avg_exam_grade'])
                                    <strong class="{{ $data['avg_exam_grade'] >= 70 ? 'text-success' : ($data['avg_exam_grade'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($data['avg_exam_grade'], 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $overall = 0;
                                    $count = 0;
                                    if($data['avg_assignment_grade']) { $overall += $data['avg_assignment_grade']; $count++; }
                                    if($data['avg_exam_grade']) { $overall += $data['avg_exam_grade']; $count++; }
                                    $avgOverall = $count > 0 ? $overall / $count : null;
                                @endphp
                                @if($avgOverall)
                                    <strong class="{{ $avgOverall >= 70 ? 'text-success' : ($avgOverall >= 50 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($avgOverall, 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="fas fa-chart-bar fa-3x text-muted mb-3 d-block"></i>
                                <h5>No grade data available</h5>
                                <p class="text-muted mb-0">There are no grade records for your courses yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection



