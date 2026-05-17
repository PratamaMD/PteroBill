@extends('layouts.app')
@section('title', 'Coupons - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-ticket-alt"></i> Coupons</h1></div><div class="page-title-actions"><a href="{{ route('admin.coupons.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Create</a></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Uses</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>@forelse($coupons as $coupon)<tr>
<td><code style="background:var(--light);padding:4px 8px;border-radius:4px;font-weight:600;">{{ $coupon->code }}</code></td>
<td>{{ ucfirst($coupon->type) }}</td>
<td>{{ $coupon->type == 'percent' ? $coupon->value . '%' : 'Rp ' . number_format($coupon->value, 0, ',', '.') }}</td>
<td>{{ $coupon->used_count }}/{{ $coupon->max_uses ?: 'Unlimited' }}</td>
<td>@if($coupon->status)<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">Inactive</span>@endif</td>
<td><div style="display:flex;gap:6px;"><a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a><form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Delete?');" style="display:inline;">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></div></td>
</tr>@empty<tr><td colspan="6" class="text-center" style="padding:40px;color:var(--gray);">No data</td></tr>@endforelse</tbody>
</table></div>
{{ $coupons->links() }}
</div></div>
@endsection