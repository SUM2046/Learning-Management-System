@extends('layouts.admin')

@section('content')
            <!-- Page Header -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 text-primary"><i class="fas fa-clock me-2"></i>Semesters Management</h1>
                <a href="{{ route('admin.semesters.create') }}" class="btn btn-modern btn-primary-modern">
                    <i class="fas fa-plus me-2"></i>Add Semester
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Search and Filter Section -->
            <div class="card-modern mb-4">
                <div class="card-body-modern">
                    <form method="GET" action="{{ route('admin.semesters.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Search semesters...">
                        </div>
                        <div class="col-md-2">
                            <label for="degree_filter" class="form-label">Degree</label>
                            <select class="form-control" id="degree_filter" name="degree_filter">
                                <option value="">All Degrees</option>
                                @foreach($degrees as $degree)
                                    <option value="{{ $degree->id }}" {{ request('degree_filter') == $degree->id ? 'selected' : '' }}>
                                        {{ $degree->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="semester_number_filter" class="form-label">Semester #</label>
                            <select class="form-control" id="semester_number_filter" name="semester_number_filter">
                                <option value="">All Numbers</option>
                                @for($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}" {{ request('semester_number_filter') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="per_page" class="form-label">Per Page</label>
                            <select class="form-control" id="per_page" name="per_page">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Semesters Table -->
            <div class="card-modern">
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-2"></i>ID</th>
                                    <th><i class="fas fa-clock me-2"></i>Semester Name</th>
                                    <th><i class="fas fa-sort-numeric-up me-2"></i>Semester Number</th>
                                    <th><i class="fas fa-graduation-cap me-2"></i>Degree</th>
                                    <th><i class="fas fa-calendar me-2"></i>Created At</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($semesters as $semester)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $semester->id }}</span></td>
                                        <td>
                                            <div class="fw-bold">{{ $semester->name }}</div>
                                            @if($semester->description)
                                                <small class="text-muted">{{ Str::limit($semester->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-3 py-2">
                                                <i class="fas fa-sort-numeric-up me-1"></i>
                                                {{ $semester->semester_number }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                    <i class="fas fa-graduation-cap text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $semester->degree->name }}</div>
                                                    <small class="text-muted">{{ $semester->degree->duration_years }} {{ Str::plural('Year', $semester->degree->duration_years) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $semester->created_at->format('M d, Y') }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.semesters.edit', $semester) }}" class="btn btn-sm btn-outline-secondary btn-modern" title="Edit Semester">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.semesters.destroy', $semester) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-modern" 
                                                            onclick="return confirm('Are you sure you want to delete this semester?')"
                                                            title="Delete Semester">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-clock fa-3x mb-3"></i>
                                                <h5>No semesters found</h5>
                                                <p>Start by adding your first semester to the system.</p>
                                                <a href="{{ route('admin.semesters.create') }}" class="btn btn-modern btn-primary-modern">
                                                    <i class="fas fa-plus me-2"></i>Add First Semester
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Showing {{ $semesters->firstItem() }} to {{ $semesters->lastItem() }} of {{ $semesters->total() }} results
                        </div>
                        <div>
                            {{ $semesters->links() }}
                        </div>
                    </div>
                </div>
            </div>
@endsection