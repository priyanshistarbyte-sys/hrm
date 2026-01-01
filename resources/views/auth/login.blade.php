<x-guest-layout>
<div class="auth-header">
    <div class="auth-logo">HR</div>
    <h1 class="auth-title">Welcome Back</h1>
    <p class="auth-subtitle">Sign in to your account</p>
</div>

<!-- Session Status -->
@if (session('status'))
    <div class="success-message">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email Address -->
    <div class="form-group">
        <label for="email" class="form-label">{{ __('Email') }}</label>
        <input id="email" class="form-input {{ $errors->get('email') ? 'error' : '' }}" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="form-group">
        <label for="password" class="form-label">{{ __('Password') }}</label>
        <input id="password" class="form-input {{ $errors->get('password') ? 'error' : '' }}" type="password" name="password" required autocomplete="current-password">
        @error('password')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <!-- Remember Me -->
    <div class="checkbox-group">
        <input id="remember_me" type="checkbox" class="checkbox-input" name="remember">
        <label for="remember_me" class="checkbox-label">{{ __('Remember me') }}</label>
    </div>

    <button type="submit" class="btn-primary">
        {{ __('Log in') }}
    </button>

    <div class="auth-links">
        @if (Route::has('password.request'))
            <a class="auth-link" href="{{ route('password.request') }}">
                {{ __('Forgot your password?') }}
            </a>
        @endif
        {{-- <div class="divider"><span>or</span></div>
        <a class="auth-link" href="{{ route('register') }}">
            {{ __('Create new account') }}
        </a> --}}
    </div>
</form>
</x-guest-layout>
