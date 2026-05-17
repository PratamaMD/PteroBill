@extends('layouts.app')
@section('title', 'Top Up - PteroBill')
@section('content')
<div class="page-title"><div><h1><i class="fas fa-wallet"></i> Top Up Balance</h1></div></div>
<div class="grid grid-2">
<div class="card"><div class="card-header"><h2>Enter Amount</h2></div><div class="card-body">
<form method="POST" action="{{ route('client.deposits.store') }}">@csrf
<div class="form-group"><label class="form-label">Select Amount</label><div class="grid grid-3" style="gap:10px;margin-bottom:16px;">
@foreach($presetAmounts as $amt)<button type="button" class="btn btn-secondary amount-btn" onclick="document.getElementById('customAmount').value={{ $amt }}" style="padding:12px;">Rp {{ number_format($amt, 0, ',', '.') }}</button>@endforeach
</div></div>
<div class="form-group"><label class="form-label">Or enter custom amount</label><input type="number" name="amount" id="customAmount" class="form-input" placeholder="10000" min="1000" required></div>
<button type="submit" class="btn btn-success" style="width:100%;"><i class="fas fa-qrcode"></i> Generate QRIS</button>
</form>
</div></div>
<div class="card"><div class="card-header"><h2><i class="fas fa-info-circle text-info"></i> Information</h2></div><div class="card-body" style="font-size:14px;color:var(--gray);line-height:1.8;">
<p><i class="fas fa-check text-success"></i> Minimum deposit: Rp 1,000</p>
<p><i class="fas fa-check text-success"></i> Payment via QRIS (Pakasir)</p>
<p><i class="fas fa-check text-success"></i> Balance is added automatically after payment</p>
<p><i class="fas fa-check text-success"></i> All amounts in Indonesian Rupiah (IDR)</p>
</div></div>
</div>
@endsection