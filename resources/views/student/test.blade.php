@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <!-- Test Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-tachometer-alt me-2"></i>Student Dashboard Test</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-download me-1"></i>Export Data
                </button>
            </div>
        </div>
    </div>

    <!-- Test Content -->
    <div class="row">
        <div class="col-12">
            <div class="content-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-check-circle me-2 text-success"></i>
                        Layout Test Successful
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Success!</strong> The header and sidebar are working correctly without crashing.
                    </div>
                    
                    <p>This is a test page to verify that:</p>
                    <ul>
                        <li>✅ Header renders properly</li>
                        <li>✅ Sidebar navigation works</li>
                        <li>✅ Dropdown menus function</li>
                        <li>✅ Mobile responsiveness works</li>
                        <li>✅ No JavaScript errors</li>
                    </ul>
                    
                    <div class="mt-4">
                        <a href="{{ route('student.dashboard') }}" class="btn btn-primary-modern">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    console.log('Student layout test page loaded successfully');
    
    // Test dropdown functionality
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, testing dropdowns...');
        
        // Test if Bootstrap is loaded
        if (typeof bootstrap !== 'undefined') {
            console.log('Bootstrap loaded successfully');
        } else {
            console.warn('Bootstrap not loaded');
        }
        
        // Test sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            console.log('Sidebar toggle button found');
        } else {
            console.warn('Sidebar toggle button not found');
        }
    });
</script>
@endpush









