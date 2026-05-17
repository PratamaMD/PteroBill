@extends('layouts.app')
@section('title', 'Create Plan - PteroBill')
@section('content')
<div class="page-title"><div><h1>Create Plan</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.plans.store') }}">@csrf
<div class="grid grid-3">
<div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-input" required></div>
<div class="form-group"><label class="form-label">Price Monthly (IDR) *</label><input type="number" name="price_monthly" class="form-input" required min="0"></div>
<div class="form-group"><label class="form-label">Egg</label><select name="egg_id" class="form-select">@foreach($eggs as $egg)<option value="{{ $egg->pterodactyl_id }}">{{ $egg->name }}</option>@endforeach</select></div>
<div class="form-group"><label class="form-label">CPU Limit (%)</label><input type="number" name="cpu_limit" class="form-input" value="100" required></div>
<div class="form-group"><label class="form-label">Memory (MB) *</label><input type="number" name="memory" class="form-input" value="1024" required></div>
<div class="form-group"><label class="form-label">Disk (MB) *</label><input type="number" name="disk" class="form-input" value="5120" required></div>
<div class="form-group"><label class="form-label">Databases</label><input type="number" name="databases" class="form-input" value="1"></div>
<div class="form-group"><label class="form-label">Backups</label><input type="number" name="backups" class="form-input" value="1"></div>
<div class="form-group"><label class="form-label">SWAP (MB)</label><input type="number" name="swap" class="form-input" value="0"></div>
</div>
<div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-textarea" rows="3"></textarea></div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="is_featured" value="1"> Featured</label></div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="status" value="1" checked> Active</label></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Create</button><a href="{{ route('admin.plans.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection