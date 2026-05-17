@extends('layouts.auth')
@section('title', 'Setup Database - PteroBill')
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
    <div class="setup-step active">2</div>
    <div class="setup-step">3</div>
    <div class="setup-step">4</div>
</div>

<h2 style="text-align:center;margin-bottom:24px;">{{ __('setup.database_title') }}</h2>

@if($errors->has('connection'))
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('connection') }}</div>
@endif

<form method="POST" action="{{ route('setup.database') }}">
    @csrf
    <div class="form-group">
        <label class="form-label">{{ __('setup.db_host') }} <span class="required">*</span></label>
        <input type="text" name="db_host" class="form-input" value="{{ old('db_host', '127.0.0.1') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.db_port') }} <span class="required">*</span></label>
        <input type="number" name="db_port" class="form-input" value="{{ old('db_port', '3306') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.db_database') }} <span class="required">*</span></label>
        <input type="text" name="db_database" class="form-input" value="{{ old('db_database', 'pterobill') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.db_username') }} <span class="required">*</span></label>
        <input type="text" name="db_username" class="form-input" value="{{ old('db_username', 'root') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('setup.db_password') }}</label>
        <input type="password" name="db_password" class="form-input" value="{{ old('db_password', '') }}" placeholder="Leave empty if no password">
    </div>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-arrow-right"></i> {{ __('setup.continue') }}
    </button>
</form>
@endsection