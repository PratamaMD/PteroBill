@extends('layouts.app')
@section('title', 'Admin Dashboard - PteroBill')
@section('content')
<div class="page-title">
    <div>
        <h1>{{ __('dashboard.admin_title') }}</h1>
        <div class="breadcrumb">
            <span>{{ __('dashboard.overview') }}</span>
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
            <div class="stat-label">{{ __('dashboard.total_users') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-server"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ number_format($stats['active_servers']) }}</div>
            <div class="stat-label">{{ __('dashboard.active_servers') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-file-invoice-dollar"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ number_format($stats['unpaid_invoices']) }}</div>
            <div class="stat-label">{{ __('dashboard.unpaid_invoices') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <div class="stat-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
            <div class="stat-label">{{ __('dashboard.total_revenue') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ number_format($stats['pending_transactions']) }}</div>
            <div class="stat-label">{{ __('dashboard.pending_transactions') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon indigo"><i class="fas fa-headset"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ number_format($stats['open_tickets']) }}</div>
            <div class="stat-label">{{ __('dashboard.open_tickets') }}</div>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-file-invoice-dollar text-primary"></i> {{ __('dashboard.recent_invoices') }}</h2>
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-sm btn-secondary">{{ __('common.view_all') }}</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-container">
                <table class="data-table">
                    <thead><tr><th>{{ __('common.invoice') }}</th><th>{{ __('common.user') }}</th><th>{{ __('common.amount') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                    <tbody>
                        @forelse($recentInvoices as $invoice)
                        <tr>
                            <td><a href="{{ route('admin.invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a></td>
                            <td>{{ $invoice->user->name ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                            <td>{!! $invoice->status_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center" style="padding:24px;color:var(--gray);">{{ __('common.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-exchange-alt text-success"></i> {{ __('dashboard.recent_transactions') }}</h2>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-secondary">{{ __('common.view_all') }}</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-container">
                <table class="data-table">
                    <thead><tr><th>{{ __('common.id') }}</th><th>{{ __('common.user') }}</th><th>{{ __('common.amount') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                    <tbody>
                        @forelse($recentTransactions as $tx)
                        <tr>
                            <td>{{ $tx->transaction_id }}</td>
                            <td>{{ $tx->user->name ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($tx->total, 0, ',', '.') }}</td>
                            <td>{!! $tx->status_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center" style="padding:24px;color:var(--gray);">{{ __('common.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-headset text-warning"></i> {{ __('dashboard.open_tickets') }}</h2>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-sm btn-secondary">{{ __('common.view_all') }}</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-container">
                <table class="data-table">
                    <thead><tr><th>{{ __('common.ticket') }}</th><th>{{ __('common.user') }}</th><th>{{ __('common.subject') }}</th><th>{{ __('common.priority') }}</th></tr></thead>
                    <tbody>
                        @forelse($recentTickets as $ticket)
                        <tr>
                            <td>{{ $ticket->ticket_number }}</td>
                            <td>{{ $ticket->user->name ?? 'N/A' }}</td>
                            <td>{{ Str::limit($ticket->subject, 30) }}</td>
                            <td>{!! $ticket->priority_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center" style="padding:24px;color:var(--gray);">{{ __('common.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-line text-purple"></i> {{ __('dashboard.monthly_revenue') }}</h2>
        </div>
        <div class="card-body">
            <div style="display:flex;align-items:flex-end;gap:8px;height:200px;">
                @for($i = 1; $i <= 12; $i++)
                    @php $revenue = $monthlyRevenue[$i] ?? 0; @endphp
                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;">
                        <span style="font-size:11px;color:var(--gray);font-weight:600;">
                            {{ $revenue > 0 ? 'Rp ' . number_format($revenue/1000, 0) . 'k' : '-' }}
                        </span>
                        <div style="width:100%;background:var(--primary);border-radius:4px;opacity:0.8;transition:var(--transition);"
                             onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'"
                             title="Rp {{ number_format($revenue, 0, ',', '.') }}"
                             style="height:{{ $revenue > 0 ? min(($revenue / max($monthlyRevenue ?: [1]) * 160), 160) : 4 }}px;background:var(--primary);border-radius:4px;width:100%;">
                        </div>
                        <span style="font-size:11px;color:var(--gray);">{{ date('M', mktime(0,0,0,$i,1)) }}</span>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>
@endsection