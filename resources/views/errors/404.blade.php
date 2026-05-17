@extends('layouts.app')
@section('title', '404 - Page Not Found')
@section('content')
<div class="empty-state">
    <img src="{{ asset('assets/images/pterobill_404.png') }}" alt="404">
    <h3>404 - {{ __('errors.page_not_found') }}</h3>
    <p>{{ __('errors.page_not_found_desc') }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary">
        <i class="fas fa-home"></i> {{ __('common.go_home') }}
    </a>
</div>
@endsection