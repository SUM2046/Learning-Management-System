@extends('layouts.auth')

@section('content')
<div class="auth-card">
    <!-- Header -->
    <div class="auth-header">
        <i class="fas fa-user-plus brand-icon"></i>
        <h1>Create Account</h1>
        <p>Join our LMS platform today</p>
    </div>

    <!-- Body -->
    <div class="auth-body">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name Field -->
            <div class="form-group">
                <label for="name" class="form-label">
                    <i class="fas fa-user me-2"></i>Full Name
                </label>
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                           name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                           placeholder="Enter your full name">
                </div>
                @error('name')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-2"></i>Email Address
                </label>
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email"
                           placeholder="Enter your email address">
                </div>
                @error('email')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-2"></i>Password
                </label>
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="new-password"
                           placeholder="Create a strong password">
                </div>
                @error('password')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>

            <!-- Confirm Password Field -->
            <div class="form-group">
                <label for="password-confirm" class="form-label">
                    <i class="fas fa-lock me-2"></i>Confirm Password
                </label>
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input id="password-confirm" type="password" class="form-control" 
                           name="password_confirmation" required autocomplete="new-password"
                           placeholder="Confirm your password">
                </div>
            </div>

            <!-- Register Button -->
            <button type="submit" class="btn btn-login">
                <i class="fas fa-user-plus me-2"></i>Create Account
            </button>
        </form>
    </div>

    <!-- Footer -->
    <div class="auth-footer">
        <p>Already have an account? 
            @if (Route::has('login'))
                <a href="{{ route('login') }}">Sign in here</a>
            @endif
        </p>
    </div>
</div>
@endsection
