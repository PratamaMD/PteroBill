@extends('layouts.app')
@section('title', 'Payment History - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-history"></i> Payment History</h1></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>ID</th><th>Type</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
<tbody>@forelse($payments as $p)<tr>
<td>{{ $p->transaction_id }}</td>
<td>{{ ucfirst($p->type) }}</td>
<td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
<td><span class="badge badge-info">{{ strtoupper($p->payment_method) }}</span></td>
<td>@if($p->status == 'completed')<span class="badge badge-success">Completed</span>@elseif($p->status == 'pending')<span class="badge badge-warning">Pending</span>@else<span class="badge badge-secondary">{{ ucfirst($p->status) }}</span>@endif</td>
<td>{{ $p->created_at->format('d M Y H:i') }}</td>
</tr>@empty<tr><td colspan="6" class="text-center" style="padding:40px;color:var(--gray);">No payment history</td></tr>@endforelse</tbody>
</table></div>
{{ $payments->links() }}
</div></div>
@endsection