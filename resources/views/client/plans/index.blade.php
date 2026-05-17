@extends('layouts.app')
@section('title', 'Plans - PteroBill')
@section('content')
<style>
.plan-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);overflow:hidden;transition:var(--transition);display:flex;flex-direction:column;}
.plan-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);border-color:var(--primary);}
.plan-header{padding:24px;text-align:center;border-bottom:1px solid var(--border);}
.plan-name{font-size:20px;font-weight:700;margin-bottom:4px;}
.plan-desc{font-size:13px;color:var(--gray);}
.plan-price{padding:20px 24px;text-align:center;}
.plan-price .amount{font-size:32px;font-weight:800;color:var(--primary);}
.plan-features{padding:0 24px;flex:1;}
.plan-features li{padding:8px 0;font-size:14px;display:flex;align-items:center;gap:8px;border-bottom:1px solid var(--border);}
.plan-features li i{color:var(--success);font-size:12px;}
.plan-footer{padding:20px 24px;border-top:1px solid var(--border);}
.plan-footer .btn{width:100%;justify-content:center;}
.featured-plans{margin-bottom:32px;}
.section-title{font-size:20px;font-weight:700;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
</style>
@if($featured->count() > 0)
<div class="section-title"><i class="fas fa-star text-warning"></i> Featured Plans</div>
<div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(280px,1fr));margin-bottom:40px;">
@foreach($featured as $plan)
<div class="plan-card" style="border-color:var(--primary);position:relative;">
<div style="position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--primary),var(--secondary));"></div>
<div class="plan-header"><div class="plan-name">{{ $plan->name }}</div><div class="plan-desc">{{ Str::limit($plan->description, 50) }}</div></div>
<div class="plan-price"><div class="amount">{{ $plan->formatted_price }}</div><div class="text-sm" style="color:var(--gray);">/ monthly</div></div>
<div class="plan-features"><ul><li><i class="fas fa-check-circle"></i> {{ $plan->cpu_limit }}% CPU</li><li><i class="fas fa-check-circle"></i> {{ $plan->memory }} MB RAM</li><li><i class="fas fa-check-circle"></i> {{ $plan->disk }} MB Disk</li><li><i class="fas fa-check-circle"></i> {{ $plan->databases }} Databases</li><li><i class="fas fa-check-circle"></i> {{ $plan->backups }} Backups</li></ul></div>
<div class="plan-footer"><a href="{{ route('client.plans.show', $plan) }}" class="btn btn-primary"><i class="fas fa-shopping-cart"></i> Order Now</a></div>
</div>
@endforeach
</div>
@endif
<div class="section-title"><i class="fas fa-box-open text-primary"></i> All Plans</div>
<div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(280px,1fr));">
@forelse($plans as $plan)
<div class="plan-card">
<div class="plan-header"><div class="plan-name">{{ $plan->name }}</div><div class="plan-desc">{{ Str::limit($plan->description, 50) }}</div></div>
<div class="plan-price"><div class="amount">{{ $plan->formatted_price }}</div><div class="text-sm" style="color:var(--gray);">/ monthly</div></div>
<div class="plan-features"><ul><li><i class="fas fa-check-circle"></i> {{ $plan->cpu_limit }}% CPU</li><li><i class="fas fa-check-circle"></i> {{ $plan->memory }} MB RAM</li><li><i class="fas fa-check-circle"></i> {{ $plan->disk }} MB Disk</li></ul></div>
<div class="plan-footer"><a href="{{ route('client.plans.show', $plan) }}" class="btn btn-primary"><i class="fas fa-shopping-cart"></i> Order</a></div>
</div>
@empty<div style="grid-column:1/-1;" class="empty-state"><img src="{{ asset('assets/images/pterobill_empty.png') }}" alt=""><h3>No plans available</h3></div>@endforelse
</div>
@endsection