@extends('layouts.app')
@section('title', 'Create Coupon - PteroBill')
@section('content')
<div class="page-title"><div><h1>Create Coupon</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.coupons.store') }}">@csrf
<div class="grid grid-2">
<div class="form-group"><label class="form-label">Code *</label><input type="text" name="code" class="form-input" required placeholder="SUMMER2024"></div>
<div class="form-group"><label class="form-label">Type</label><select name="type" class="form-select"><option value="percent">Percentage (%)</option><option value="fixed">Fixed Amount (Rp)</option></select></div>
<div class="form-group"><label class="form-label">Value *</label><input type="number" name="value" class="form-input" required min="0" step="0.01"></div>
<div class="form-group"><label class="form-label">Max Discount</label><input type="number" name="max_discount" class="form-input" min="0"></div>
<div class="form-group"><label class="form-label">Max Uses (0 = unlimited)</label><input type="number" name="max_uses" class="form-input" value="0" min="0"></div>
<div class="form-group"><label class="form-label">Expires At</label><input type="datetime-local" name="expires_at" class="form-input"></div>
</div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Create</button><a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection