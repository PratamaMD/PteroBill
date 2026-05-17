@extends('layouts.auth')
@section('title', __('auth.registration_closed_title'))
@section('content')
<div style="text-align:center;padding:20px;">
    <i class="fas fa-lock" style="font-size:48px;color:var(--warning);margin-bottom:16px;"></i>
    <h2>{{ __('auth.registration_closed') }}</h2>
    <p style="color:var(--gray);margin:12px 0;">{{ __('auth.registration_closed_desc') }}</p>
    <a href="{{ route('login') }}" class="btn btn-primary" style="margin-top:16px;">
        <i class="fas fa-sign-in-alt"></i> {{ __('auth.back_to_login') }}
    </a>
</div>
@endsection