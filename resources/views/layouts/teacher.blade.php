<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Teacher Panel - Education Management System</title>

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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            backdrop-filter: blur(10px);
            border-bottom: none;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 15px 0;
            z-index: 1070 !important;
            position: relative;
            width: 100%;
            margin-left: 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .navbar-brand i {
            color: white;
            margin-right: 12px;
            font-size: 1.8rem;
        }

        .navbar-brand:hover {
            color: white;
            text-decoration: none;
        }

        .navbar-nav .nav-item {
            margin: 0 5px;
        }

        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.9);
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.1);
        }

        .navbar-nav .dropdown-toggle::after {
            margin-left: 8px;
        }

        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            padding: 8px 0;
            margin-top: 8px;
            min-width: 200px;
            z-index: 1060;
            position: absolute;
        }

        .dropdown-item {
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.2s ease;
            color: #374151;
            display: flex;
            align-items: center;
        }

        .dropdown-item:hover {
            background: rgba(16, 185, 129, 0.08);
            color: #10b981;
        }

        .dropdown-item i {
            margin-right: 10px;
            width: 16px;
            text-align: center;
        }

        .dropdown-divider {
            margin: 8px 0;
            border-top: 1px solid #e5e7eb;
        }

        /* Fix dropdown button styling */
        .dropdown-item button {
            background: none;
            border: none;
            padding: 0;
            width: 100%;
            text-align: left;
            color: inherit;
            font-weight: inherit;
            display: flex;
            align-items: center;
        }

        .dropdown-item button:hover {
            background: none;
            color: inherit;
        }

        /* Sidebar styles are handled in the sidebar component */

        /* Cards */
        .card-modern {
            background: white;
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card-header-modern {
            background: var(--secondary-gradient);
            color: white;
            border: none;
            padding: 20px;
            font-weight: 600;
        }

        .card-body-modern {
            padding: 25px;
        }

        /* Statistics Cards */
        .stats-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border-left: 5px solid;
        }

        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .stats-card.primary { border-left-color: #10b981; }
        .stats-card.success { border-left-color: #22c55e; }
        .stats-card.info { border-left-color: #3b82f6; }
        .stats-card.warning { border-left-color: #f59e0b; }

        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .stats-card.primary .stats-icon { background: var(--secondary-gradient); color: white; }
        .stats-card.success .stats-icon { background: var(--success-gradient); color: white; }
        .stats-card.info .stats-icon { background: var(--info-gradient); color: white; }
        .stats-card.warning .stats-icon { background: var(--warning-gradient); color: white; }

        /* Buttons */
        .btn-modern {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-primary-modern {
            background: var(--secondary-gradient);
            color: white;
        }

        .btn-primary-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        /* Table */
        .table-modern {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .table-modern thead th {
            background: var(--secondary-gradient);
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
        }

        .table-modern tbody tr {
            transition: all 0.2s ease;
        }

        .table-modern tbody tr:hover {
            background: rgba(16, 185, 129, 0.05);
            transform: scale(1.01);
        }

        /* Enhanced Modern Styling */
        .main-content {
            background: transparent;
            min-height: calc(100vh - 76px);
            padding: 20px;
            margin-left: 250px !important;
            z-index: 1;
            position: relative;
            width: calc(100% - 250px) !important;
            box-sizing: border-box;
        }

        /* Ensure full width usage */
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        #app {
            width: 100%;
            overflow-x: hidden;
            position: relative;
        }

        /* Force layout isolation */
        .sidebar-modern {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            z-index: 1000 !important;
            width: 250px !important;
        }

        main.main-content {
            margin-left: 250px !important;
            width: calc(100% - 250px) !important;
            position: relative;
            z-index: 1;
        }

        /* Ensure dashboard cards use full width */
        .row {
            margin-left: 0;
            margin-right: 0;
        }

        .col-md-3, .col-md-4, .col-lg-3, .col-lg-4 {
            padding-left: 15px;
            padding-right: 15px;
        }

        /* Page Headers */
        .page-header {
            background: white;
            border-radius: 12px;
            padding: 30px 35px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .page-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            display: flex;
            align-items: center;
        }

        .page-header h1 i {
            margin-right: 15px;
            color: #10b981;
            font-size: 1.8rem;
        }

        .page-header .btn {
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            text-transform: none;
            letter-spacing: 0;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            transition: all 0.3s ease;
        }

        .page-header .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        /* Enhanced Cards */
        .card-modern {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .card-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .card-header-modern {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 25px 30px;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .card-body-modern {
            padding: 30px 35px;
        }

        /* Enhanced Tables */
        .table-modern {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin: 0;
            border: none;
        }

        .table-modern thead th {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 20px 25px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            position: relative;
        }

        .table-modern thead th:first-child {
            border-top-left-radius: 12px;
        }

        .table-modern thead th:last-child {
            border-top-right-radius: 12px;
        }

        .table-modern tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .table-modern tbody tr:hover {
            background: rgba(16, 185, 129, 0.03);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .table-modern tbody tr:last-child td:first-child {
            border-bottom-left-radius: 12px;
        }

        .table-modern tbody tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }

        .table-modern tbody td {
            padding: 18px 25px;
            vertical-align: middle;
            border: none;
            font-size: 0.95rem;
        }

        .table-modern tbody td:first-child {
            font-weight: 600;
            color: #495057;
        }

        /* Enhanced Buttons */
        .btn-modern {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            text-transform: none;
            letter-spacing: 0;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
            font-size: 0.9rem;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-modern:hover::before {
            left: 100%;
        }

        .btn-primary-modern {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-primary-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
            color: white;
        }

        /* Standard Bootstrap Button Overrides */
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-outline-primary {
            border: 2px solid #10b981;
            color: #10b981;
            background: transparent;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: #10b981;
            color: white;
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            border: 2px solid #6b7280;
            color: #6b7280;
            background: transparent;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            background: #6b7280;
            color: white;
            transform: translateY(-1px);
        }

        .btn-outline-danger {
            border: 2px solid #dc2626;
            color: #dc2626;
            background: transparent;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-danger:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-1px);
        }

        /* Enhanced Alerts */
        .alert {
            border: none;
            border-radius: var(--border-radius);
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }

        /* Enhanced Badges */
        .badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge.bg-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%) !important;
            color: white;
        }

        .badge.bg-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            color: white;
        }

        .badge.bg-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
            color: white;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
            color: #212529;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
            color: white;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
            color: white;
        }

        /* Enhanced Empty States */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .empty-state p {
            margin-bottom: 25px;
            font-size: 1rem;
        }

        /* Enhanced Form Controls */
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        /* Enhanced Bootstrap Modal Styling */
        .modal {
            z-index: 1055 !important;
        }

        .modal-backdrop {
            z-index: 1050 !important;
            background-color: rgba(0, 0, 0, 0.5) !important;
        }

        .modal-dialog {
            z-index: 1056 !important;
        }

        .modal-content {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: var(--secondary-gradient);
            color: white;
            border: none;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            padding: 20px 25px;
        }

        .modal-title {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .btn-close {
            filter: invert(1);
        }

        .modal-body {
            padding: 25px 30px;
        }

        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e9ecef;
            background: #f8f9fa;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
        }

        /* Aggressive Backdrop Removal */
        .modal-backdrop {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        .modal-backdrop.fade {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        .modal-backdrop.show {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        .modal-backdrop.fade.show {
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }

        /* Ensure body doesn't get modal-open class issues */
        body.modal-open {
            overflow: visible !important;
            padding-right: 0 !important;
        }

        .modal-content {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: var(--secondary-gradient);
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

        /* Enhanced Pagination */
        .pagination {
            justify-content: center;
            margin-top: 30px;
        }

        .page-link {
            border: none;
            border-radius: 8px;
            margin: 0 3px;
            padding: 10px 15px;
            color: #10b981;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: var(--secondary-gradient);
            color: white;
            transform: translateY(-2px);
        }

        .page-item.active .page-link {
            background: var(--secondary-gradient);
            color: white;
        }

        /* Enhanced Search and Filters */
        .input-group-text {
            background: var(--secondary-gradient);
            color: white;
            border: none;
            border-radius: 10px 0 0 10px;
        }

        .form-control {
            border-radius: 0 10px 10px 0;
        }

        .btn-group .btn {
            border-radius: 20px;
            margin: 0 2px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-group .btn.active {
            background: var(--secondary-gradient);
            color: white;
            transform: translateY(-1px);
        }

        /* Enhanced Dropdowns */
        .dropdown-menu {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 10px 0;
            z-index: 1060;
            position: absolute;
        }

        /* Ensure dropdowns appear above all content */
        .dropdown {
            position: relative;
        }

        .dropdown-menu.show {
            z-index: 1060;
            position: absolute;
        }

        /* Fix for navbar dropdowns specifically */
        .navbar .dropdown-menu {
            z-index: 1065;
            position: absolute;
        }

        /* Ensure dropdowns work in containers */
        .container-fluid .dropdown-menu,
        .container .dropdown-menu {
            z-index: 1060;
            position: absolute;
        }

        /* Ensure main container doesn't interfere with dropdowns */
        .container-fluid {
            z-index: 1;
            position: relative;
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }

        /* Enhanced Statistics Cards */
        .stats-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border-left: 5px solid;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, rgba(255,255,255,0.1), transparent);
            border-radius: 0 0 0 100px;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .stats-card.primary { border-left-color: #10b981; }
        .stats-card.success { border-left-color: #22c55e; }
        .stats-card.info { border-left-color: #3b82f6; }
        .stats-card.warning { border-left-color: #f59e0b; }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .stats-card.primary .stats-icon { background: var(--secondary-gradient); color: white; }
        .stats-card.success .stats-icon { background: var(--success-gradient); color: white; }
        .stats-card.info .stats-icon { background: var(--info-gradient); color: white; }
        .stats-card.warning .stats-icon { background: var(--warning-gradient); color: white; }

        /* Enhanced Animations */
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

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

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

        .slide-in-left {
            animation: slideInLeft 0.5s ease-out;
        }

        /* Enhanced Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
                margin-left: 0;
            }

            .page-header {
                padding: 20px;
                margin-bottom: 20px;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .card-body-modern {
                padding: 20px;
            }

            .table-modern thead th,
            .table-modern tbody td {
                padding: 12px 15px;
            }

            .stats-card {
                padding: 25px;
            }
        }

        @media (max-width: 576px) {
            .page-header {
                text-align: center;
            }

            .page-header .btn {
                margin-top: 15px;
                width: 100%;
            }

            .table-responsive {
                font-size: 0.9rem;
            }

            .btn-group {
                flex-direction: column;
                width: 100%;
            }

            .btn-group .btn {
                margin: 2px 0;
                border-radius: 10px;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--secondary-gradient);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- Modern Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark navbar-modern">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('teacher.dashboard') }}">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Teacher Panel
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item me-3">
                            <span class="text-white">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ date('M d, Y') }}
                            </span>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                    <i class="fas fa-user text-success"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                                    <small class="text-white-50">{{ ucfirst(Auth::user()->role) }}</small>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('teacher.settings.index') }}"><i class="fas fa-cog me-2"></i>Settings</a></li>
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
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Sidebar -->
        <x-teacher-sidebar />
        
        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Enhanced Modal Support -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ensure modals work properly with our custom styling
            document.addEventListener('show.bs.modal', function(event) {
                const modal = event.target;
                // Ensure proper z-index stacking
                modal.style.zIndex = '1055';
                
                // Immediately remove any backdrop
                setTimeout(() => {
                    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                        backdrop.remove();
                    });
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                }, 0);
            });
            
            // Clean up any modal issues on hide
            document.addEventListener('hidden.bs.modal', function(event) {
                const modal = event.target;
                // Reset any custom styles
                modal.style.zIndex = '';
                
                // Remove any lingering backdrops
                document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                    backdrop.remove();
                });
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            });
            
            // Aggressive backdrop removal - run every 100ms
            setInterval(() => {
                document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                    backdrop.remove();
                });
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            }, 100);
            
            // Override Bootstrap Modal to prevent backdrop creation
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const OriginalModal = bootstrap.Modal;
                
                bootstrap.Modal = function(element, config) {
                    const modalConfig = {
                        backdrop: false,
                        keyboard: true,
                        focus: true,
                        ...config
                    };
                    
                    const modal = new OriginalModal(element, modalConfig);
                    
                    // Override show method to ensure no backdrop
                    const originalShow = modal.show;
                    modal.show = function() {
                        originalShow.call(this);
                        
                        setTimeout(() => {
                            document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
                                backdrop.remove();
                            });
                            document.body.classList.remove('modal-open');
                            document.body.style.overflow = '';
                            document.body.style.paddingRight = '';
                        }, 0);
                    };
                    
                    return modal;
                };
                
                // Copy static methods
                Object.setPrototypeOf(bootstrap.Modal, OriginalModal);
                Object.assign(bootstrap.Modal, OriginalModal);
            }
        });
    </script>
</body>
</html>
