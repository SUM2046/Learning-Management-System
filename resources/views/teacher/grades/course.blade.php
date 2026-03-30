@extends('layouts.teacher')

@section('title', 'Course Grades - ' . $course->title)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('teacher.grades.index') }}">Grades & Results</a></li>
                        <li class="breadcrumb-item active">{{ $course->title }}</li>
                    </ol>
                </div>
                <h4 class="page-title">Course Grades - {{ $course->title }}</h4>
            </div>
        </div>
    </div>

    <!-- Course Information -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Course Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <h6>Course Name</h6>
                            <p class="text-muted">{{ $course->title }}</p>
                        </div>
                        <div class="col-md-3">
                            <h6>Course Code</h6>
                            <p class="text-muted">{{ $course->code ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-3">
                            <h6>Credits</h6>
                            <p class="text-muted">{{ $course->credits ?? 0 }}</p>
                        </div>
                        <div class="col-md-3">
                            <h6>Total Marks</h6>
                            <p class="text-muted"><strong>100 marks</strong> (40 from assignments + 60 from exams)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assignments and Exams Summary -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Assignments (40 marks)</h4>
                </div>
                <div class="card-body">
                    @if($assignments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Assignment</th>
                                        <th>Max Points</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assignments as $assignment)
                                    <tr>
                                        <td>{{ $assignment->title }}</td>
                                        <td>{{ $assignment->max_points }}</td>
                                        <td>{{ $assignment->due_date ? $assignment->due_date->format('M d, Y') : 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $assignment->status === 'published' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($assignment->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No assignments created yet.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Exams (60 marks)</h4>
                </div>
                <div class="card-body">
                    @if($exams->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Exam</th>
                                        <th>Max Points</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($exams as $exam)
                                    <tr>
                                        <td>{{ $exam->title }}</td>
                                        <td>{{ $exam->max_points }}</td>
                                        <td>{{ $exam->start_time ? $exam->start_time->format('M d, Y') : 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $exam->status === 'published' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($exam->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No exams created yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Student Grades -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="header-title">Student Grades</h4>
                            <p class="text-muted mb-0">Individual student performance breakdown</p>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-8">
                                    <form method="GET" action="{{ route('teacher.grades.course', $course) }}" class="d-flex">
                                        <input type="text" name="search" class="form-control" placeholder="Search by name or student ID..." value="{{ $search ?? '' }}">
                                        <button type="submit" class="btn btn-primary ms-2">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if($search ?? false)
                                            <a href="{{ route('teacher.grades.course', $course) }}" class="btn btn-secondary ms-1">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </form>
                                </div>
                                <div class="col-md-4">
                                    <form method="GET" action="{{ route('teacher.grades.course', $course) }}" class="d-flex">
                                        @if($search ?? false)
                                            <input type="hidden" name="search" value="{{ $search }}">
                                        @endif
                                        <select name="per_page" class="form-select" onchange="this.form.submit()">
                                            <option value="10" {{ ($paginator->perPage() == 10) ? 'selected' : '' }}>10 per page</option>
                                            <option value="20" {{ ($paginator->perPage() == 20) ? 'selected' : '' }}>20 per page</option>
                                            <option value="50" {{ ($paginator->perPage() == 50) ? 'selected' : '' }}>50 per page</option>
                                            <option value="100" {{ ($paginator->perPage() == 100) ? 'selected' : '' }}>100 per page</option>
                                        </select>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($paginator->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-centered table-striped dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Assignment Marks</th>
                                        <th>Exam Marks</th>
                                        <th>Total Marks</th>
                                        <th>Grade</th>
                                        <th>GPA</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($paginator as $studentId => $data)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-soft-primary rounded me-3">
                                                    <span class="avatar-title bg-primary text-white font-16">
                                                        {{ substr($data['student']->user->name, 0, 2) }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <h5 class="m-0 font-14">{{ $data['student']->user->name }}</h5>
                                                    <p class="mb-0 text-muted">{{ $data['student']->student_id ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-info" style="width: {{ ($data['assignment_marks'] / 40) * 100 }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ number_format($data['assignment_marks'], 1) }}/40</small>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-warning" style="width: {{ ($data['exam_marks'] / 60) * 100 }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ number_format($data['exam_marks'], 1) }}/60</small>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-{{ $data['overall_percentage'] >= 70 ? 'success' : ($data['overall_percentage'] >= 50 ? 'warning' : 'danger') }}" 
                                                     style="width: {{ $data['overall_percentage'] }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ number_format($data['overall_percentage'], 1) }}/100</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $data['overall_percentage'] >= 70 ? 'success' : ($data['overall_percentage'] >= 50 ? 'warning' : 'danger') }}">
                                                {{ $data['overall_letter'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $data['overall_gpa'] >= 3.0 ? 'success' : ($data['overall_gpa'] >= 2.0 ? 'warning' : 'danger') }}">
                                                {{ number_format($data['overall_gpa'], 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $data['passed'] ? 'success' : 'danger' }}">
                                                {{ $data['passed'] ? 'Pass' : 'Fail' }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="showStudentDetails({{ $data['student']->id }})">
                                                <i class="fas fa-eye"></i> Details
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="text-muted">
                                    Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} entries
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-end">
                                    {{ $paginator->links() }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <h5>No Students Found</h5>
                                <p>No students are enrolled in this course yet.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Grade Breakdown Modal -->
    <div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-labelledby="studentDetailsModalLabel" aria-hidden="true" data-bs-backdrop="false" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentDetailsModalLabel">Student Grade Breakdown</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="studentDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showStudentDetails(studentId) {
    // Show loading state
    document.getElementById('studentDetailsContent').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading student details...</p>
        </div>
    `;
    
    // Remove any existing modal backdrops
    const existingBackdrops = document.querySelectorAll('.modal-backdrop');
    existingBackdrops.forEach(backdrop => backdrop.remove());
    
    var modal = new bootstrap.Modal(document.getElementById('studentDetailsModal'), {
        backdrop: false,
        keyboard: false
    });
    modal.show();
    
    // Ensure no backdrop is created
    setTimeout(() => {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => backdrop.remove());
    }, 100);
    
    // Fetch student details via AJAX
    const url = `{{ route('teacher.grades.student-details', [$course->id, 'STUDENT_PLACEHOLDER']) }}`.replace('STUDENT_PLACEHOLDER', studentId);
    
    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            
            // Check if student and user data exist
            if (!data.student || !data.student.user) {
                throw new Error('Student or user data is missing');
            }
            
            let content = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Student Information</h6>
                        <p><strong>Name:</strong> ${data.student.user.name || 'N/A'}</p>
                        <p><strong>Student ID:</strong> ${data.student.student_id || 'N/A'}</p>
                        <p><strong>Email:</strong> ${data.student.user.email || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Overall Performance</h6>
                        <p><strong>Assignment Marks:</strong> ${(data.assignmentMarks || 0).toFixed(1)}/40</p>
                        <p><strong>Exam Marks:</strong> ${(data.examMarks || 0).toFixed(1)}/60</p>
                        <p><strong>Total:</strong> ${(data.overallPercentage || 0).toFixed(1)}/100</p>
                        <p><strong>Grade:</strong> <span class="badge bg-${(data.overallPercentage || 0) >= 70 ? 'success' : ((data.overallPercentage || 0) >= 50 ? 'warning' : 'danger')}">${data.overallLetter || 'N/A'}</span></p>
                        <p><strong>GPA:</strong> <span class="badge bg-${(data.overallGPA || 0) >= 3.0 ? 'success' : ((data.overallGPA || 0) >= 2.0 ? 'warning' : 'danger')}">${(data.overallGPA || 0).toFixed(2)}</span></p>
                        <p><strong>Status:</strong> <span class="badge bg-${data.passed ? 'success' : 'danger'}">${data.passed ? 'Pass' : 'Fail'}</span></p>
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>Assignment Breakdown</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Assignment</th>
                                        <th>Max Points</th>
                                        <th>Grade</th>
                                        <th>Letter</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;
            
            if (data.assignmentGrades && data.assignmentGrades.length > 0) {
                data.assignmentGrades.forEach(grade => {
                    content += `
                        <tr>
                            <td>${grade.assignment.title || 'N/A'}</td>
                            <td>${grade.max_points || 0}</td>
                            <td>${grade.grade ? grade.grade : 'N/A'}</td>
                            <td><span class="badge bg-${grade.grade ? (grade.percentage >= 70 ? 'success' : (grade.percentage >= 50 ? 'warning' : 'danger')) : 'secondary'}">${grade.letter || 'N/A'}</span></td>
                        </tr>
                    `;
                });
            } else {
                content += '<tr><td colspan="4" class="text-center text-muted">No assignments found</td></tr>';
            }
            
            content += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Exam Breakdown</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Exam</th>
                                        <th>Max Points</th>
                                        <th>Grade</th>
                                        <th>Letter</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;
            
            if (data.examGrades && data.examGrades.length > 0) {
                data.examGrades.forEach(grade => {
                    content += `
                        <tr>
                            <td>${grade.exam.title || 'N/A'}</td>
                            <td>${grade.max_points || 0}</td>
                            <td>${grade.grade ? grade.grade : 'N/A'}</td>
                            <td><span class="badge bg-${grade.grade ? (grade.percentage >= 70 ? 'success' : (grade.percentage >= 50 ? 'warning' : 'danger')) : 'secondary'}">${grade.letter || 'N/A'}</span></td>
                        </tr>
                    `;
                });
            } else {
                content += '<tr><td colspan="4" class="text-center text-muted">No exams found</td></tr>';
            }
            
            content += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('studentDetailsContent').innerHTML = content;
        })
        .catch(error => {
            console.error('Error:', error);
            console.error('Error details:', error.message);
            document.getElementById('studentDetailsContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <h6>Error Loading Details</h6>
                        <p class="text-muted">Unable to load student details. Please try again.</p>
                        <small class="text-muted">Error: ${error.message}</small>
                    </div>
                </div>
            `;
        });
}
</script>

@endsection
