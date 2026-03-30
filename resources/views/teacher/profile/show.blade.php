@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>
                    <i class="fas fa-user-circle"></i>My Profile
                </h1>
                <p class="text-muted mb-0">View and manage your personal information</p>
            </div>
            <div>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>Edit Profile
                </a>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Profile Picture Section -->
        <div class="col-lg-4 mb-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-camera me-2"></i>Profile Picture
                    </h5>
                </div>
                <div class="card-body-modern text-center">
                    <div class="profile-avatar mb-3">
                        @if($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" alt="Profile Picture" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                <span class="text-white fw-bold" style="font-size: 2rem;">{{ substr($user->name, 0, 2) }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <h5 class="mb-2">{{ $user->name }}</h5>
                    <span class="badge bg-primary mb-3">
                        <i class="fas fa-user me-1"></i>{{ strtoupper($user->role) }}
                    </span>
                    
                    @if(!$user->phone || !$user->date_of_birth || !$user->address)
                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>Profile Incomplete
                        </div>
                    @endif
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </a>
                        <a href="{{ route('teacher.settings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-cog me-2"></i>Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Personal Information
                    </h5>
                </div>
                <div class="card-body-modern">
                    <!-- Basic Information -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-user me-2"></i>Basic Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">FULL NAME</label>
                                <div class="form-control-plaintext">{{ $user->name ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">EMAIL ADDRESS</label>
                                <div class="form-control-plaintext">{{ $user->email ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PHONE NUMBER</label>
                                <div class="form-control-plaintext">{{ $user->phone ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">DATE OF BIRTH</label>
                                <div class="form-control-plaintext">{{ $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('M d, Y') : 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">GENDER</label>
                                <div class="form-control-plaintext">{{ $user->gender ? ucfirst($user->gender) : 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">BIO</label>
                                <div class="form-control-plaintext">{{ $user->bio ?? 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>Address Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ADDRESS</label>
                                <div class="form-control-plaintext">{{ $user->address ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">CITY</label>
                                <div class="form-control-plaintext">{{ $user->city ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">STATE</label>
                                <div class="form-control-plaintext">{{ $user->state ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">COUNTRY</label>
                                <div class="form-control-plaintext">{{ $user->country ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">POSTAL CODE</label>
                                <div class="form-control-plaintext">{{ $user->postal_code ?? 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Teacher Specific Information -->
                    @if($user->teacher)
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Teacher Information
                            </h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">DEPARTMENT</label>
                                    <div class="form-control-plaintext">{{ $user->teacher->department ?? 'Not provided' }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">SPECIALIZATION</label>
                                    <div class="form-control-plaintext">{{ $user->teacher->specialization ?? 'Not provided' }}</div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Social Links -->
                    @if($user->website || $user->linkedin || $user->twitter)
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-share-alt me-2"></i>Social Links
                            </h6>
                            <div class="row">
                                @if($user->website)
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">WEBSITE</label>
                                        <div class="form-control-plaintext">
                                            <a href="{{ $user->website }}" target="_blank" class="text-decoration-none">
                                                <i class="fas fa-globe me-1"></i>{{ $user->website }}
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                @if($user->linkedin)
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">LINKEDIN</label>
                                        <div class="form-control-plaintext">
                                            <a href="{{ $user->linkedin }}" target="_blank" class="text-decoration-none">
                                                <i class="fab fa-linkedin me-1"></i>{{ $user->linkedin }}
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                @if($user->twitter)
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">TWITTER</label>
                                        <div class="form-control-plaintext">
                                            <a href="{{ $user->twitter }}" target="_blank" class="text-decoration-none">
                                                <i class="fab fa-twitter me-1"></i>{{ $user->twitter }}
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Account Information -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-info me-2"></i>Account Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ACCOUNT CREATED</label>
                                <div class="form-control-plaintext">{{ $user->created_at->format('M d, Y') }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">LAST UPDATED</label>
                                <div class="form-control-plaintext">{{ $user->updated_at->format('M d, Y') }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">EMAIL VERIFIED</label>
                                <div class="form-control-plaintext">
                                    @if($user->email_verified_at)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Verified
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Not Verified
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ACCOUNT STATUS</label>
                                <div class="form-control-plaintext">
                                    <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                        <i class="fas fa-{{ $user->status === 'active' ? 'check' : 'times' }} me-1"></i>
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control-plaintext {
        padding: 0.375rem 0;
        margin-bottom: 0;
        line-height: 1.5;
        color: #6b7280;
        background-color: transparent;
        border: solid transparent;
        border-width: 1px 0;
        min-height: 1.5rem;
    }

    .profile-avatar img {
        border: 4px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .profile-avatar img:hover {
        border-color: #10b981;
        transform: scale(1.05);
    }

    .form-label {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }

    .text-primary {
        color: #10b981 !important;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge.bg-primary {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        color: white;
    }

    .badge.bg-success {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%) !important;
        color: white;
    }

    .badge.bg-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
        color: white;
    }

    .badge.bg-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
        color: white;
    }
</style>
@endsection


