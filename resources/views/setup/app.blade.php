@extends('layouts.auth')
@section('title', 'Setup Application - PteroBill')
@section('content')
<style>
.setup-steps { display: flex; justify-content: center; gap: 8px; margin-bottom: 24px; }
.setup-step { 
    width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 600; background: var(--light); color: var(--gray); border: 2px solid var(--border);
}
.setup-step.active { background: var(--primary); color: var(--white); border-color: var(--primary); }
.setup-step.completed { background: var(--success); color: var(--white); border-color: var(--success); }
</style>

<div class="setup-steps">
    <div class="setup-step completed"><i class="fas fa-check" style="font-size:12px;"></i></div>
    <div class="setup-step completed"><i class="fas fa-check" style="font-size:12px;"></i></div>
    <div class="setup-step active">3</div>
    <div class="setup-step">4</div>
</div>

<h2 style="text-align:center;margin-bottom:24px;">{{ __('setup.app_title') }}</h2>

<form method="POST" action="{{ route('setup.app') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">{{ __('setup.app_name') }} <span class="required">*</span></label>
        <input type="text" name="app_name" class="form-input" value="{{ old('app_name', 'PteroBill') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.app_url') }} <span class="required">*</span></label>
        <input type="url" name="app_url" class="form-input" value="{{ old('app_url', url('/')) }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.timezone') }} <span class="required">*</span></label>
        <select name="app_timezone" class="form-input" required>
            @foreach($timezones as $tz)
            <option value="{{ $tz }}" {{ $tz == old('app_timezone', 'Asia/Jakarta') ? 'selected' : '' }}>{{ $tz }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.language') }} <span class="required">*</span></label>
        <select name="app_locale" class="form-input" required>
            <option value="id" {{ old('app_locale') == 'id' ? 'selected' : '' }}>Indonesia</option>
            <option value="en" {{ old('app_locale') == 'en' ? 'selected' : '' }}>English</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-arrow-right"></i> {{ __('setup.continue') }}
    </button>
</form>
@endsection