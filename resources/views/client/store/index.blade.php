@extends('layouts.app')
@section('title', 'Store - PteroBill')
@section('content')
<style>
.plan-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);overflow:hidden;transition:var(--transition);display:flex;flex-direction:column;}
.plan-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:var(--primary);}
.plan-header{padding:24px;text-align:center;border-bottom:1px solid var(--border);}
.plan-name{font-size:20px;font-weight:700;}
.plan-price{padding:20px 24px;text-align:center;}
.plan-price .amount{font-size:32px;font-weight:800;color:var(--primary);}
.plan-features{padding:0 24px;flex:1;}
.plan-features li{padding:8px 0;font-size:14px;display:flex;align-items:center;gap:8px;border-bottom:1px solid var(--border);}
.plan-features li i{color:var(--success);font-size:12px;}
.plan-footer{padding:20px 24px;border-top:1px solid var(--border);}
.plan-footer .btn{width:100%;justify-content:center;}
</style>
<div class="page-title"><div><h1><i class="fas fa-store"></i> Store</h1></div></div>
<div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(300px,1fr));">
@forelse($plans as $plan)
<div class="plan-card">
<div class="plan-header"><div class="plan-name">{{ $plan->name }}</div><div style="font-size:13px;color:var(--gray);margin-top:4px;">{{ Str::limit($plan->description, 50) }}</div></div>
<div class="plan-price"><div class="amount">{{ $plan->formatted_price }}</div><div style="font-size:14px;color:var(--gray);">/ monthly</div></div>
<div class="plan-features"><ul><li><i class="fas fa-check-circle"></i> {{ $plan->cpu_limit }}% CPU</li><li><i class="fas fa-check-circle"></i> {{ $plan->memory }} MB RAM</li><li><i class="fas fa-check-circle"></i> {{ $plan->disk }} MB Disk</li><li><i class="fas fa-check-circle"></i> {{ $plan->databases }} Databases</li><li><i class="fas fa-check-circle"></i> {{ $plan->backups }} Backups</li></ul></div>
<div class="plan-footer"><a href="{{ route('client.plans.show', $plan) }}" class="btn btn-primary"><i class="fas fa-shopping-cart"></i> Order Now</a></div>
</div>
@empty<div style="grid-column:1/-1;" class="empty-state"><img src="{{ asset('assets/images/pterobill_empty.png') }}" alt=""><h3>No plans available</h3></div>@endforelse
</div>
@endsection