@extends('layouts.app')
@section('title', 'Settings - PteroBill')
@section('content')
<style>
.settings-tabs { display:flex;gap:4px;margin-bottom:24px;background:var(--white);padding:6px;border-radius:var(--radius-sm);border:1px solid var(--border); }
.settings-tab { padding:10px 20px;border-radius:var(--radius-sm);font-size:14px;font-weight:600;cursor:pointer;border:none;background:none;color:var(--gray);transition:var(--transition); }
.settings-tab:hover { color:var(--dark); }
.settings-tab.active { background:var(--primary);color:var(--white); }
.settings-panel { display:none; }
.settings-panel.active { display:block; }
</style>
<div class="page-title"><div><h1><i class="fas fa-cog"></i> Settings</h1></div></div>
<div class="settings-tabs">
    <button class="settings-tab active" onclick="showTab('general', this)"><i class="fas fa-sliders-h"></i> General</button>
    <button class="settings-tab" onclick="showTab('pterodactyl', this)"><i class="fas fa-server"></i> Pterodactyl</button>
    <button class="settings-tab" onclick="showTab('pakasir', this)"><i class="fas fa-qrcode"></i> Pakasir</button>
    <button class="settings-tab" onclick="showTab('themes', this)"><i class="fas fa-palette"></i> Themes</button>
    <button class="settings-tab" onclick="showTab('payments', this)"><i class="fas fa-credit-card"></i> Payments</button>
</div>
<div class="settings-panel active" id="panel-general">
<div class="card"><div class="card-header"><h2>General Settings</h2></div><div class="card-body">
<form method="POST" action="{{ route('admin.settings.general') }}">@csrf
<div class="grid grid-2">
<div class="form-group"><label class="form-label">Site Name</label><input type="text" name="site_name" class="form-input" value="{{ $general['site_name']->value ?? 'PteroBill' }}"></div>
<div class="form-group"><label class="form-label">Currency</label><input type="text" name="currency" class="form-input" value="{{ $general['currency']->value ?? 'IDR' }}" maxlength="3"></div>
<div class="form-group"><label class="form-label">Timezone</label><input type="text" name="timezone" class="form-input" value="{{ $general['timezone']->value ?? 'Asia/Jakarta' }}"></div>
<div class="form-group"><label class="form-label">Language</label><select name="language" class="form-select"><option value="id" {{ ($general['language']->value ?? 'id') == 'id' ? 'selected' : '' }}>Indonesia</option><option value="en" {{ ($general['language']->value ?? 'id') == 'en' ? 'selected' : '' }}>English</option></select></div>
</div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="registration_enabled" value="1" {{ ($general['registration_enabled']->value ?? true) ? 'checked' : '' }}> Enable Registration</label></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
</form>
</div></div>
</div>
<div class="settings-panel" id="panel-pterodactyl">
<div class="card"><div class="card-header"><h2>Pterodactyl Settings</h2></div><div class="card-body">
<form method="POST" action="{{ route('admin.settings.pterodactyl') }}">@csrf
<div class="grid grid-2">
<div class="form-group"><label class="form-label">Panel URL *</label><input type="url" name="panel_url" class="form-input" value="{{ $pterodactyl->panel_url ?? '' }}" placeholder="https://panel.yourdomain.com" required></div>
<div class="form-group"><label class="form-label">API Key *</label><input type="text" name="api_key" class="form-input" value="{{ $pterodactyl->api_key ?? '' }}" placeholder="ptla_..." required></div>
</div>
<div class="form-group"><label class="remember-me"><input type="checkbox" name="ssl_verify" value="1" {{ ($pterodactyl->ssl_verify ?? true) ? 'checked' : '' }}> Verify SSL</label></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
</form>
</div></div>
</div>
<div class="settings-panel" id="panel-pakasir">
<div class="card"><div class="card-header"><h2>Pakasir QRIS Settings</h2></div><div class="card-body">
<form method="POST" action="{{ route('admin.settings.pakasir') }}">@csrf
<div class="grid grid-2">
<div class="form-group"><label class="form-label">API Key *</label><input type="text" name="pakasir_api_key" class="form-input" value="{{ $pakasir['api_key'] }}" required></div>
<div class="form-group"><label class="form-label">Project Slug *</label><input type="text" name="pakasir_project" class="form-input" value="{{ $pakasir['project'] }}" required></div>
</div>
<div class="alert alert-info"><i class="fas fa-info-circle"></i> Get your API key from <a href="https://app.pakasir.com" target="_blank">app.pakasir.com</a></div>
<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
</form>
</div></div>
</div>
<div class="settings-panel" id="panel-themes">
<div class="card"><div class="card-header"><h2>Themes</h2></div><div class="card-body">
<div class="grid grid-3" style="margin-bottom:24px;">@foreach($themes as $theme)<div class="card" style="text-align:center;padding:20px;"><i class="fas fa-paint-brush" style="font-size:36px;color:var(--primary);margin-bottom:12px;"></i><h3 style="font-size:16px;">{{ $theme->name }}</h3>@if($theme->is_active)<span class="badge badge-success">Active</span>@else<form method="POST" action="{{ route('admin.settings.themes.activate', $theme) }}" style="display:inline;">@csrf<button type="submit" class="btn btn-sm btn-secondary">Activate</button></form>@endif</div>@endforeach</div>
</div></div>
</div>
<div class="settings-panel" id="panel-payments">
<div class="card"><div class="card-header"><h2>Payment Methods</h2></div><div class="card-body">
<div class="table-container" style="margin-bottom:24px;"><table class="data-table">
<thead><tr><th>Name</th><th>Gateway</th><th>Status</th></tr></thead>
<tbody>@forelse($payments as $pmt)<tr><td>{{ $pmt->name }}</td><td><span class="badge badge-info">{{ $pmt->gateway }}</span></td><td>@if($pmt->is_active)<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">Inactive</span>@endif</td></tr>@empty<tr><td colspan="3" class="text-center">No data</td></tr>@endforelse</tbody>
</table></div>
<form method="POST" action="{{ route('admin.settings.payments.store') }}">@csrf
<h3 style="font-size:16px;margin-bottom:16px;">Add Payment Method</h3>
<div class="grid grid-3">
<div class="form-group"><label class="form-label">Name</label><input type="text" name="name" class="form-input" required></div>
<div class="form-group"><label class="form-label">Slug</label><input type="text" name="slug" class="form-input" required></div>
<div class="form-group"><label class="form-label">Gateway</label><input type="text" name="gateway" class="form-input" placeholder="pakasir" required></div>
</div>
<button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add</button>
</form>
</div></div>
</div>
<script>function showTab(tab, btn){document.querySelectorAll('.settings-panel').forEach(p=>p.classList.remove('active'));document.querySelectorAll('.settings-tab').forEach(t=>t.classList.remove('active'));document.getElementById('panel-'+tab).classList.add('active');btn.classList.add('active');}</script>
@endsection