@extends('layouts.auth')
@section('title', 'Create Admin - PteroBill')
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
    <div class="setup-step completed"><i class="fas fa-check" style="font-size:12px;"></i></div>
    <div class="setup-step active">4</div>
</div>

<h2 style="text-align:center;margin-bottom:8px;">{{ __('setup.admin_title') }}</h2>
<p style="text-align:center;color:var(--gray);margin-bottom:24px;font-size:14px;">{{ __('setup.admin_desc') }}</p>

@if($errors->has('migrate'))
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('migrate') }}</div>
@endif

<form method="POST" action="{{ route('setup.admin') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">{{ __('setup.admin_name') }} <span class="required">*</span></label>
        <input type="text" name="admin_name" class="form-input" value="{{ old('admin_name') }}" placeholder="John Doe" required>
        @error('admin_name')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.admin_username') }} <span class="required">*</span></label>
        <input type="text" name="admin_username" class="form-input" value="{{ old('admin_username') }}" placeholder="admin" required>
        @error('admin_username')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.admin_email') }} <span class="required">*</span></label>
        <input type="email" name="admin_email" class="form-input" value="{{ old('admin_email') }}" placeholder="admin@example.com" required>
        @error('admin_email')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.admin_password') }} <span class="required">*</span></label>
        <input type="password" name="admin_password" class="form-input" required>
        @error('admin_password')<div class="form-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.confirm_password') }} <span class="required">*</span></label>
        <input type="password" name="admin_password_confirmation" class="form-input" required>
    </div>
    <button type="submit" class="btn btn-success">
        <i class="fas fa-check"></i> {{ __('setup.complete_installation') }}
    </button>
</form>
@endsection