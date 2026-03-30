@extends('layouts.teacher')

@section('title', 'Grades & Results')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Grades & Results</li>
                    </ol>
                </div>
                <h4 class="page-title">Grades & Results</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Grade Statistics -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:70px;">
                                <span class="text-muted fw-normal mt-0 small text-nowrap" title="Total Courses">Total Courses</span>
                                <span class="display-6 fw-semibold mt-1">{{ $gradeStats->count() }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <div id="total-courses-chart" data-colors="#727cf5"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:70px;">
                                <span class="text-muted fw-normal mt-0 small text-nowrap" title="Total Students">Total Students</span>
                                <span class="display-6 fw-semibold mt-1">{{ $gradeStats->sum('total_students') }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <div id="total-students-chart" data-colors="#6c757d"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:70px;">
                                <span class="text-muted fw-normal mt-0 small text-nowrap" title="Average Grade">Average Grade</span>
                                <span class="display-6 fw-semibold mt-1">{{ number_format($gradeStats->avg('average_grade'), 2) }}%</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <div id="average-grade-chart" data-colors="#0acf97"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:70px;">
                                <span class="text-muted fw-normal mt-0 small text-nowrap" title="Graded Assignments">Graded Assignments</span>
                                <span class="display-6 fw-semibold mt-1">{{ $gradeStats->sum('graded_assignments') }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <div id="graded-assignments-chart" data-colors="#fa5c7c"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Grades Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Course Grades Overview</h4>
                    <p class="text-muted mb-0">View and manage grades for all your courses</p>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-centered table-striped dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Credits</th>
                                    <th>Students</th>
                                    <th>Assignments</th>
                                    <th>Exams</th>
                                    <th>Average Grade</th>
                                    <th>GPA</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($gradeStats as $course)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-soft-primary rounded me-3">
                                                <span class="avatar-title bg-primary text-white font-16">
                                                    {{ substr($course['course_name'], 0, 2) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h5 class="m-0 font-14">{{ $course['course_name'] }}</h5>
                                                <p class="mb-0 text-muted">{{ $course['course_code'] ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $course['credits'] ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $course['total_students'] }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $course['total_assignments'] ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">{{ $course['total_exams'] ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-{{ $course['average_grade'] >= 70 ? 'success' : ($course['average_grade'] >= 50 ? 'warning' : 'danger') }}" 
                                                 style="width: {{ $course['average_grade'] }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ number_format($course['average_grade'], 1) }}%</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $course['gpa'] >= 3.0 ? 'success' : ($course['gpa'] >= 2.0 ? 'warning' : 'danger') }}">
                                            {{ number_format($course['gpa'], 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('teacher.grades.course', $course['course_id']) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                                            <h5>No Courses Found</h5>
                                            <p>You don't have any courses assigned yet.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grade Scale Information -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Grade Scale & GPA Calculation</h4>
                    <p class="text-muted mb-0">Understanding the grading system</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Grade Scale</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Marks Range</th>
                                            <th>Grade</th>
                                            <th>GPA</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="table-success">
                                            <td>85-100</td>
                                            <td>A+</td>
                                            <td>4.00</td>
                                        </tr>
                                        <tr class="table-success">
                                            <td>70-84</td>
                                            <td>A</td>
                                            <td>4.00</td>
                                        </tr>
                                        <tr class="table-success">
                                            <td>65-69</td>
                                            <td>A-</td>
                                            <td>3.70</td>
                                        </tr>
                                        <tr class="table-info">
                                            <td>60-64</td>
                                            <td>B+</td>
                                            <td>3.30</td>
                                        </tr>
                                        <tr class="table-info">
                                            <td>55-59</td>
                                            <td>B</td>
                                            <td>3.00</td>
                                        </tr>
                                        <tr class="table-info">
                                            <td>50-54</td>
                                            <td>B-</td>
                                            <td>2.70</td>
                                        </tr>
                                        <tr class="table-warning">
                                            <td>45-49</td>
                                            <td>C+</td>
                                            <td>2.30</td>
                                        </tr>
                                        <tr class="table-warning">
                                            <td>40-44</td>
                                            <td>C</td>
                                            <td>2.00</td>
                                        </tr>
                                        <tr class="table-warning">
                                            <td>35-39</td>
                                            <td>C-</td>
                                            <td>1.70</td>
                                        </tr>
                                        <tr class="table-danger">
                                            <td>30-34</td>
                                            <td>D+</td>
                                            <td>1.30</td>
                                        </tr>
                                        <tr class="table-danger">
                                            <td>25-29</td>
                                            <td>D</td>
                                            <td>1.00</td>
                                        </tr>
                                        <tr class="table-danger">
                                            <td>0-24</td>
                                            <td>E</td>
                                            <td>0.00</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Course Weighting & GPA System</h5>
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> Course Total Marks</h6>
                                <p class="mb-2">Each course has a total of <strong>100 marks</strong>:</p>
                                <ul class="mb-2">
                                    <li><strong>Assignments:</strong> 40 marks (40%)</li>
                                    <li><strong>Exams:</strong> 60 marks (60%)</li>
                                </ul>
                                <p class="mb-0"><strong>GPA Calculation:</strong> Σ(Grade Point × Credits) / Σ(Credits)</p>
                            </div>
                            <div class="alert alert-success">
                                <h6><i class="fas fa-graduation-cap"></i> Credits System</h6>
                                <ul class="mb-0">
                                    <li><strong>Course Credits:</strong> Credits earned when passing a course</li>
                                    <li><strong>GPA Credits:</strong> Maximum 4 credits per course for GPA calculation</li>
                                    <li><strong>Passing Grade:</strong> 50% or above</li>
                                </ul>
                            </div>
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle"></i> Semester Progression</h6>
                                <ul class="mb-0">
                                    <li><strong>GPA < 2.0:</strong> Student repeats the semester</li>
                                    <li><strong>GPA ≥ 2.0:</strong> Student can proceed to next semester</li>
                                    <li><strong>Repeat Courses:</strong> Must be retaken if failed</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize any charts or additional functionality here
        console.log('Grades page loaded');
    });
</script>
@endpush
