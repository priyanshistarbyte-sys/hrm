<x-guest-layout>
<div class="auth-header">
    <div class="auth-logo">HR</div>
    <h1 class="auth-title">Reset Password</h1>
    <p class="auth-subtitle">We'll send you a reset link</p>
</div>

<div class="forgot-password-text">
    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
</div>

<!-- Session Status -->
@if (session('status'))
    <div class="success-message">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <!-- Email Address -->
    <div class="form-group">
        <label for="email" class="form-label">{{ __('Email') }}</label>
        <input id="email" class="form-input {{ $errors->get('email') ? 'error' : '' }}" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-primary">
        {{ __('Email Password Reset Link') }}
    </button>

    <div class="auth-links">
        <div class="divider"><span>or</span></div>
        <a class="auth-link" href="{{ route('login') }}">
            {{ __('Back to login') }}
        </a>
    </div>
</form>
</x-guest-layout>
