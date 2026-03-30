<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Panel - Education Management System</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Pagination CSS -->
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            --secondary-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --success-gradient: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            --info-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            --dark-gradient: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            --sidebar-bg: linear-gradient(180deg, #1e293b 0%, #0f172a 50%, #020617 100%);
            --card-shadow: 0 10px 30px rgba(0,0,0,0.1);
            --border-radius: 15px;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        /* CSS Reset for Layout */
        * {
            box-sizing: border-box;
        }

        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Modern Navbar */
        .navbar-modern {
            background: var(--primary-gradient);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: none;
            padding: 1rem 0;
        }

        .navbar-brand-modern {
            font-size: 1.5rem;
            font-weight: 700;
            color: white !important;
            text-decoration: none;
        }

        .nav-link-modern {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link-modern:hover {
            color: white !important;
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        .nav-link-modern.active {
            background: rgba(255,255,255,0.2);
            color: white !important;
        }

        /* Sidebar Styles */
        .sidebar-modern {
            background: var(--sidebar-bg);
            min-height: 100vh;
            height: 100vh;
            width: 280px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            text-align: center;
            padding: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-modern .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .sidebar-modern .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }

        .sidebar-modern .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.15);
            border-right: 3px solid #06b6d4;
        }

        .sidebar-modern .nav-link i {
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
        }

        /* Cards */
        .stats-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .stats-card.primary {
            background: var(--primary-gradient);
            color: white;
        }

        .stats-card.success {
            background: var(--success-gradient);
            color: white;
        }

        .stats-card.info {
            background: var(--info-gradient);
            color: white;
        }

        .stats-card.warning {
            background: var(--warning-gradient);
            color: white;
        }

        .stats-icon {
            font-size: 2.5rem;
            opacity: 0.8;
            margin-bottom: 1rem;
        }

        /* Content Cards */
        .content-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: none;
            margin-bottom: 2rem;
        }

        .content-card .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid #dee2e6;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 1.5rem;
        }

        .content-card .card-body {
            padding: 2rem;
        }

        /* Buttons */
        .btn-modern {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .btn-primary-modern {
            background: var(--primary-gradient);
            color: white;
        }

        .btn-success-modern {
            background: var(--success-gradient);
            color: white;
        }

        .btn-info-modern {
            background: var(--info-gradient);
            color: white;
        }

        .btn-warning-modern {
            background: var(--warning-gradient);
            color: white;
        }

        /* Tables */
        .table-modern {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .table-modern thead {
            background: var(--primary-gradient);
            color: white;
        }

        .table-modern thead th {
            border: none;
            font-weight: 600;
            padding: 1rem;
        }

        .table-modern tbody td {
            padding: 1rem;
            border-color: #f1f3f4;
            vertical-align: middle;
        }

        .table-modern tbody tr:hover {
            background: #f8f9fa;
        }

        /* Badges */
        .badge-modern {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar-modern {
                top: 0;
                height: 100vh;
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }

            .sidebar-modern.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .stats-card {
                margin-bottom: 1rem;
            }

            .navbar-modern {
                padding: 0.5rem 0;
            }

            .navbar-brand-modern {
                font-size: 1.2rem;
            }
        }

        /* Fix for navbar toggler */
        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2833, 37, 41, 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Fix dropdown positioning */
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        /* Fix avatar styling */
        .avatar-sm {
            width: 32px;
            height: 32px;
        }

        /* Prevent layout shifts */
        .navbar-modern {
            position: relative;
            z-index: 1030;
        }

        .sidebar-modern {
            z-index: 1020;
        }

        /* Fix dropdown z-index issues */
        .dropdown-menu {
            z-index: 1050;
        }

        /* Prevent text overflow */
        .nav-link-modern {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Fix button styling */
        .btn-outline-light {
            border-color: rgba(255,255,255,0.3);
            color: rgba(255,255,255,0.8);
        }

        .btn-outline-light:hover {
            background-color: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.5);
            color: white;
        }

        /* Animations */
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Loading States */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Custom Modal System - Bypass Bootstrap */
        .custom-modal {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            z-index: 999999 !important;
            display: none !important;
            background: rgba(0, 0, 0, 0.1) !important;
        }

        .custom-modal.show {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .custom-modal-dialog {
            position: relative !important;
            width: auto !important;
            max-width: 90% !important;
            margin: 0 !important;
            z-index: 1000000 !important;
        }

        .custom-modal-content {
            position: relative !important;
            background: white !important;
            border-radius: var(--border-radius) !important;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3) !important;
            border: none !important;
            z-index: 1000001 !important;
        }

        .custom-modal-header {
            background: var(--primary-gradient) !important;
            color: white !important;
            border: none !important;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 25px 30px !important;
            font-weight: 600 !important;
            font-size: 1.1rem !important;
        }

        .custom-modal-body {
            padding: 30px 35px !important;
        }

        .custom-modal-footer {
            padding: 20px 30px !important;
            border-top: 1px solid #e9ecef !important;
            background: #f8f9fa !important;
            border-radius: 0 0 var(--border-radius) var(--border-radius) !important;
        }

        /* Allow Bootstrap modals to work properly */
        .modal {
            display: none;
        }

        .modal.show {
            display: block !important;
        }

        .modal-backdrop {
            display: none;
        }

        .modal-content {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .modal-title {
            font-weight: 600;
        }

        .btn-close-white {
            filter: invert(1);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <!-- Modern Navbar -->
        <nav class="navbar navbar-expand-lg navbar-modern">
            <div class="container-fluid px-4">
                <!-- Mobile Menu Button -->
                <button class="navbar-toggler d-lg-none" type="button" id="sidebarToggle">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navbar Brand -->
                <a class="navbar-brand-modern" href="{{ route('student.dashboard') }}">
                    <i class="fas fa-graduation-cap me-2"></i>
                    Student Portal
                </a>

                <!-- Right Side Navigation -->
                <div class="navbar-nav ms-auto d-flex flex-row">
                    <!-- Notifications -->
                    <div class="nav-item dropdown me-3">
                        <a class="nav-link-modern dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            <span class="badge bg-danger rounded-pill">3</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-file-alt me-2"></i>New Assignment Posted</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-calendar me-2"></i>Exam Tomorrow</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-money-bill me-2"></i>Payment Due</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">View All Notifications</a></li>
                        </ul>
                    </div>

                    <!-- User Menu -->
                    <div class="nav-item dropdown">
                        <a class="nav-link-modern dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <i class="fas fa-user text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ Auth::user()->name ?? 'Student' }}</div>
                                    <small class="text-white-50">Student</small>
                                </div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.settings') }}"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Sidebar -->
        <x-student-sidebar />
        
        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Stripe JS -->
    <script src="https://js.stripe.com/v3/"></script>

    <!-- Modal Fix Script - Simplified -->
    <script>
        // Simplified modal handling
        document.addEventListener('DOMContentLoaded', function() {
            // Global backdrop removal
            setInterval(() => {
                document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                    backdrop.remove();
                });
            }, 100);
            
            // Override modal events to remove backdrop
            document.addEventListener('show.bs.modal', function(event) {
                setTimeout(() => {
                    // Remove backdrop
                    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                        backdrop.remove();
                    });
                }, 0);
            });
        });
    </script>

    <!-- Custom JS -->
    <script>
        // Initialize Stripe safely
        let stripe = null;
        try {
            if (typeof Stripe !== 'undefined' && '{{ config("services.stripe.key") }}') {
                stripe = Stripe('{{ config("services.stripe.key") }}');
            }
        } catch (error) {
            console.warn('Stripe initialization failed:', error);
        }
        
        // Sidebar toggle for mobile - Fixed
        document.addEventListener('DOMContentLoaded', function() {
            try {
                const sidebarToggle = document.getElementById('sidebarToggle');
                const sidebar = document.querySelector('.sidebar-modern');
                
                if (sidebarToggle && sidebar) {
                    sidebarToggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        sidebar.classList.toggle('show');
                    });
                }
                
                // Close sidebar when clicking outside on mobile - Fixed
                document.addEventListener('click', function(event) {
                    if (window.innerWidth <= 768 && sidebar && sidebarToggle) {
                        if (!sidebar.contains(event.target) && 
                            !sidebarToggle.contains(event.target) && 
                            sidebar.classList.contains('show')) {
                            sidebar.classList.remove('show');
                        }
                    }
                });

                // Prevent sidebar from closing when clicking inside it
                if (sidebar) {
                    sidebar.addEventListener('click', function(event) {
                        event.stopPropagation();
                    });
                }
            } catch (error) {
                console.error('Sidebar initialization error:', error);
            }
        });

        // Auto-hide alerts - Fixed
        setTimeout(function() {
            try {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    if (alert && (alert.classList.contains('alert-success') || alert.classList.contains('alert-info'))) {
                        alert.style.transition = 'opacity 0.5s';
                        alert.style.opacity = '0';
                        setTimeout(function() {
                            if (alert && alert.parentNode) {
                                alert.remove();
                            }
                        }, 500);
                    }
                });
            } catch (error) {
                console.error('Alert handling error:', error);
            }
        }, 5000);

        // Loading states - Fixed
        function showLoading(element) {
            try {
                if (element && element.classList) {
                    element.classList.add('loading');
                }
            } catch (error) {
                console.error('Show loading error:', error);
            }
        }

        function hideLoading(element) {
            try {
                if (element && element.classList) {
                    element.classList.remove('loading');
                }
            } catch (error) {
                console.error('Hide loading error:', error);
            }
        }

        // Confirm delete actions - Fixed
        document.addEventListener('click', function(event) {
            try {
                if (event.target && (event.target.classList.contains('btn-delete') || event.target.closest('.btn-delete'))) {
                    if (!confirm('Are you sure you want to delete this item?')) {
                        event.preventDefault();
                    }
                }
            } catch (error) {
                console.error('Delete confirmation error:', error);
            }
        });

        // Error handling for dropdowns
        document.addEventListener('DOMContentLoaded', function() {
            try {
                // Initialize Bootstrap dropdowns safely
                const dropdownElements = document.querySelectorAll('[data-bs-toggle="dropdown"]');
                dropdownElements.forEach(function(element) {
                    if (element && typeof bootstrap !== 'undefined') {
                        new bootstrap.Dropdown(element);
                    }
                });
            } catch (error) {
                console.error('Dropdown initialization error:', error);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>

