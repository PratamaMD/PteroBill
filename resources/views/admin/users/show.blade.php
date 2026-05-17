@extends('layouts.app')
@section('title', $user->name . ' - PteroBill')
@section('content')
<div class="page-title"><div><h1>{{ $user->name }}</h1><p style="color:var(--gray);font-size:14px;">{{ $user->email }}</p></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Profile</h2></div><div class="card-body">
<p><strong>Username:</strong> {{ $user->username }}</p>
<p><strong>Role:</strong> {{ $user->role->name ?? 'N/A' }}</p>
<p><strong>Balance:</strong> {{ $user->formatted_balance }}</p>
<p><strong>Status:</strong> {{ $user->status ? 'Active' : 'Inactive' }}</p>
<p><strong>Member Since:</strong> {{ $user->created_at->format('d M Y') }}</p>
</div></div>
<div class="card"><div class="card-header"><h2>Stats</h2></div><div class="card-body">
<div class="stats-grid" style="grid-template-columns:1fr 1fr;">
<div class="stat-card"><div class="stat-icon blue"><i class="fas fa-server"></i></div><div class="stat-info"><div class="stat-value">{{ $user->servers->count() }}</div><div class="stat-label">Servers</div></div></div>
<div class="stat-card"><div class="stat-icon orange"><i class="fas fa-file-invoice"></i></div><div class="stat-info"><div class="stat-value">{{ $user->invoices->count() }}</div><div class="stat-label">Invoices</div></div></div>
</div>
</div></div>
</div>
@endsection