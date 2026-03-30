@extends('layouts.auth')

@section('content')
<div class="auth-card">
    <!-- Header -->
    <div class="auth-header">
        <i class="fas fa-key brand-icon"></i>
        <h1>Reset Password</h1>
        <p>Enter your email to receive reset instructions</p>
    </div>

    <!-- Body -->
    <div class="auth-body">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-2"></i>Email Address
                </label>
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                           placeholder="Enter your email address">
                </div>
                @error('email')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-login">
                <i class="fas fa-paper-plane me-2"></i>Send Reset Link
            </button>
        </form>
    </div>

    <!-- Footer -->
    <div class="auth-footer">
        <p>Remember your password? 
            <a href="{{ route('login') }}">Sign in here</a>
        </p>
    </div>
</div>
@endsection
