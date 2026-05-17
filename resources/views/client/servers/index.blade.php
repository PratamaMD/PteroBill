@extends('layouts.app')
@section('title', 'My Servers - PteroBill')
@section('content')
<div class="page-title">
    <div><h1><i class="fas fa-server"></i> My Servers</h1></div>
    <div class="page-title-actions">
        <a href="{{ route('client.store.index') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Order Server</a>
    </div>
</div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>Name</th><th>Status</th><th>RAM/Disk</th><th>Expires</th><th>Actions</th></tr></thead>
<tbody>@forelse($servers as $server)<tr>
<td><div style="display:flex;align-items:center;gap:10px;"><div style="width:40px;height:40px;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-size:18px;"><i class="fas fa-server"></i></div><div><div class="font-bold">{{ $server->name }}</div><div class="text-sm" style="color:var(--gray);">{{ $server->identifier }}</div></div></div></td>
<td>@if($server->is_suspended)<span class="badge badge-warning">Suspended</span>@elseif($server->status == 'active')<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">{{ ucfirst($server->status) }}</span>@endif</td>
<td>{{ $server->memory }}MB / {{ $server->disk }}MB</td>
<td>{{ $server->expires_at ? $server->expires_at->format('d M Y') : '-' }}</td>
<td><a href="{{ route('client.servers.show', $server) }}" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> Manage</a></td>
</tr>@empty<tr><td colspan="5" class="text-center" style="padding:40px;color:var(--gray);"><div class="empty-state"><img src="{{ asset('assets/images/pterobill_empty.png') }}" style="width:120px;" alt=""><p>You have no servers yet</p><a href="{{ route('client.store.index') }}" class="btn btn-primary btn-sm">Order Now</a></div></td></tr>@endforelse</tbody>
</table></div>
{{ $servers->links() }}
</div></div>
@endsection