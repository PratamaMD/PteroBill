@extends('layouts.app')
@section('title', 'Edit Coupon - PteroBill')
@section('content')
<div class="page-title"><div><h1>Edit Coupon</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.coupons.update', $coupon) }}">@csrf @method('PUT')
<div class="grid grid-2">
<div class="form-group"><label class="form-label">Code *</label><input type="text" name="code" class="form-input" value="{{ $coupon->code }}" required></div>
<div class="form-group"><label class="form-label">Type</label><select name="type" class="form-select"><option value="percent" {{ $coupon->type == 'percent' ? 'selected' : '' }}>Percentage</option><option value="fixed" {{ $coupon->type == 'fixed' ? 'selected' : '' }}>Fixed Amount</option></select></div>
<div class="form-group"><label class="form-label">Value *</label><input type="number" name="value" class="form-input" value="{{ $coupon->value }}" required min="0"></div>
<div class="form-group"><label class="form-label">Max Uses</label><input type="number" name="max_uses" class="form-input" value="{{ $coupon->max_uses }}" min="0"></div>
</div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="status" value="1" {{ $coupon->status ? 'checked' : '' }}> Active</label></div>
<div style="display:flex;gap:10px;"><button type="submit" class="btn btn-primary">Update</button><a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Cancel</a></div>
</form>
</div></div>
@endsection