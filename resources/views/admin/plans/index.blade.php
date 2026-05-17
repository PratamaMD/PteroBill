@extends('layouts.app')
@section('title', 'Plans - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-box-open"></i> Plans</h1></div><div class="page-title-actions"><a href="{{ route('admin.plans.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Create</a></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>Name</th><th>Price</th><th>RAM</th><th>Disk</th><th>CPU</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>@forelse($plans as $plan)<tr>
<td>{{ $plan->name }} @if($plan->is_featured)<span class="badge badge-primary">Featured</span>@endif</td>
<td>Rp {{ number_format($plan->price_monthly, 0, ',', '.') }}</td>
<td>{{ $plan->memory }} MB</td>
<td>{{ $plan->disk }} MB</td>
<td>{{ $plan->cpu_limit }}%</td>
<td>@if($plan->status)<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">Inactive</span>@endif</td>
<td><div style="display:flex;gap:6px;"><a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a><form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Delete?');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
</tr>@empty<tr><td colspan="7" class="text-center" style="padding:40px;color:var(--gray);">No data</td></tr>@endforelse</tbody>
</table></div>
{{ $plans->links() }}
</div></div>
@endsection