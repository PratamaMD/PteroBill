@extends('layouts.app')
@section('title', 'Edit Plan - PteroBill')
@section('content')
<div class="page-title"><div><h1>Edit Plan: {{ $plan->name }}</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.plans.update', $plan) }}">@csrf @method('PUT')
<div class="grid grid-3">
<div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-input" value="{{ $plan->name }}" required></div>
<div class="form-group"><label class="form-label">Price Monthly (IDR) *</label><input type="number" name="price_monthly" class="form-input" value="{{ $plan->price_monthly }}" required min="0"></div>
<div class="form-group"><label class="form-label">Egg</label><select name="egg_id" class="form-select">@foreach($eggs as $egg)<option value="{{ $egg->pterodactyl_id }}" {{ $plan->egg_id == $egg->pterodactyl_id ? 'selected' : '' }}>{{ $egg->name }}</option>@endforeach</select></div>
<div class="form-group"><label class="form-label">CPU Limit (%)</label><input type="number" name="cpu_limit" class="form-input" value="{{ $plan->cpu_limit }}" required></div>
<div class="form-group"><label class="form-label">Memory (MB) *</label><input type="number" name="memory" class="form-input" value="{{ $plan->memory }}" required></div>
<div class="form-group"><label class="form-label">Disk (MB) *</label><input type="number" name="disk" class="form-input" value="{{ $plan->disk }}" required></div>
</div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="is_featured" value="1" {{ $plan->is_featured ? 'checked' : '' }}> Featured</label></div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="status" value="1" {{ $plan->status ? 'checked' : '' }}> Active</label></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Update</button><a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection