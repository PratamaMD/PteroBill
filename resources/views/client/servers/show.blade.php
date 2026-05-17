@extends('layouts.app')
@section('title', $server->name . ' - PteroBill')
@section('content')
<div class="page-title"><div><h1>{{ $server->name }}</h1><p style="color:var(--gray);font-size:14px;">{{ $server->uuid }}</p></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Server Information</h2></div><div class="card-body">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
<div><p style="color:var(--gray);font-size:12px;">Status</p><p class="font-bold">@if($server->is_suspended)<span class="badge badge-warning">Suspended</span>@elseif($server->status == 'active')<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">{{ ucfirst($server->status) }}</span>@endif</p></div>
<div><p style="color:var(--gray);font-size:12px;">Plan</p><p class="font-bold">{{ $server->plan->name ?? 'Custom' }}</p></div>
<div><p style="color:var(--gray);font-size:12px;">CPU Limit</p><p class="font-bold">{{ $server->cpu_limit }}%</p></div>
<div><p style="color:var(--gray);font-size:12px;">Memory</p><p class="font-bold">{{ $server->memory }} MB</p></div>
<div><p style="color:var(--gray);font-size:12px;">Disk</p><p class="font-bold">{{ $server->disk }} MB</p></div>
<div><p style="color:var(--gray);font-size:12px;">Databases</p><p class="font-bold">{{ $server->databases }}</p></div>
<div><p style="color:var(--gray);font-size:12px;">Backups</p><p class="font-bold">{{ $server->backups }}</p></div>
<div><p style="color:var(--gray);font-size:12px;">Billing Cycle</p><p class="font-bold">{{ ucfirst($server->billing_cycle) }}</p></div>
<div><p style="color:var(--gray);font-size:12px;">Price</p><p class="font-bold">Rp {{ number_format($server->price, 0, ',', '.') }}</p></div>
<div><p style="color:var(--gray);font-size:12px;">Expires</p><p class="font-bold">{{ $server->expires_at ? $server->expires_at->format('d M Y H:i') : 'N/A' }}</p></div>
</div>
</div></div>
<div class="card"><div class="card-header"><h2>Quick Actions</h2></div><div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
<a href="{{ $server->plan ? route('client.invoices.index') : '#' }}" class="btn btn-primary"><i class="fas fa-file-invoice-dollar"></i> View Invoices</a>
<form method="POST" action="{{ route('client.servers.control', $server) }}">@csrf<input type="hidden" name="action" value="reinstall"><button type="submit" class="btn btn-warning" onclick="return confirm('Reinstall server? All data will be lost.');"><i class="fas fa-redo"></i> Reinstall</button></form>
</div></div>
</div>
@endsection