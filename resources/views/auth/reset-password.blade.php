@extends('layouts.auth')
@section('title', __('auth.reset_title'))
@section('content')
<h2>{{ __('auth.reset_heading') }}</h2>
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="form-group">
        <label class="form-label">{{ __('auth.email') }}</label>
        <input type="email" name="email" class="form-input" placeholder="your@email.com" value="{{ $email }}" required>
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('auth.new_password') }}</label>
        <input type="password" name="password" class="form-input" placeholder="{{ __('auth.password_placeholder') }}" required>
        @error('password')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('auth.confirm_password') }}</label>
        <input type="password" name="password_confirmation" class="form-input" placeholder="{{ __('auth.confirm_password') }}" required>
    </div>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-key"></i> {{ __('auth.reset_button') }}
    </button>
</form>
@endsection