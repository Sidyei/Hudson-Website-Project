<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO --}}
    <title>@yield('title', 'Hudson Brothers Ltd | Certified Aggregates & Quarry Materials')</title>
    <meta name="description" content="@yield('meta_description', 'Hudson Brothers Ltd supplies certified aggregate products, sands, gravels, and quarry materials from Philipstown Quarry, Blessington, Co. Wicklow.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', 'Hudson Brothers Ltd')">
    <meta property="og:description" content="@yield('meta_description', 'Certified quarry materials from Philipstown Quarry, Co. Wicklow.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('assets/images/HudsonsLogo.png') }}" type="image/png">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    {{-- Design System CSS --}}
    <link rel="stylesheet" href="{{ asset('css/hudson.css') }}">

    {{-- Page-specific CSS --}}
    @stack('styles')

    {{-- Theme: read from localStorage before paint to avoid FOUC --}}
    <script>
        (function() {
            var t = localStorage.getItem('hb-theme');
            if (t === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
</head>
<body data-page="{{ $page ?? '' }}">

{{-- Scroll Progress Bar --}}
<div id="hb-scroll-progress" role="progressbar" aria-label="Page scroll progress" aria-hidden="true"></div>

{{-- Cursor Follower (desktop only) --}}
<div id="hb-cursor" aria-hidden="true"></div>
<div id="hb-cursor-ring" aria-hidden="true"></div>

{{-- Page Transition Overlay --}}
<div id="hb-page-transition" class="hb-page-transition" aria-hidden="true"></div>

{{-- ===== PRELOADER ===== --}}
<div id="hb-preloader" role="status" aria-label="Loading Hudson Brothers Ltd">
    <svg class="preloader-logo" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg"
         aria-hidden="true">
        {{-- H shape from the initials HB --}}
        <path d="M10 10 L10 70" stroke="#c8922a" stroke-width="6" stroke-linecap="round" fill="none"/>
        <path d="M10 40 L40 40" stroke="#c8922a" stroke-width="6" stroke-linecap="round" fill="none"/>
        <path d="M40 10 L40 70" stroke="#c8922a" stroke-width="6" stroke-linecap="round" fill="none"/>
        {{-- B shape --}}
        <path d="M50 10 L50 70" stroke="#a07020" stroke-width="5" stroke-linecap="round" fill="none"/>
        <path d="M50 10 Q72 10 72 25 Q72 40 50 40" stroke="#a07020" stroke-width="5" stroke-linecap="round" fill="none"/>
        <path d="M50 40 Q75 40 75 57 Q75 74 50 70" stroke="#a07020" stroke-width="5" stroke-linecap="round" fill="none"/>
    </svg>
    <div class="preloader-text">Hudson Brothers Ltd</div>
    <div class="preloader-bar">
        <div class="preloader-bar-fill"></div>
    </div>
</div>
{{-- ===== END PRELOADER ===== --}}

{{-- ===== NAVIGATION ===== --}}
<nav class="hb-nav @yield('nav_class', 'is-hero')" role="navigation" aria-label="Primary navigation">
    <div class="hb-nav-inner">

        {{-- Brand --}}
        <a class="hb-brand" href="{{ route('home') }}" aria-label="Hudson Brothers Ltd homepage">
            <img class="hb-brand-logo" src="{{ asset('assets/images/HudsonsLogo.png') }}" alt="Hudson Brothers Ltd" width="40" height="40">
            <span class="hb-brand-text">
                <span class="hb-brand-name">Hudson Brothers</span>
                <span class="hb-brand-sub">Philipstown Quarry</span>
            </span>
        </a>

        {{-- Desktop Links — compact with dropdowns --}}
        <ul class="hb-nav-links" role="list">

            {{-- Shop dropdown --}}
            <li class="hb-nav-item hb-has-dropdown">
                <a class="hb-nav-link hb-nav-link--dropdown" href="{{ route('products') }}" aria-expanded="false" aria-haspopup="true">
                    Shop
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" style="margin-left:4px;transition:transform 0.2s;" aria-hidden="true"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="hb-dropdown" role="menu">
                    <a class="hb-dropdown-item" href="{{ route('products') }}" role="menuitem">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        <div><strong>Product List</strong><span>All aggregates, sands &amp; gravel</span></div>
                    </a>
                    <a class="hb-dropdown-item" href="{{ route('certified') }}" role="menuitem">
                        <i class="fa-solid fa-certificate" aria-hidden="true"></i>
                        <div><strong>Certified Products</strong><span>EN standard certified materials</span></div>
                    </a>
                    <a class="hb-dropdown-item" href="{{ route('cart') }}" role="menuitem">
                        <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                        <div><strong>My Cart</strong><span>View items &amp; request a quote</span></div>
                    </a>
                </div>
            </li>

            {{-- Company dropdown --}}
            <li class="hb-nav-item hb-has-dropdown">
                <a class="hb-nav-link hb-nav-link--dropdown" href="{{ route('about') }}" aria-expanded="false" aria-haspopup="true">
                    Company
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" style="margin-left:4px;transition:transform 0.2s;" aria-hidden="true"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="hb-dropdown" role="menu">
                    <a class="hb-dropdown-item" href="{{ route('about') }}" role="menuitem">
                        <i class="fa-solid fa-building" aria-hidden="true"></i>
                        <div><strong>About Us</strong><span>Our history since 1971</span></div>
                    </a>
                    <a class="hb-dropdown-item" href="{{ route('quality') }}" role="menuitem">
                        <i class="fa-solid fa-microscope" aria-hidden="true"></i>
                        <div><strong>Quality Control</strong><span>NSAI compliant testing</span></div>
                    </a>
                    <a class="hb-dropdown-item" href="{{ route('safety') }}" role="menuitem">
                        <i class="fa-solid fa-hard-hat" aria-hidden="true"></i>
                        <div><strong>Health &amp; Safety</strong><span>Quarry safety standards</span></div>
                    </a>
                    <a class="hb-dropdown-item" href="{{ route('fleet') }}" role="menuitem">
                        <i class="fa-solid fa-truck" aria-hidden="true"></i>
                        <div><strong>Our Fleet</strong><span>Delivery capabilities</span></div>
                    </a>
                </div>
            </li>

            {{-- Media dropdown --}}
            <li class="hb-nav-item hb-has-dropdown">
                <a class="hb-nav-link hb-nav-link--dropdown" href="{{ route('gallery') }}" aria-expanded="false" aria-haspopup="true">
                    Media
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" style="margin-left:4px;transition:transform 0.2s;" aria-hidden="true"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="hb-dropdown" role="menu">
                    <a class="hb-dropdown-item" href="{{ route('gallery') }}" role="menuitem">
                        <i class="fa-solid fa-images" aria-hidden="true"></i>
                        <div><strong>Gallery</strong><span>Quarry &amp; operations photos</span></div>
                    </a>
                    <a class="hb-dropdown-item" href="{{ route('news') }}" role="menuitem">
                        <i class="fa-solid fa-newspaper" aria-hidden="true"></i>
                        <div><strong>News</strong><span>Latest updates</span></div>
                    </a>
                </div>
            </li>

            <li><a class="hb-nav-link" href="{{ route('contact') }}">Contact</a></li>

        </ul>

        {{-- Actions --}}
        <div class="hb-nav-actions">

            {{-- Dark mode toggle --}}
            <button id="hb-theme-toggle" class="hb-theme-toggle" aria-label="Toggle dark mode" title="Toggle dark mode">
                <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            </button>

            {{-- Cart Icon --}}
            <a class="hb-cart-btn" href="{{ route('cart') }}" aria-label="Shopping cart" id="hb-cart-icon">
                <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                <span class="hb-cart-badge" id="hb-cart-badge" aria-live="polite">0</span>
            </a>

            {{-- CTA --}}
            <a class="hb-nav-cta" href="{{ route('contact') }}">Get a Quote</a>


            {{-- Hamburger --}}
            <button id="hb-menu-btn" class="hb-menu-btn" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="hb-mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </div>
</nav>

{{-- Mobile Menu --}}
<div id="hb-mobile-menu" class="hb-mobile-menu" aria-hidden="true" role="dialog" aria-label="Mobile navigation">
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about') }}">About Us</a>
    <a href="{{ route('quality') }}">Quality Control</a>
    <a href="{{ route('certified') }}">Certified Products</a>
    <a href="{{ route('products') }}">Product List</a>
    <a href="{{ route('safety') }}">Health & Safety</a>
    <a href="{{ route('fleet') }}">Our Fleet</a>
    <a href="{{ route('gallery') }}">Gallery</a>
    <a href="{{ route('news') }}">News</a>
    <a href="{{ route('contact') }}" style="color: var(--hb-gold); font-weight: 700;">Get a Quote →</a>
</div>
{{-- ===== END NAVIGATION ===== --}}

{{-- ===== MAIN CONTENT ===== --}}
<main id="main-content">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="hb-alert hb-alert-success hb-container" style="margin-top: 100px;" role="alert">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="hb-alert hb-alert-error hb-container" style="margin-top: 100px;" role="alert">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</main>
{{-- ===== END MAIN CONTENT ===== --}}

{{-- ===== FOOTER ===== --}}
<footer class="hb-footer" role="contentinfo">
    <div class="hb-container">
        <div class="hb-footer-grid">

            {{-- Brand column --}}
            <div class="hb-footer-brand">
                <a href="{{ route('home') }}" class="hb-brand" aria-label="Hudson Brothers Ltd">
                    <img class="hb-brand-logo" src="{{ asset('assets/images/HudsonsLogo.png') }}" alt="" width="40" height="40">
                    <span class="hb-brand-text">
                        <span class="hb-brand-name">Hudson Brothers Ltd</span>
                        <span class="hb-brand-sub">Philipstown Quarry</span>
                    </span>
                </a>
                <p>Certified aggregate products, sands, gravels, and quarry materials supplied from Philipstown Quarry for construction and civil engineering projects.</p>
                <div class="hb-footer-social" aria-label="Social media links">
                    <a href="https://www.facebook.com/p/Hudson-brothers-ltd-100057137123463/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.linkedin.com/company/hudson-brothers-ltd/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            {{-- Quick links --}}
            <div class="hb-footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('quality') }}">Quality Control</a></li>
                    <li><a href="{{ route('safety') }}">Health & Safety</a></li>
                    <li><a href="{{ route('fleet') }}">Our Fleet</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('news') }}">News</a></li>
                </ul>
            </div>

            {{-- Products --}}
            <div class="hb-footer-col">
                <h4>Products & Services</h4>
                <ul>
                    <li><a href="{{ route('products') }}">Aggregates</a></li>
                    <li><a href="{{ route('products') }}">Sands and Gravels</a></li>
                    <li><a href="{{ route('products') }}">Crushed Rock Products</a></li>
                    <li><a href="{{ route('certified') }}">Certified Products</a></li>
                    <li><a href="{{ route('fleet') }}">Collection or Delivery</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div class="hb-footer-col">
                <h4>Contact Information</h4>
                <ul class="hb-footer-contact">
                    <li>
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <span>New Paddocks, Blessington, Co. Wicklow</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <a href="tel:+35345865880">+353 (0)45 865 880</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <a href="mailto:reception@hudsonbrothers.ie">reception@hudsonbrothers.ie</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-clock" aria-hidden="true"></i>
                        <span>Mon–Fri, 7:00 AM – 5:00 PM</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="hb-footer-bottom">
            <p>&copy; {{ date('Y') }} Hudson Brothers Ltd. All Rights Reserved.</p>
            <div class="hb-footer-bottom-links">
                <a href="{{ route('privacy') }}">Privacy Policy</a>
                <a href="{{ route('cookies') }}">Cookie Policy</a>
            </div>
        </div>

    </div>
</footer>
{{-- ===== END FOOTER ===== --}}

{{-- ===== SCRIPTS ===== --}}
{{-- Preloader (runs immediately) --}}
<script src="{{ asset('js/preloader.js') }}"></script>

{{-- Main application --}}
<script src="{{ asset('js/hudson-main.js') }}" defer></script>

{{-- Three.js particle hero (only on home page) --}}
@if(($page ?? '') === 'home')
    <script src="{{ asset('js/three-hero.js') }}" defer></script>
@endif

{{-- Page-specific scripts --}}
@stack('scripts')
{{-- ===== END SCRIPTS ===== --}}

</body>
</html>
