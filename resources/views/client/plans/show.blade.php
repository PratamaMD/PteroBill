@extends('layouts.app')
@section('title', $plan->name . ' - PteroBill')
@section('content')
<div class="page-title"><div><h1>{{ $plan->name }}</h1></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Plan Details</h2></div><div class="card-body">
<h3 style="font-size:28px;font-weight:800;color:var(--primary);margin-bottom:4px;">{{ $plan->formatted_price }}<span style="font-size:16px;color:var(--gray);font-weight:400;">/month</span></h3>
<p style="color:var(--gray);margin-bottom:20px;">{{ $plan->description }}</p>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
<div style="background:var(--lighter);padding:12px;border-radius:var(--radius-sm);"><p style="font-size:12px;color:var(--gray);">CPU</p><p class="font-bold">{{ $plan->cpu_limit }}%</p></div>
<div style="background:var(--lighter);padding:12px;border-radius:var(--radius-sm);"><p style="font-size:12px;color:var(--gray);">RAM</p><p class="font-bold">{{ $plan->memory }} MB</p></div>
<div style="background:var(--lighter);padding:12px;border-radius:var(--radius-sm);"><p style="font-size:12px;color:var(--gray);">Disk</p><p class="font-bold">{{ $plan->disk }} MB</p></div>
<div style="background:var(--lighter);padding:12px;border-radius:var(--radius-sm);"><p style="font-size:12px;color:var(--gray);">Databases</p><p class="font-bold">{{ $plan->databases }}</p></div>
<div style="background:var(--lighter);padding:12px;border-radius:var(--radius-sm);"><p style="font-size:12px;color:var(--gray);">Backups</p><p class="font-bold">{{ $plan->backups }}</p></div>
<div style="background:var(--lighter);padding:12px;border-radius:var(--radius-sm);"><p style="font-size:12px;color:var(--gray);">SWAP</p><p class="font-bold">{{ $plan->swap }} MB</p></div>
</div>
</div></div>
<div class="card"><div class="card-header"><h2>Order</h2></div><div class="card-body">
<form method="POST" action="{{ route('client.store.checkout', $plan) }}">@csrf
<div class="form-group"><label class="form-label">Server Name</label><input type="text" name="name" class="form-input" required placeholder="my-server"></div>
<div class="form-group"><label class="form-label">Billing Cycle</label><select name="billing_cycle" class="form-select"><option value="monthly">Monthly - Rp {{ number_format($plan->price_monthly, 0, ',', '.') }}</option>@if($plan->price_quarterly)<option value="quarterly">Quarterly - Rp {{ number_format($plan->price_quarterly, 0, ',', '.') }}</option>@endif @if($plan->price_semiannually)<option value="semiannually">Semi-Annually - Rp {{ number_format($plan->price_semiannually, 0, ',', '.') }}</option>@endif @if($plan->price_annually)<option value="annually">Annually - Rp {{ number_format($plan->price_annually, 0, ',', '.') }}</option>@endif</select></div>
@if(!empty($eggVars))
@foreach($eggVars as $var)
@php $attr = $var['attributes'] ?? $var; @endphp
<div class="form-group"><label class="form-label">{{ $attr['name'] ?? 'Variable' }}</label>
<input type="text" name="{{ $attr['env_variable'] }}" class="form-input" value="{{ $attr['default_value'] ?? '' }}" {{ ($attr['required'] ?? false) ? 'required' : '' }}>
</div>
@endforeach
@endif
<div style="background:var(--lighter);padding:16px;border-radius:var(--radius-sm);margin-bottom:16px;">
<p style="display:flex;justify-content:space-between;margin-bottom:8px;"><span>Your Balance:</span><strong>{{ auth()->user()->formatted_balance }}</strong></p>
</div>
<button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-shopping-cart"></i> Order Now</button>
</form>
</div></div>
</div>
@endsection