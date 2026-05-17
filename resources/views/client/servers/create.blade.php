@extends('layouts.app')
@section('title', 'Create Server - PteroBill')
@section('content')
<div class="page-title"><div><h1>Create Server</h1></div></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('client.servers.store') }}">@csrf
<div class="form-group"><label class="form-label">Select Plan</label><select name="plan_id" class="form-select" required>@foreach($plans as $plan)<option value="{{ $plan->id }}">{{ $plan->name }} - Rp {{ number_format($plan->price_monthly, 0, ',', '.') }}/month</option>@endforeach</select></div>
<div class="form-group"><label class="form-label">Server Name</label><input type="text" name="name" class="form-input" required placeholder="my-server"></div>
<div class="form-group"><label class="form-label">Billing Cycle</label><select name="billing_cycle" class="form-select"><option value="monthly">Monthly</option><option value="quarterly">Quarterly (Save 5%)</option><option value="semiannually">Semi-Annually (Save 10%)</option><option value="annually">Annually (Save 15%)</option></select></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Create Server</button>
</form>
</div></div>
@endsection