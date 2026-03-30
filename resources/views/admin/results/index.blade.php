@extends('layouts.admin')

@section('title', 'Results Management')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Results Management</li>
                    </ol>
                </div>
                <h4 class="page-title">Results Management</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Generate Results</h4>
                    <p class="text-muted mb-0">Generate semester, year, or complete degree results</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Semester Results -->
                        <div class="col-md-4">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-calendar-alt me-2"></i>Semester Results
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('admin.results.semester') }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="semester_degree" class="form-label">Degree</label>
                                            <select class="form-select" id="semester_degree" name="degree_id" required>
                                                <option value="">Select Degree</option>
                                                @foreach($degrees as $degree)
                                                    <option value="{{ $degree->id }}">{{ $degree->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="semester_id" class="form-label">Semester</label>
                                            <select class="form-select" id="semester_id" name="semester_id" required>
                                                <option value="">Select Semester</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="semester_batch" class="form-label">Batch (Optional)</label>
                                            <select class="form-select" id="semester_batch" name="batch_id">
                                                <option value="">All Batches</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-calculator me-2"></i>Generate Semester Results
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Year Results -->
                        <div class="col-md-4">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-calendar-year me-2"></i>Year Results
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('admin.results.year') }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="year_degree" class="form-label">Degree</label>
                                            <select class="form-select" id="year_degree" name="degree_id" required>
                                                <option value="">Select Degree</option>
                                                @foreach($degrees as $degree)
                                                    <option value="{{ $degree->id }}">{{ $degree->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="year" class="form-label">Year</label>
                                            <select class="form-select" id="year" name="year" required>
                                                <option value="">Select Year</option>
                                                <option value="1">Year 1</option>
                                                <option value="2">Year 2</option>
                                                <option value="3">Year 3</option>
                                                <option value="4">Year 4</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="year_batch" class="form-label">Batch (Optional)</label>
                                            <select class="form-select" id="year_batch" name="batch_id">
                                                <option value="">All Batches</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="fas fa-calculator me-2"></i>Generate Year Results
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Degree Results -->
                        <div class="col-md-4">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-white">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-graduation-cap me-2"></i>Degree Results
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('admin.results.degree') }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="degree_degree" class="form-label">Degree</label>
                                            <select class="form-select" id="degree_degree" name="degree_id" required>
                                                <option value="">Select Degree</option>
                                                @foreach($degrees as $degree)
                                                    <option value="{{ $degree->id }}">{{ $degree->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="degree_batch" class="form-label">Batch (Optional)</label>
                                            <select class="form-select" id="degree_batch" name="batch_id">
                                                <option value="">All Batches</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-warning w-100">
                                            <i class="fas fa-calculator me-2"></i>Generate Degree Results
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-primary-subtle">
                                <span class="avatar-title rounded-circle bg-primary text-white font-size-18">
                                    <i class="fas fa-graduation-cap"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-medium text-muted mb-0">Total Degrees</p>
                            <h4 class="mb-0">{{ $degrees->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-success-subtle">
                                <span class="avatar-title rounded-circle bg-success text-white font-size-18">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-medium text-muted mb-0">Total Semesters</p>
                            <h4 class="mb-0">{{ $semesters->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-info-subtle">
                                <span class="avatar-title rounded-circle bg-info text-white font-size-18">
                                    <i class="fas fa-users"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-medium text-muted mb-0">Total Students</p>
                            <h4 class="mb-0">{{ \App\Models\Student::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded-circle bg-warning-subtle">
                                <span class="avatar-title rounded-circle bg-warning text-white font-size-18">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-medium text-muted mb-0">Total Teachers</p>
                            <h4 class="mb-0">{{ \App\Models\Teacher::count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load batches and semesters when degree is selected
    const degreeSelects = ['semester_degree', 'year_degree', 'degree_degree'];
    const batchSelects = ['semester_batch', 'year_batch', 'degree_batch'];
    const semesterSelect = document.getElementById('semester_id');
    
    degreeSelects.forEach((degreeSelect, index) => {
        const select = document.getElementById(degreeSelect);
        const batchSelect = document.getElementById(batchSelects[index]);
        
        select.addEventListener('change', function() {
            const degreeId = this.value;
            batchSelect.innerHTML = '<option value="">All Batches</option>';
            
            // Clear semester dropdown for semester form
            if (degreeSelect === 'semester_degree') {
                semesterSelect.innerHTML = '<option value="">Select Semester</option>';
            }
            
            if (degreeId) {
                // Load batches
                fetch(`/admin/batches/by-degree/${degreeId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(batch => {
                            const option = document.createElement('option');
                            option.value = batch.id;
                            option.textContent = batch.name;
                            batchSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error loading batches:', error));
                
                // Load semesters for semester form
                if (degreeSelect === 'semester_degree') {
                    fetch(`/admin/semesters/by-degree/${degreeId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(semester => {
                                const option = document.createElement('option');
                                option.value = semester.id;
                                option.textContent = `${semester.name} (Year ${semester.year})`;
                                semesterSelect.appendChild(option);
                            });
                        })
                        .catch(error => console.error('Error loading semesters:', error));
                }
            }
        });
    });

    // Auto-load if a degree is preselected
    const preselectedSemesterDegree = document.getElementById('semester_degree');
    if (preselectedSemesterDegree && preselectedSemesterDegree.value) {
        preselectedSemesterDegree.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection

