@php
$user = auth()->user();
$lang = app()->getLocale();
@endphp
<header class="topbar">
    <div class="topbar-left">
        <button class="toggle-btn" id="toggleSidebar" title="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <button class="toggle-btn d-none" id="mobileMenuBtn" title="Menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="topbar-search">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="{{ __('common.search') }}...">
        </div>
    </div>
    <div class="topbar-right">
        <a href="{{ route('lang.switch', $lang === 'id' ? 'en' : 'id') }}" class="topbar-icon" title="Switch Language">
            <span class="font-bold">{{ strtoupper($lang) }}</span>
        </a>
        <div class="topbar-icon" title="{{ __('common.notifications') }}">
            <i class="fas fa-bell"></i>
        </div>
        <div class="user-menu">
            <img src="{{ $user->avatar ?? asset('assets/images/pterobill_favicon.png') }}" alt="{{ $user->name }}">
            <div class="user-menu-info">
                <div class="name">{{ $user->name }}</div>
                <div class="role">{{ $user->role->name ?? 'Client' }}</div>
            </div>
        </div>
    </div>
</header>