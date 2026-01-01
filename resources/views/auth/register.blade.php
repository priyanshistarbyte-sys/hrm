<x-guest-layout>
<div class="auth-header">
    <div class="auth-logo">HR</div>
    <h1 class="auth-title">Create Account</h1>
    <p class="auth-subtitle">Join us today</p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="form-group">
        <label for="name" class="form-label">{{ __('Name') }}</label>
        <input id="name" class="form-input {{ $errors->get('name') ? 'error' : '' }}" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email Address -->
    <div class="form-group">
        <label for="email" class="form-label">{{ __('Email') }}</label>
        <input id="email" class="form-input {{ $errors->get('email') ? 'error' : '' }}" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        @error('email')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="form-group">
        <label for="password" class="form-label">{{ __('Password') }}</label>
        <input id="password" class="form-input {{ $errors->get('password') ? 'error' : '' }}" type="password" name="password" required autocomplete="new-password">
        @error('password')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="form-group">
        <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
        <input id="password_confirmation" class="form-input {{ $errors->get('password_confirmation') ? 'error' : '' }}" type="password" name="password_confirmation" required autocomplete="new-password">
        @error('password_confirmation')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-primary">
        {{ __('Register') }}
    </button>

    <div class="auth-links">
        <div class="divider"><span>or</span></div>
        <a class="auth-link" href="{{ route('login') }}">
            {{ __('Already have an account? Sign in') }}
        </a>
    </div>
</form>
</x-guest-layout>
