@extends('layouts.app')
@section('title', 'Invoices - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-file-invoice-dollar"></i> Invoices</h1></div></div>
<div class="card"><div class="card-body" style="padding:0;">
<div class="table-container"><table class="data-table">
<thead><tr><th>Invoice #</th><th>User</th><th>Amount</th><th>Status</th><th>Due Date</th><th>Actions</th></tr></thead>
<tbody>@forelse($invoices as $invoice)<tr>
<td>{{ $invoice->invoice_number }}</td>
<td>{{ $invoice->user->name ?? 'N/A' }}</td>
<td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
<td>@if($invoice->status == 'paid')<span class="badge badge-success">Paid</span>@elseif($invoice->isOverdue())<span class="badge badge-danger">Overdue</span>@elseif($invoice->status == 'unpaid')<span class="badge badge-warning">Unpaid</span>@else<span class="badge badge-secondary">{{ ucfirst($invoice->status) }}</span>@endif</td>
<td>{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</td>
<td><a href="{{ route('admin.invoices.show', $invoice) }}" class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></a></td>
</tr>@empty<tr><td colspan="6" class="text-center" style="padding:40px;color:var(--gray);">No data</td></tr>@endforelse</tbody>
</table></div>
{{ $invoices->links() }}
</div></div>
@endsection