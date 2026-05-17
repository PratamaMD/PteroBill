@extends('layouts.app')
@section('title', 'Payment - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-qrcode"></i> Payment</h1></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Scan QRIS</h2></div><div class="card-body">
@if($qrCode)<div class="qr-container" style="text-align:center;"><img src="{{ $qrCode }}" alt="QRIS" style="max-width:280px;border-radius:var(--radius);"></div>
<div style="text-align:center;margin-top:16px;color:var(--gray);font-size:14px;"><p><i class="fas fa-info-circle text-primary"></i> Open your e-wallet app and scan the QR code above</p></div>
@else<div class="empty-state"><p>QR code unavailable</p></div>@endif
</div></div>
<div class="card"><div class="card-header"><h2>Payment Details</h2></div><div class="card-body">
<div id="paymentStatus" style="text-align:center;padding:24px;background:rgba(245,158,11,0.1);border-radius:var(--radius);margin-bottom:20px;">
<i class="fas fa-clock" style="font-size:32px;color:var(--warning);margin-bottom:8px;"></i><h3>Waiting for Payment</h3><p style="color:var(--gray);font-size:14px;">Please complete the payment using your e-wallet app</p>
</div>
<div style="margin-bottom:16px;">
<div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);"><span style="color:var(--gray);">Transaction ID</span><span class="font-bold">{{ $transaction->transaction_id }}</span></div>
<div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);"><span style="color:var(--gray);">Amount</span><span class="font-bold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span></div>
<div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);"><span style="color:var(--gray);">Fee</span><span class="font-bold">Rp {{ number_format($transaction->fee, 0, ',', '.') }}</span></div>
<div style="display:flex;justify-content:space-between;padding:10px 0;"><span style="color:var(--gray);">Total</span><span class="font-bold" style="font-size:18px;color:var(--primary);">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span></div>
</div>
<a href="{{ route('client.deposits.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div></div>
</div>
<script>function checkStatus(){fetch('{{ route('client.deposits.status', $transaction) }}').then(r=>r.json()).then(data=>{if(data.status==='completed'){document.getElementById('paymentStatus').innerHTML='<i class="fas fa-check-circle" style="font-size:32px;color:var(--success);margin-bottom:8px;"></i><h3>Payment Successful!</h3><p style="color:var(--gray);font-size:14px;">Your balance has been updated.</p>';document.getElementById('paymentStatus').style.background='rgba(16,185,129,0.1)';setTimeout(()=>window.location.href='{{ route('client.dashboard') }}',2000);}});}setInterval(checkStatus,5000);</script>
@endsection