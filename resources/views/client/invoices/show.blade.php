@extends('layouts.app')
@section('title', 'Invoice ' . $invoice->invoice_number . ' - PteroBill')
@section('content')
<div class="page-title"><div><h1>Invoice {{ $invoice->invoice_number }}</h1></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Invoice Details</h2></div><div class="card-body">
<p><strong>Description:</strong> {{ $invoice->description }}</p>
<p><strong>Subtotal:</strong> Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</p>
<p><strong>Tax:</strong> Rp {{ number_format($invoice->tax, 0, ',', '.') }}</p>
<p><strong>Total:</strong> <span style="font-size:18px;font-weight:700;color:var(--primary);">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span></p>
<p><strong>Status:</strong> @if($invoice->status == 'paid')<span class="badge badge-success">Paid</span>@elseif($invoice->isOverdue())<span class="badge badge-danger">Overdue</span>@elseif($invoice->status == 'unpaid')<span class="badge badge-warning">Unpaid</span>@else<span class="badge badge-secondary">{{ ucfirst($invoice->status) }}</span>@endif</p>
<p><strong>Due Date:</strong> {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</p>
</div></div>
<div class="card"><div class="card-header"><h2>Actions</h2></div><div class="card-body">
@if(!$invoice->isPaid())
<form method="POST" action="{{ route('client.payments.pay', $invoice) }}">@csrf<button type="submit" class="btn btn-success" style="width:100%;"><i class="fas fa-credit-card"></i> Pay Now - Rp {{ number_format($invoice->due_amount, 0, ',', '.') }}</button></form>
@else
<div class="alert alert-success"><i class="fas fa-check-circle"></i> This invoice has been paid.</div>
@endif
</div></div>
</div>
@endsection