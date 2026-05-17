@extends('layouts.app')
@section('title', 'Transaction - PteroBill')
@section('content')
<div class="page-title"><div><h1>Transaction {{ $transaction->transaction_id }}</h1></div></div>
<div class="card"><div class="card-body">
<p><strong>User:</strong> {{ $transaction->user->name ?? 'N/A' }}</p>
<p><strong>Type:</strong> {{ ucfirst($transaction->type) }}</p>
<p><strong>Amount:</strong> Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
<p><strong>Fee:</strong> Rp {{ number_format($transaction->fee, 0, ',', '.') }}</p>
<p><strong>Total:</strong> Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>
<p><strong>Method:</strong> {{ strtoupper($transaction->payment_method) }}</p>
<p><strong>Status:</strong> @if($transaction->status == 'completed')<span class="badge badge-success">Completed</span>@elseif($transaction->status == 'pending')<span class="badge badge-warning">Pending</span>@elseif($transaction->status == 'failed')<span class="badge badge-danger">Failed</span>@else<span class="badge badge-secondary">{{ ucfirst($transaction->status) }}</span>@endif</p>
<p><strong>Created:</strong> {{ $transaction->created_at->format('d M Y H:i:s') }}</p>
</div></div>
@endsection