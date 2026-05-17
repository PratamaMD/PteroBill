@extends('layouts.app')
@section('title', 'My Invoices - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-file-invoice-dollar"></i> My Invoices</h1></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>Invoice #</th><th>Description</th><th>Amount</th><th>Status</th><th>Due Date</th><th>Actions</th></tr></thead>
<tbody>@forelse($invoices as $invoice)<tr>
<td>{{ $invoice->invoice_number }}</td>
<td>{{ Str::limit($invoice->description, 30) }}</td>
<td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
<td>@if($invoice->status == 'paid')<span class="badge badge-success">Paid</span>@elseif($invoice->isOverdue())<span class="badge badge-danger">Overdue</span>@elseif($invoice->status == 'unpaid')<span class="badge badge-warning">Unpaid</span>@else<span class="badge badge-secondary">{{ ucfirst($invoice->status) }}</span>@endif</td>
<td>{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</td>
<td><div style="display:flex;gap:6px;"><a href="{{ route('client.invoices.show', $invoice) }}" class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></a>@if(!$invoice->isPaid())<form method="POST" action="{{ route('client.payments.pay', $invoice) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-sm btn-success"><i class="fas fa-credit-card"></i> Pay</button></form>@endif</div></td>
</tr>@empty<tr><td colspan="6" class="text-center" style="padding:40px;color:var(--gray);"><div class="empty-state"><p>No invoices found</p></div></td></tr>@endforelse</tbody>
</table></div>
{{ $invoices->links() }}
</div></div>
@endsection