<x-guest-layout>
<div class="auth-header">
    <div class="auth-logo">HR</div>
    <h1 class="auth-title">New Password</h1>
    <p class="auth-subtitle">Enter your new password</p>
</div>

<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <!-- Password Reset Token -->
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <!-- Email Address -->
    <div class="form-group">
        <label for="email" class="form-label">{{ __('Email') }}</label>
        <input id="email" class="form-input {{ $errors->get('email') ? 'error' : '' }}" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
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
        {{ __('Reset Password') }}
    </button>

    <div class="auth-links">
        <div class="divider"><span>or</span></div>
        <a class="auth-link" href="{{ route('login') }}">
            {{ __('Back to login') }}
        </a>
    </div>
</form>
</x-guest-layout>
