@extends('layouts.admin')

@section('title', 'Batches Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Batches Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Batches</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <!-- Search and Filter Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Search & Filter</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.batches.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Search batches...">
                        </div>
                        <div class="col-md-3">
                            <label for="degree_filter" class="form-label">Degree</label>
                            <select class="form-select" id="degree_filter" name="degree_filter">
                                <option value="">All Degrees</option>
                                @foreach($degrees as $degree)
                                    <option value="{{ $degree->id }}" {{ request('degree_filter') == $degree->id ? 'selected' : '' }}>
                                        {{ $degree->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="per_page" class="form-label">Per Page</label>
                            <select class="form-select" id="per_page" name="per_page">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="{{ route('admin.batches.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Batches Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Batches</h5>
                    <a href="{{ route('admin.batches.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Batch
                    </a>
                </div>
                <div class="card-body">
                    @if($batches->isEmpty())
                        <div class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <h5>No batches found</h5>
                                <p>Create your first batch to start organizing students.</p>
                                <a href="{{ route('admin.batches.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create First Batch
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th># ID</th>
                                        <th><i class="fas fa-id-card"></i> BATCH ID</th>
                                        <th><i class="fas fa-graduation-cap"></i> DEGREE</th>
                                        <th><i class="fas fa-calendar"></i> CREATED AT</th>
                                        <th><i class="fas fa-cogs"></i> ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($batches as $batch)
                                        <tr>
                                            <td>
                                                <span class="badge bg-secondary rounded-pill">{{ $batch->id }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-id-card"></i> {{ $batch->batch_id }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-graduation-cap text-primary me-2"></i>
                                                    <div>
                                                        @if($batch->degree)
                                                            <div class="fw-bold">{{ $batch->degree->name }}</div>
                                                            <small class="text-muted">{{ $batch->degree->duration_years }} Year(s)</small>
                                                        @else
                                                            <div class="fw-bold text-muted">No Degree</div>
                                                            <small class="text-muted">Standalone Courses Only</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <small>{{ $batch->created_at->format('M d, Y') }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <!-- Course Management Button - Primary Action -->
                                                    <a href="{{ route('admin.batches.courses.index', $batch) }}" 
                                                       class="btn btn-sm btn-primary" 
                                                       title="Manage Courses">
                                                        <i class="fas fa-book"></i> Courses
                                                    </a>
                                                    
                                                    <!-- Edit Button -->
                                                    <a href="{{ route('admin.batches.edit', $batch) }}" 
                                                       class="btn btn-sm btn-outline-warning" 
                                                       title="Edit Batch">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <!-- Delete Button -->
                                                    <form action="{{ route('admin.batches.destroy', $batch) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-danger" 
                                                                title="Delete Batch"
                                                                onclick="return confirm('Are you sure you want to delete this batch?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $batches->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection