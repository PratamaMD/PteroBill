@php
$isAdmin = auth()->user() && (auth()->user()->isAdmin() || auth()->user()->isStaff());
$user = auth()->user();
@endphp
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('assets/images/pterobill_favicon.png') }}" alt="PteroBill">
        <span>PteroBill</span>
    </div>
    <nav class="sidebar-menu">
        @if($isAdmin)
            <div class="menu-label">{{ __('menu.main') }}</div>
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span class="sidebar-text">{{ __('menu.dashboard') }}</span>
            </a>

            <div class="menu-label">{{ __('menu.management') }}</div>
            <a href="{{ route('admin.users.index') }}" class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span class="sidebar-text">{{ __('menu.users') }}</span>
            </a>
            <a href="{{ route('admin.servers.index') }}" class="menu-item {{ request()->routeIs('admin.servers.*') ? 'active' : '' }}">
                <i class="fas fa-server"></i>
                <span class="sidebar-text">{{ __('menu.servers') }}</span>
            </a>
            <a href="{{ route('admin.plans.index') }}" class="menu-item {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
                <i class="fas fa-box-open"></i>
                <span class="sidebar-text">{{ __('menu.plans') }}</span>
            </a>

            <div class="menu-label">{{ __('menu.finance') }}</div>
            <a href="{{ route('admin.invoices.index') }}" class="menu-item {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i>
                <span class="sidebar-text">{{ __('menu.invoices') }}</span>
                @php $unpaidInv = \App\Models\Invoice::where('status','unpaid')->count(); @endphp
                @if($unpaidInv > 0)
                    <span class="menu-badge">{{ $unpaidInv }}</span>
                @endif
            </a>
            <a href="{{ route('admin.transactions.index') }}" class="menu-item {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i class="fas fa-exchange-alt"></i>
                <span class="sidebar-text">{{ __('menu.transactions') }}</span>
            </a>
            <a href="{{ route('admin.coupons.index') }}" class="menu-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                <i class="fas fa-ticket-alt"></i>
                <span class="sidebar-text">{{ __('menu.coupons') }}</span>
            </a>

            <div class="menu-label">{{ __('menu.support') }}</div>
            <a href="{{ route('admin.tickets.index') }}" class="menu-item {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                <i class="fas fa-headset"></i>
                <span class="sidebar-text">{{ __('menu.tickets') }}</span>
                @php $openTickets = \App\Models\Ticket::where('status','open')->count(); @endphp
                @if($openTickets > 0)
                    <span class="menu-badge">{{ $openTickets }}</span>
                @endif
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="menu-item {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                <i class="fas fa-bullhorn"></i>
                <span class="sidebar-text">{{ __('menu.announcements') }}</span>
            </a>

            <div class="menu-label">{{ __('menu.settings') }}</div>
            <a href="{{ route('admin.settings.index') }}" class="menu-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span class="sidebar-text">{{ __('menu.settings') }}</span>
            </a>
        @else
            <div class="menu-label">{{ __('menu.main') }}</div>
            <a href="{{ route('client.dashboard') }}" class="menu-item {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span class="sidebar-text">{{ __('menu.dashboard') }}</span>
            </a>

            <div class="menu-label">{{ __('menu.services') }}</div>
            <a href="{{ route('client.servers.index') }}" class="menu-item {{ request()->routeIs('client.servers.*') ? 'active' : '' }}">
                <i class="fas fa-server"></i>
                <span class="sidebar-text">{{ __('menu.my_servers') }}</span>
            </a>
            <a href="{{ route('client.store.index') }}" class="menu-item {{ request()->routeIs('client.store.*') ? 'active' : '' }}">
                <i class="fas fa-store"></i>
                <span class="sidebar-text">{{ __('menu.store') }}</span>
            </a>
            <a href="{{ route('client.plans.index') }}" class="menu-item {{ request()->routeIs('client.plans.*') ? 'active' : '' }}">
                <i class="fas fa-box-open"></i>
                <span class="sidebar-text">{{ __('menu.plans') }}</span>
            </a>

            <div class="menu-label">{{ __('menu.finance') }}</div>
            <a href="{{ route('client.invoices.index') }}" class="menu-item {{ request()->routeIs('client.invoices.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i>
                <span class="sidebar-text">{{ __('menu.invoices') }}</span>
                @php $myUnpaid = \App\Models\Invoice::where('user_id', auth()->id())->where('status','unpaid')->count(); @endphp
                @if($myUnpaid > 0)
                    <span class="menu-badge">{{ $myUnpaid }}</span>
                @endif
            </a>
            <a href="{{ route('client.deposits.index') }}" class="menu-item {{ request()->routeIs('client.deposits.*') ? 'active' : '' }}">
                <i class="fas fa-wallet"></i>
                <span class="sidebar-text">{{ __('menu.deposits') }}</span>
            </a>
            <a href="{{ route('client.payments.history') }}" class="menu-item {{ request()->routeIs('client.payments.*') ? 'active' : '' }}">
                <i class="fas fa-history"></i>
                <span class="sidebar-text">{{ __('menu.payment_history') }}</span>
            </a>

            <div class="menu-label">{{ __('menu.support') }}</div>
            <a href="{{ route('client.tickets.index') }}" class="menu-item {{ request()->routeIs('client.tickets.*') ? 'active' : '' }}">
                <i class="fas fa-headset"></i>
                <span class="sidebar-text">{{ __('menu.tickets') }}</span>
                @php $myTickets = \App\Models\Ticket::where('user_id', auth()->id())->where('status','open')->count(); @endphp
                @if($myTickets > 0)
                    <span class="menu-badge">{{ $myTickets }}</span>
                @endif
            </a>

            <div class="menu-label">{{ __('menu.account') }}</div>
            <a href="{{ route('client.profile') }}" class="menu-item {{ request()->routeIs('client.profile*') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i>
                <span class="sidebar-text">{{ __('menu.profile') }}</span>
            </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-item" style="width:100%;border:none;background:none;cursor:pointer;">
                <i class="fas fa-sign-out-alt"></i>
                <span class="sidebar-text">{{ __('menu.logout') }}</span>
            </button>
        </form>
    </div>
</aside>