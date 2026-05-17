@extends('layouts.auth')
@section('title', __('auth.forgot_title'))
@section('content')
<h2>{{ __('auth.forgot_heading') }}</h2>
<p style="font-size:14px;color:var(--gray);margin-bottom:20px;text-align:center;">{{ __('auth.forgot_desc') }}</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">{{ __('auth.email') }}</label>
        <input type="email" name="email" class="form-input" placeholder="your@email.com" value="{{ old('email') }}" required>
        @error('email')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-paper-plane"></i> {{ __('auth.send_reset_link') }}
    </button>
</form>
<div style="text-align:center;margin-top:16px;font-size:14px;">
    <a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> {{ __('auth.back_to_login') }}</a>
</div>
@endsection