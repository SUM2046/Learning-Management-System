@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.results.index') }}">Results Management</a></li>
                        <li class="breadcrumb-item active">Degree Results</li>
                    </ol>
                </div>
                <h4 class="page-title">Degree Results - {{ $degree->name }}</h4>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4 class="header-title">Complete Degree Results for {{ $degree->name }}</h4>
            <p class="text-muted">Comprehensive results showing all semesters and overall degree performance</p>
        </div>
        <div class="card-body">
            @if(empty($results))
                <div class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                        <h5>No Students Found</h5>
                        <p>No students are enrolled in this degree program.</p>
                    </div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-centered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Student ID</th>
                                <th>Batch</th>
                                <th>Total Credits</th>
                                <th>Degree GPA</th>
                                <th>Status</th>
                                <th>Repeat Courses</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results as $studentId => $result)
                                <tr>
                                    <td>{{ $result['student']->user->name ?? 'N/A' }}</td>
                                    <td>{{ $result['student']->student_id ?? 'N/A' }}</td>
                                    <td>
                                        @if($result['student']->studentEnrollments->first())
                                            {{ $result['student']->studentEnrollments->first()->batch->batch_id ?? 'N/A' }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $result['total_credits'] ?? 0 }}</td>
                                    <td>
                                        <span class="badge bg-{{ ($result['degree_gpa'] ?? 0) >= 3.0 ? 'success' : (($result['degree_gpa'] ?? 0) >= 2.0 ? 'warning' : 'danger') }}">
                                            {{ number_format($result['degree_gpa'] ?? 0, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ ($result['passed'] ?? false) ? 'success' : 'danger' }}">
                                            {{ ($result['passed'] ?? false) ? 'Pass' : 'Fail' }}
                                        </span>
                                        @if(isset($result['passed_courses']) && isset($result['total_courses']))
                                            <br><small class="text-muted">{{ $result['passed_courses'] }}/{{ $result['total_courses'] }} courses</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($result['repeat_courses']))
                                            @foreach($result['repeat_courses'] as $course)
                                                <span class="badge bg-warning me-1">{{ $course->title }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">None</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="showStudentDetails({{ $degree->id }}, 0, {{ $result['student']->id }})">
                                            <i class="fas fa-eye"></i> Details
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary Statistics -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0">{{ count($results) }}</h4>
                                        <p class="mb-0">Total Students</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0">{{ collect($results)->where('passed', true)->count() }}</h4>
                                        <p class="mb-0">Passed</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-check-circle fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0">{{ collect($results)->where('passed', false)->count() }}</h4>
                                        <p class="mb-0">Failed</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-times-circle fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0">{{ number_format(collect($results)->avg('degree_gpa'), 2) }}</h4>
                                        <p class="mb-0">Average GPA</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-chart-line fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Student Details Modal -->
    <div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-labelledby="studentDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentDetailsModalLabel">Student Degree Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="studentDetailsContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading student details...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showStudentDetails(degreeId, semesterId, studentId) {
    // Show loading state
    document.getElementById('studentDetailsContent').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading student details...</p>
        </div>
    `;
    
    var modal = new bootstrap.Modal(document.getElementById('studentDetailsModal'));
    modal.show();
    
    // Fetch student details via AJAX
    fetch(`/admin/results/student-details/${degreeId}/${semesterId}/${studentId}`)
        .then(response => response.json())
        .then(data => {
            let content = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Student Information</h6>
                        <p><strong>Name:</strong> ${data.student.user.name || 'N/A'}</p>
                        <p><strong>Student ID:</strong> ${data.student.student_id || 'N/A'}</p>
                        <p><strong>Email:</strong> ${data.student.user.email || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Degree Performance</h6>
                        <p><strong>Total Credits:</strong> ${data.total_credits || 0}</p>
                        <p><strong>Degree GPA:</strong> <span class="badge bg-${(data.degree_gpa || 0) >= 3.0 ? 'success' : ((data.degree_gpa || 0) >= 2.0 ? 'warning' : 'danger')}">${(data.degree_gpa || 0).toFixed(2)}</span></p>
                        <p><strong>Status:</strong> <span class="badge bg-${data.passed ? 'success' : 'danger'}">${data.passed ? 'Pass' : 'Fail'}</span></p>
                        <p><strong>Courses Passed:</strong> ${data.passed_courses || 0}/${data.total_courses || 0}</p>
                    </div>
                </div>
                
                <hr>
                
                <h6>Semester Breakdown</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Semester</th>
                                <th>Credits</th>
                                <th>GPA</th>
                                <th>Status</th>
                                <th>Courses Passed</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            if (data.semester_results && Object.keys(data.semester_results).length > 0) {
                Object.entries(data.semester_results).forEach(([semester, result]) => {
                    content += `
                        <tr>
                            <td>${semester}</td>
                            <td>${result.total_credits || 0}</td>
                            <td><span class="badge bg-${(result.semester_gpa || 0) >= 3.0 ? 'success' : ((result.semester_gpa || 0) >= 2.0 ? 'warning' : 'danger')}">${(result.semester_gpa || 0).toFixed(2)}</span></td>
                            <td><span class="badge bg-${result.passed ? 'success' : 'danger'}">${result.passed ? 'Pass' : 'Fail'}</span></td>
                            <td>${result.passed_courses || 0}/${result.total_courses || 0}</td>
                        </tr>
                    `;
                });
            } else {
                content += '<tr><td colspan="5" class="text-center text-muted">No semester data available</td></tr>';
            }
            
            content += `
                        </tbody>
                    </table>
                </div>
            `;
            
            document.getElementById('studentDetailsContent').innerHTML = content;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('studentDetailsContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <h6>Error Loading Details</h6>
                        <p class="text-muted">Unable to load student details. Please try again.</p>
                    </div>
                </div>
            `;
        });
}
</script>
@endpush
