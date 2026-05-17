@extends('layouts.app')
@section('title', 'Transactions - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-exchange-alt"></i> Transactions</h1></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>ID</th><th>User</th><th>Type</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
<tbody>@forelse($transactions as $tx)<tr>
<td>{{ $tx->transaction_id }}</td>
<td>{{ $tx->user->name ?? 'N/A' }}</td>
<td>{{ ucfirst($tx->type) }}</td>
<td>Rp {{ number_format($tx->total, 0, ',', '.') }}</td>
<td><span class="badge badge-info">{{ strtoupper($tx->payment_method) }}</span></td>
<td>@if($tx->status == 'completed')<span class="badge badge-success">Completed</span>@elseif($tx->status == 'pending')<span class="badge badge-warning">Pending</span>@elseif($tx->status == 'failed')<span class="badge badge-danger">Failed</span>@else<span class="badge badge-secondary">{{ ucfirst($tx->status) }}</span>@endif</td>
<td>{{ $tx->created_at->format('d M Y H:i') }}</td>
</tr>@empty<tr><td colspan="7" class="text-center" style="padding:40px;color:var(--gray);">No data</td></tr>@endforelse</tbody>
</table></div>
{{ $transactions->links() }}
</div></div>
@endsection