@extends('layouts.auth')
@section('title', 'Setup - PteroBill')
@section('content')
<style>
.setup-steps { display: flex; justify-content: center; gap: 8px; margin-bottom: 24px; }
.setup-step { 
    width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 600; background: var(--light); color: var(--gray); border: 2px solid var(--border);
}
.setup-step.active { background: var(--primary); color: var(--white); border-color: var(--primary); }
.setup-step.completed { background: var(--success); color: var(--white); border-color: var(--success); }
.req-list { list-style: none; }
.req-list li { display: flex; align-items: center; gap: 10px; padding: 8px 0; font-size: 14px; }
.req-list li i { font-size: 16px; }
.req-list li .fa-check-circle { color: var(--success); }
.req-list li .fa-times-circle { color: var(--danger); }
</style>

<div class="setup-steps">
    <div class="setup-step active">1</div>
    <div class="setup-step">2</div>
    <div class="setup-step">3</div>
    <div class="setup-step">4</div>
</div>

<h2 style="text-align:center;margin-bottom:8px;">{{ __('setup.welcome_title') }}</h2>
<p style="text-align:center;color:var(--gray);margin-bottom:24px;font-size:14px;">{{ __('setup.welcome_desc') }}</p>

<div style="margin-bottom:24px;">
    <h3 style="font-size:16px;margin-bottom:12px;"><i class="fas fa-check-circle text-success"></i> {{ __('setup.system_requirements') }}</h3>
    <ul class="req-list">
        @foreach($requirements as $key => $req)
        <li>
            @if($req['status'])<i class="fas fa-check-circle"></i>@else<i class="fas fa-times-circle"></i>@endif
            {{ $req['name'] }}
            @if(!$req['status'])<span style="color:var(--danger);font-size:12px;margin-left:auto;">{{ __('setup.required') }}</span>@endif
        </li>
        @endforeach
    </ul>
</div>

@php $allPassed = !in_array(false, array_column($requirements, 'status')); @endphp

@if($allPassed)
    <a href="{{ route('setup.database') }}" class="btn btn-primary">
        <i class="fas fa-arrow-right"></i> {{ __('setup.start_installation') }}
    </a>
@else
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i> {{ __('setup.fix_requirements') }}
    </div>
    <button class="btn btn-secondary" onclick="location.reload()">
        <i class="fas fa-sync"></i> {{ __('setup.refresh') }}
    </button>
@endif
@endsection