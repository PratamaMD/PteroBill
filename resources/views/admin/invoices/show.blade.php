@extends('layouts.app')
@section('title', 'Invoice ' . $invoice->invoice_number . ' - PteroBill')
@section('content')
<div class="page-title"><div><h1>Invoice {{ $invoice->invoice_number }}</h1></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Invoice Details</h2></div><div class="card-body">
<p><strong>User:</strong> {{ $invoice->user->name ?? 'N/A' }}</p>
<p><strong>Description:</strong> {{ $invoice->description }}</p>
<p><strong>Subtotal:</strong> Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</p>
<p><strong>Total:</strong> Rp {{ number_format($invoice->total, 0, ',', '.') }}</p>
<p><strong>Status:</strong> @if($invoice->status == 'paid')<span class="badge badge-success">Paid</span>@elseif($invoice->isOverdue())<span class="badge badge-danger">Overdue</span>@elseif($invoice->status == 'unpaid')<span class="badge badge-warning">Unpaid</span>@else<span class="badge badge-secondary">{{ ucfirst($invoice->status) }}</span>@endif</p>
<p><strong>Due Date:</strong> {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</p>
</div></div>
<div class="card"><div class="card-header"><h2>Update Status</h2></div><div class="card-body">
<form method="POST" action="{{ route('admin.invoices.status', $invoice) }}">@csrf
<div class="form-group"><label class="form-label">Status</label><select name="status" class="form-select"><option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>Paid</option><option value="unpaid" {{ $invoice->status == 'unpaid' ? 'selected' : '' }}>Unpaid</option><option value="cancelled">Cancelled</option><option value="refunded">Refunded</option></select></div>
<button type="submit" class="btn btn-primary">Update</button>
</form>
</div></div>
</div>
@endsection