@extends('layouts.auth')

@section('content')
<div class="auth-card">
    <!-- Header -->
    <div class="auth-header">
        <i class="fas fa-shield-alt brand-icon"></i>
        <h1>Reset Password</h1>
        <p>Create your new password</p>
    </div>

    <!-- Body -->
    <div class="auth-body">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-2"></i>Email Address
                </label>
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus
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
                    <i class="fas fa-lock me-2"></i>New Password
                </label>
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="new-password"
                           placeholder="Enter your new password">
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
                    <i class="fas fa-lock me-2"></i>Confirm New Password
                </label>
                <div class="input-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input id="password-confirm" type="password" class="form-control" 
                           name="password_confirmation" required autocomplete="new-password"
                           placeholder="Confirm your new password">
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-login">
                <i class="fas fa-save me-2"></i>Reset Password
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
