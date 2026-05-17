@extends('layouts.app')
@section('title', 'Dashboard - PteroBill')
@section('content')
<div class="page-title">
    <div>
        <h1>{{ __('dashboard.welcome', ['name' => auth()->user()->name]) }}</h1>
        <div class="breadcrumb">
            <span>{{ __('dashboard.overview') }}</span>
        </div>
    </div>
    <div class="page-title-actions">
        <a href="{{ route('client.deposits.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> {{ __('dashboard.top_up') }}
        </a>
        <a href="{{ route('client.store.index') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ __('dashboard.new_server') }}
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-server"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['total_servers'] }}</div>
            <div class="stat-label">{{ __('dashboard.my_servers') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['active_servers'] }}</div>
            <div class="stat-label">{{ __('dashboard.active_servers') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-file-invoice-dollar"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['pending_invoices'] }}</div>
            <div class="stat-label">{{ __('dashboard.pending_invoices') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-wallet"></i></div>
        <div class="stat-info">
            <div class="stat-value">{{ auth()->user()->formatted_balance }}</div>
            <div class="stat-label">{{ __('dashboard.my_balance') }}</div>
        </div>
    </div>
</div>

@if($announcements->count() > 0)
@foreach($announcements as $announcement)
<div class="alert alert-{{ $announcement->type }}">
    <i class="fas fa-bullhorn"></i>
    <strong>{{ $announcement->title }}</strong> - {{ $announcement->content }}
</div>
@endforeach
@endif

<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-server text-primary"></i> {{ __('dashboard.my_servers') }}</h2>
            <a href="{{ route('client.servers.index') }}" class="btn btn-sm btn-secondary">{{ __('common.view_all') }}</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-container">
                <table class="data-table">
                    <thead><tr><th>{{ __('common.name') }}</th><th>{{ __('common.status') }}</th><th>{{ __('common.expires') }}</th></tr></thead>
                    <tbody>
                        @forelse($servers as $server)
                        <tr>
                            <td><a href="{{ route('client.servers.show', $server) }}">{{ $server->name }}</a></td>
                            <td>{!! $server->status_badge !!}</td>
                            <td>{{ $server->expires_at ? $server->expires_at->format('d M Y') : '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center" style="padding:24px;color:var(--gray);">
                            <div class="empty-state" style="padding:20px;">
                                <img src="{{ asset('assets/images/pterobill_empty.png') }}" style="width:120px;" alt="">
                                <p>{{ __('dashboard.no_servers') }}</p>
                                <a href="{{ route('client.store.index') }}" class="btn btn-primary btn-sm">{{ __('dashboard.order_server') }}</a>
                            </div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-file-invoice-dollar text-orange"></i> {{ __('dashboard.my_invoices') }}</h2>
            <a href="{{ route('client.invoices.index') }}" class="btn btn-sm btn-secondary">{{ __('common.view_all') }}</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-container">
                <table class="data-table">
                    <thead><tr><th>{{ __('common.invoice') }}</th><th>{{ __('common.amount') }}</th><th>{{ __('common.status') }}</th></tr></thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                            <td>{!! $invoice->status_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center" style="padding:24px;color:var(--gray);">{{ __('common.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection