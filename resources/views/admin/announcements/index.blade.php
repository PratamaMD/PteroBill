@extends('layouts.app')
@section('title', 'Announcements - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-bullhorn"></i> Announcements</h1></div><div class="page-title-actions"><a href="{{ route('admin.announcements.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Create</a></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>Title</th><th>Type</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
<tbody>@forelse($announcements as $a)<tr>
<td>{{ $a->title }} @if($a->is_pinned)<span class="badge badge-primary">Pinned</span>@endif</td>
<td>@if($a->type == 'info')<span class="badge badge-info">Info</span>@elseif($a->type == 'success')<span class="badge badge-success">Success</span>@elseif($a->type == 'warning')<span class="badge badge-warning">Warning</span>@else<span class="badge badge-danger">Danger</span>@endif</td>
<td>@if($a->status)<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">Inactive</span>@endif</td>
<td>{{ $a->created_at->format('d M Y') }}</td>
<td><div style="display:flex;gap:6px;"><a href="{{ route('admin.announcements.edit', $a) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a><form action="{{ route('admin.announcements.destroy', $a) }}" method="POST" onsubmit="return confirm('Delete?');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
</tr>@empty<tr><td colspan="5" class="text-center" style="padding:40px;color:var(--gray);">No data</td></tr>@endforelse</tbody>
</table></div>
{{ $announcements->links() }}
</div></div>
@endsection