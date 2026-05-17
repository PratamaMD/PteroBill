@extends('layouts.auth')
@section('title', __('auth.register_title'))
@section('content')
<h2>{{ __('auth.register_heading') }}</h2>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">{{ __('auth.full_name') }} <span class="required">*</span></label>
        <input type="text" name="name" class="form-input" placeholder="{{ __('auth.name_placeholder') }}" value="{{ old('name') }}" required>
        @error('name')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('auth.username') }} <span class="required">*</span></label>
        <input type="text" name="username" class="form-input" placeholder="username123" value="{{ old('username') }}" required>
        @error('username')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('auth.email') }} <span class="required">*</span></label>
        <input type="email" name="email" class="form-input" placeholder="your@email.com" value="{{ old('email') }}" required>
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('auth.password') }} <span class="required">*</span></label>
        <input type="password" name="password" class="form-input" placeholder="{{ __('auth.password_placeholder') }}" required>
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('auth.confirm_password') }} <span class="required">*</span></label>
        <input type="password" name="password_confirmation" class="form-input" placeholder="{{ __('auth.confirm_password') }}" required>
    </div>
    <div class="form-group">
        <label class="remember-me">
            <input type="checkbox" name="agree_terms" required>
            <span>{{ __('auth.agree_terms') }}</span>
        </label>
        @error('agree_terms')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-success">
        <i class="fas fa-user-plus"></i> {{ __('auth.register_button') }}
    </button>
</form>
<div class="divider">{{ __('auth.or') }}</div>
<div style="text-align:center;font-size:14px;">
    {{ __('auth.have_account') }} <a href="{{ route('login') }}">{{ __('auth.login_now') }}</a>
</div>
@endsection