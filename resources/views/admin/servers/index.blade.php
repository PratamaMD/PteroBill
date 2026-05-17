@extends('layouts.app')
@section('title', 'Servers - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-server"></i> Servers</h1></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>Name</th><th>User</th><th>Status</th><th>Expires</th><th>Actions</th></tr></thead>
<tbody>@forelse($servers as $server)<tr>
<td>{{ $server->name }}</td>
<td>{{ $server->user->name ?? 'N/A' }}</td>
<td>@if($server->is_suspended)<span class="badge badge-warning">Suspended</span>@elseif($server->status == 'active')<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">{{ ucfirst($server->status) }}</span>@endif</td>
<td>{{ $server->expires_at ? $server->expires_at->format('d M Y') : '-' }}</td>
<td><div style="display:flex;gap:6px;">
<a href="{{ route('admin.servers.show', $server) }}" class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></a>
@if(!$server->is_suspended)<form action="{{ route('admin.servers.suspend', $server) }}" method="POST" style="display:inline;">@csrf<button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-pause"></i></button></form>
@else<form action="{{ route('admin.servers.unsuspend', $server) }}" method="POST" style="display:inline;">@csrf<button type="submit" class="btn btn-sm btn-success"><i class="fas fa-play"></i></button></form>@endif
<form action="{{ route('admin.servers.destroy', $server) }}" method="POST" onsubmit="return confirm('Delete server?');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form>
</div></td>
</tr>@empty<tr><td colspan="5" class="text-center" style="padding:40px;color:var(--gray);">No data</td></tr>@endforelse</tbody>
</table></div>
{{ $servers->links() }}
</div></div>
@endsection