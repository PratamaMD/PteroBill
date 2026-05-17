@extends('layouts.app')
@section('title', 'Welcome - PteroBill')
@section('content')
<style>
.welcome-hero {
    text-align: center;
    padding: 80px 20px;
    background: linear-gradient(135deg, var(--dark) 0%, var(--dark-light) 100%);
    border-radius: var(--radius);
    color: var(--white);
    margin-bottom: 40px;
}
.welcome-hero img { max-width: 500px; width: 100%; margin-bottom: 30px; }
.welcome-hero h1 { font-size: 42px; font-weight: 800; margin-bottom: 16px; }
.welcome-hero p { font-size: 18px; color: var(--gray-light); max-width: 600px; margin: 0 auto 30px; }
.welcome-hero .btn { font-size: 16px; padding: 14px 32px; }

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}
.feature-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 28px;
    text-align: center;
    border: 1px solid var(--border);
    transition: var(--transition);
}
.feature-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
.feature-card i {
    font-size: 40px;
    margin-bottom: 16px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.feature-card h3 { font-size: 18px; font-weight: 700; margin-bottom: 8px; }
.feature-card p { font-size: 14px; color: var(--gray); }

@media (max-width: 768px) {
    .welcome-hero { padding: 40px 16px; }
    .welcome-hero h1 { font-size: 28px; }
    .welcome-hero p { font-size: 16px; }
}
</style>

<div class="welcome-hero">
    <img src="{{ asset('assets/images/pterobill_hero.png') }}" alt="PteroBill">
    <h1>PteroBill</h1>
    <p>{{ __('welcome.subtitle') }}</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt"></i> {{ __('welcome.login') }}
        </a>
        <a href="{{ route('register') }}" class="btn btn-success btn-lg">
            <i class="fas fa-user-plus"></i> {{ __('welcome.register') }}
        </a>
    </div>
</div>

<div class="features-grid">
    <div class="feature-card">
        <i class="fas fa-server"></i>
        <h3>{{ __('welcome.feature1_title') }}</h3>
        <p>{{ __('welcome.feature1_desc') }}</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-credit-card"></i>
        <h3>{{ __('welcome.feature2_title') }}</h3>
        <p>{{ __('welcome.feature2_desc') }}</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-qrcode"></i>
        <h3>{{ __('welcome.feature3_title') }}</h3>
        <p>{{ __('welcome.feature3_desc') }}</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-shield-alt"></i>
        <h3>{{ __('welcome.feature4_title') }}</h3>
        <p>{{ __('welcome.feature4_desc') }}</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-mobile-alt"></i>
        <h3>{{ __('welcome.feature5_title') }}</h3>
        <p>{{ __('welcome.feature5_desc') }}</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-globe"></i>
        <h3>{{ __('welcome.feature6_title') }}</h3>
        <p>{{ __('welcome.feature6_desc') }}</p>
    </div>
</div>
@endsection