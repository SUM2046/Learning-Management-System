@props(['currentRoute' => ''])

<!-- Modern Sidebar -->
<nav id="sidebar" class="sidebar-modern">
    <div class="position-sticky pt-4 px-3 d-flex flex-column h-100">
        <!-- Sidebar Brand -->
        <div class="text-center mb-4">
            <div class="sidebar-brand">
                <i class="fas fa-graduation-cap fa-2x text-white mb-2"></i>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="fas fa-users"></i>
                    <span>Manage Users</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.degrees.*') ? 'active' : '' }}" href="{{ route('admin.degrees.index') }}">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Degrees</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.semesters.*') ? 'active' : '' }}" href="{{ route('admin.semesters.index') }}">
                    <i class="fas fa-clock"></i>
                    <span>Semesters</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.batches.*') ? 'active' : '' }}" href="{{ route('admin.batches.index') }}">
                    <i class="fas fa-users-cog"></i>
                    <span>Batches</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.batches.courses.*') ? 'active' : '' }}" href="#" onclick="showBatchCourseManagement()">
                    <i class="fas fa-book-open"></i>
                    <span>Batch Courses</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}">
                    <i class="fas fa-book"></i>
                    <span>Courses</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.modules.*') ? 'active' : '' }}" href="{{ route('admin.modules.index') }}">
                    <i class="fas fa-folder"></i>
                    <span>Modules</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.lessons.*') ? 'active' : '' }}" href="{{ route('admin.lessons.index') }}">
                    <i class="fas fa-play-circle"></i>
                    <span>Lessons</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.timetables.*') ? 'active' : '' }}" href="{{ route('admin.timetables.index') }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Timetable Management</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.enrollments.*') ? 'active' : '' }}" href="{{ route('admin.enrollments.index') }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Enrollments</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.results.*') ? 'active' : '' }}" href="{{ route('admin.results.index') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Results Management</span>
                </a>
            </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">
                                <i class="fas fa-credit-card"></i>
                                <span>Payments</span>
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link {{ request()->routeIs('admin.payments.pending-approvals') ? 'active' : '' }}" href="{{ route('admin.payments.pending-approvals') }}">
                                <i class="fas fa-clock text-warning"></i>
                                <span>Pending Approvals</span>
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link {{ request()->routeIs('admin.installment-plans.*') ? 'active' : '' }}" href="{{ route('admin.installment-plans.index') }}">
                                <i class="fas fa-calendar-check"></i>
                                <span>Installment Plans</span>
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link {{ request()->routeIs('admin.payments.overview') ? 'active' : '' }}" href="{{ route('admin.payments.overview') }}">
                                <i class="fas fa-users"></i>
                                <span>Payment Overview</span>
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link {{ request()->routeIs('admin.payments.overdue') ? 'active' : '' }}" href="{{ route('admin.payments.overdue') }}">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Overdue Payments</span>
                            </a>
                        </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.course-degree-semesters.*') ? 'active' : '' }}" href="{{ route('admin.course-degree-semesters.index') }}">
                    <i class="fas fa-link"></i>
                    <span>Course Assignments</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="nav-item my-3">
                <hr class="text-white-50">
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link" href="#" onclick="showSettings()">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>

        <!-- Sidebar Footer -->
        <div class="mt-auto pt-4">
            <div class="text-center">
                <div class="user-info mb-3">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px;">
                        <i class="fas fa-user text-primary"></i>
                    </div>
                    <div class="text-white">
                        <div class="fw-bold small">{{ Auth::user()->name }}</div>
                        <small class="text-white-50">{{ ucfirst(Auth::user()->role) }}</small>
                    </div>
                </div>
                <small class="text-white-50">EduAdmin v1.0</small>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar Toggle Button -->
<button class="btn btn-primary d-md-none position-fixed" id="sidebarToggle" style="top: 15px; left: 15px; z-index: 1050;">
    <i class="fas fa-bars"></i>
</button>

<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay d-md-none" id="sidebarOverlay"></div>

<style>
/* Force sidebar isolation */
.sidebar-modern {
    background: var(--sidebar-bg) !important;
    height: 100vh !important;
    width: 250px !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    z-index: 1000 !important;
    box-shadow: 4px 0 20px rgba(0,0,0,0.1) !important;
    border-right: 1px solid rgba(255,255,255,0.1) !important;
    transition: all 0.3s ease;
    scrollbar-width: thin;
    scrollbar-color: #4f46e5 rgba(255,255,255,0.1);
    scroll-behavior: smooth;
    margin: 0 !important;
    padding: 0 !important;
}

/* Custom scrollbar for sidebar */
.sidebar-modern::-webkit-scrollbar {
    width: 8px;
}

.sidebar-modern::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.05);
    border-radius: 4px;
    margin: 10px 0;
}

.sidebar-modern::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
    border-radius: 4px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.1);
}

.sidebar-modern::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #4338ca 0%, #0891b2 100%);
    transform: scale(1.1);
}

.sidebar-modern::-webkit-scrollbar-thumb:active {
    background: linear-gradient(135deg, #3730a3 0%, #0e7490 100%);
}

.sidebar-modern .nav-link {
    color: rgba(255,255,255,0.8);
    font-weight: 500;
    padding: 12px 20px;
    margin: 5px 15px;
    border-radius: var(--border-radius);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
}

        .sidebar-modern .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            transition: left 0.3s ease;
            z-index: -1;
        }

.sidebar-modern .nav-link:hover::before,
.sidebar-modern .nav-link.active::before {
    left: 0;
}

        .sidebar-modern .nav-link:hover,
        .sidebar-modern .nav-link.active {
            color: white;
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

.sidebar-modern .nav-link i {
    width: 20px;
    margin-right: 10px;
    font-size: 1.1rem;
}

.sidebar-modern .nav-link span {
    font-size: 0.95rem;
}

.sidebar-brand {
    padding: 20px 0;
    margin-bottom: 20px;
    background: rgba(255,255,255,0.05);
    border-radius: 8px;
}

.user-info {
    padding: 15px;
    background: rgba(255,255,255,0.05);
    border-radius: var(--border-radius);
    border: 1px solid rgba(255,255,255,0.1);
}

/* Mobile responsive sidebar */
@media (max-width: 768px) {
    .sidebar-modern {
        position: fixed;
        top: 0;
        left: -280px;
        width: 280px;
        height: 100vh;
        z-index: 1050;
        transition: left 0.3s ease;
        box-shadow: 4px 0 20px rgba(0,0,0,0.1);
    }

    .sidebar-modern.show {
        left: 0;
    }

    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1040;
        display: none;
    }

    .sidebar-overlay.show {
        display: block;
    }

    .main-content {
        margin-left: 0 !important;
    }
}

/* Sidebar animations */
@keyframes slideInLeft {
    from {
        transform: translateX(-100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.sidebar-modern {
    animation: slideInLeft 0.3s ease-out;
}

/* Hover effects for better UX */
.sidebar-modern .nav-link:hover {
    background: rgba(255,255,255,0.1);
}

        .sidebar-modern .nav-link.active {
            background: rgba(79, 70, 229, 0.2);
            border-left: 3px solid #4f46e5;
        }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && sidebar && sidebarOverlay) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }
});

// Placeholder functions for future features
function showSettings() {
    alert('Settings feature coming soon!');
}

function showBatchCourseManagement() {
    // Redirect to batches page where users can access course management
    window.location.href = '{{ route("admin.batches.index") }}';
}
</script>
