@extends('layouts.auth')
@section('title', __('auth.login_title'))
@section('content')
<h2>{{ __('auth.login_heading') }}</h2>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">{{ __('auth.email') }}</label>
        <input type="email" name="email" class="form-input" placeholder="your@email.com" value="{{ old('email') }}" required autofocus>
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('auth.password') }}</label>
        <input type="password" name="password" class="form-input" placeholder="{{ __('auth.password_placeholder') }}" required>
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group" style="display:flex;justify-content:space-between;align-items:center;">
        <label class="remember-me">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <span>{{ __('auth.remember_me') }}</span>
        </label>
        <a href="{{ route('password.request') }}" style="font-size:13px;color:var(--primary);font-weight:600;">{{ __('auth.forgot_password') }}</a>
    </div>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-sign-in-alt"></i> {{ __('auth.login_button') }}
    </button>
</form>
<div class="divider">{{ __('auth.or') }}</div>
<div style="text-align:center;font-size:14px;">
    {{ __('auth.no_account') }} <a href="{{ route('register') }}">{{ __('auth.register_now') }}</a>
</div>
@endsection