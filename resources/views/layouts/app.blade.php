<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LMS') – Learning Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #2c3e50; }
        .sidebar .nav-link { color: #bdc3c7; padding: 0.75rem 1rem; border-radius: 0.375rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); }
        .sidebar .brand { color: #fff; font-size: 1.25rem; font-weight: 700; padding: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .main-content { min-height: 100vh; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); }
        .stat-card { border-left: 4px solid; }
        .badge-role-admin { background-color: #dc3545; }
        .badge-role-instructor { background-color: #0d6efd; }
        .badge-role-student { background-color: #198754; }
    </style>
</head>
<body>
<div class="d-flex">
    @auth
    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column p-3" style="width:240px; min-width:240px;">
        <div class="brand mb-3"><i class="bi bi-mortarboard-fill me-2"></i>EduLMS</div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">
                    <i class="bi bi-book me-2"></i>Courses
                </a>
            </li>
            @if(!auth()->user()->isInstructor())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}" href="{{ route('enrollments.index') }}">
                    <i class="bi bi-journal-check me-2"></i>Enrollments
                </a>
            </li>
            @endif
            @if(auth()->user()->isInstructor() || auth()->user()->isAdmin())
            <li class="nav-item">
                <a class="nav-link" href="{{ route('courses.create') }}">
                    <i class="bi bi-plus-circle me-2"></i>New Course
                </a>
            </li>
            @endif
        </ul>
        <div class="mt-auto pt-3 border-top border-secondary">
            <div class="text-white-50 small mb-2">
                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                <span class="badge badge-role-{{ auth()->user()->role }} ms-1">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100 text-white">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </nav>
    @endauth

    <!-- Main content -->
    <main class="main-content flex-grow-1 p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
