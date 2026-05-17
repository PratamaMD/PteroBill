@extends('layouts.app')
@section('title', $server->name . ' - PteroBill')
@section('content')
<div class="page-title"><div><h1>{{ $server->name }}</h1></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Server Info</h2></div><div class="card-body">
<p><strong>UUID:</strong> {{ $server->uuid }}</p>
<p><strong>User:</strong> {{ $server->user->name ?? 'N/A' }}</p>
<p><strong>Plan:</strong> {{ $server->plan->name ?? 'N/A' }}</p>
<p><strong>Status:</strong> @if($server->is_suspended)<span class="badge badge-warning">Suspended</span>@elseif($server->status == 'active')<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">{{ ucfirst($server->status) }}</span>@endif</p>
<p><strong>CPU:</strong> {{ $server->cpu_limit }}%</p>
<p><strong>RAM:</strong> {{ $server->memory }} MB</p>
<p><strong>Disk:</strong> {{ $server->disk }} MB</p>
<p><strong>Billing:</strong> {{ ucfirst($server->billing_cycle) }}</p>
<p><strong>Price:</strong> Rp {{ number_format($server->price, 0, ',', '.') }}</p>
<p><strong>Expires:</strong> {{ $server->expires_at ? $server->expires_at->format('d M Y H:i') : 'N/A' }}</p>
</div></div>
<div class="card"><div class="card-header"><h2>Actions</h2></div><div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
@if(!$server->is_suspended)<form action="{{ route('admin.servers.suspend', $server) }}" method="POST">@csrf<button type="submit" class="btn btn-warning"><i class="fas fa-pause"></i> Suspend</button></form>
@else<form action="{{ route('admin.servers.unsuspend', $server) }}" method="POST">@csrf<button type="submit" class="btn btn-success"><i class="fas fa-play"></i> Unsuspend</button></form>@endif
<form action="{{ route('admin.servers.destroy', $server) }}" method="POST" onsubmit="return confirm('Permanently delete?');">@csrf @method('DELETE')<button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button></form>
</div></div>
</div>
@endsection