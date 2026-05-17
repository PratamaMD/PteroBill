@extends('layouts.app')
@section('title', 'Deposits - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-wallet"></i> Deposits</h1></div><div class="page-title-actions"><a href="{{ route('client.deposits.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Top Up</a></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>ID</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
<tbody>@forelse($deposits as $d)<tr>
<td>{{ $d->transaction_id }}</td>
<td>Rp {{ number_format($d->total, 0, ',', '.') }}</td>
<td><span class="badge badge-info">{{ strtoupper($d->payment_method) }}</span></td>
<td>@if($d->status == 'completed')<span class="badge badge-success">Completed</span>@elseif($d->status == 'pending')<span class="badge badge-warning">Pending</span>@else<span class="badge badge-secondary">{{ ucfirst($d->status) }}</span>@endif</td>
<td>{{ $d->created_at->format('d M Y H:i') }}</td>
</tr>@empty<tr><td colspan="5" class="text-center" style="padding:40px;color:var(--gray);">No deposit history</td></tr>@endforelse</tbody>
</table></div>
{{ $deposits->links() }}
</div></div>
@endsection