@extends('layouts.app')
@section('title', '404 Not Found | Hudson Brothers Ltd')
@section('nav_class', 'is-scrolled')
@section('content')
<section class="hb-section hb-flex-center" style="min-height: 80vh; text-align: center;">
    <div class="hb-container">
        <p class="hb-kicker">404 Error</p>
        <h1 class="hb-display hb-accent-bg" style="margin: 16px 0;">Page Not Found</h1>
        <p class="hb-lead" style="margin-bottom: 40px;">The page you're looking for doesn't exist or has been moved.</p>
        <a class="hb-btn hb-btn-primary hb-btn-lg" href="{{ route('home') }}">Return to Homepage</a>
    </div>
</section>
@endsection
