@extends('layouts.app')

@section('title', 'Hudson Brothers Ltd | Certified Aggregates & Quarry Materials')
@section('meta_description', 'Hudson Brothers Ltd supplies certified aggregate products, sands, gravels, and quarry materials from Philipstown Quarry, Blessington, Co. Wicklow. Established 1971.')
@section('nav_class', 'is-hero')

@push('styles')
<style>
  /* Hero mobile gradient fallback when Three.js is disabled */
  @media (max-width: 767px) {
    .hb-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      z-index: 0;
      background: radial-gradient(ellipse 120% 80% at 30% 60%, rgba(200,146,42,0.08) 0%, transparent 60%);
      pointer-events: none;
    }
  }
</style>
@endpush

@section('content')

{{-- ===============================================
     HERO SECTION
     =============================================== --}}
<section class="hb-hero" aria-label="Hudson Brothers Ltd homepage hero">

    {{-- Three.js canvas (desktop) --}}
    <canvas id="hb-three-canvas" aria-hidden="true"></canvas>

    {{-- Background video --}}
    <video class="hb-hero-video" autoplay muted loop playsinline aria-hidden="true" preload="metadata">
        <source src="{{ asset('assets/videos/Homepage_video_processed.mp4') }}" type="video/mp4">
    </video>

    {{-- Overlay --}}
    <div class="hb-hero-overlay" aria-hidden="true"></div>

    {{-- Content --}}
    <div class="hb-hero-content">
        <div class="hb-container">
            <div style="max-width: 720px;">

                <div class="hb-hero-eyebrow">
                    <span>
                        <i class="fa-solid fa-certificate" aria-hidden="true" style="margin-right: 6px;"></i>
                        Established 1971 · Philipstown Quarry
                    </span>
                </div>

                <h1 class="hb-hero-title">
                    Providing Top Quality<br>
                    Product for Over<br>
                    <em>50 Years</em>
                </h1>

                <p class="hb-hero-desc">
                    Certified aggregate products from Philipstown Quarry in Blessington, Co. Wicklow — supplied with a commitment to quality products and excellent service.
                </p>

                <div class="hb-hero-actions">
                    <a class="hb-btn hb-btn-hero" href="{{ route('products') }}">
                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        View Product List
                    </a>
                    <a class="hb-btn hb-btn-hero-outline" href="{{ route('contact') }}">
                        Contact Us
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="hb-hero-scroll" aria-hidden="true">
        <span>Scroll</span>
        <div class="hb-hero-scroll-line"></div>
    </div>

    {{-- Trust strip --}}
    <div class="hb-hero-trust" aria-label="Key highlights">
        <div class="hb-trust-item">
            <i class="fa-solid fa-certificate" aria-hidden="true"></i>
            EN Certified Products
        </div>
        <div class="hb-trust-item">
            <i class="fa-solid fa-flask-vial" aria-hidden="true"></i>
            Onsite Laboratory
        </div>
        <div class="hb-trust-item">
            <i class="fa-solid fa-truck" aria-hidden="true"></i>
            Fleet Delivery Available
        </div>
        <div class="hb-trust-item">
            <i class="fa-solid fa-road" aria-hidden="true"></i>
            Civil Engineering Supply
        </div>
    </div>

</section>

{{-- ===============================================
     STATS BAND
     =============================================== --}}
<section class="hb-stats-band" aria-label="Key statistics">
    <div class="hb-container">
        <div class="hb-stats-grid">
            <div class="hb-stat-item hb-reveal">
                <span class="hb-stat-number" data-counter="1971">1971</span>
                <span class="hb-stat-label">Established</span>
            </div>
            <div class="hb-stat-item hb-reveal" style="--reveal-delay: 80ms;">
                <span class="hb-stat-number"><span data-counter="50">50</span>+</span>
                <span class="hb-stat-label">Years in Business</span>
            </div>
            <div class="hb-stat-item hb-reveal" style="--reveal-delay: 160ms;">
                <span class="hb-stat-number">
                    <i class="fa-solid fa-certificate" style="font-size: 0.7em;" aria-hidden="true"></i>
                </span>
                <span class="hb-stat-label">Certified Products</span>
            </div>
            <div class="hb-stat-item hb-reveal" style="--reveal-delay: 240ms;">
                <span class="hb-stat-number">
                    <i class="fa-solid fa-flask-vial" style="font-size: 0.7em;" aria-hidden="true"></i>
                </span>
                <span class="hb-stat-label">Onsite Laboratory</span>
            </div>
            <div class="hb-stat-item hb-reveal" style="--reveal-delay: 320ms;">
                <span class="hb-stat-number">
                    <i class="fa-solid fa-road" style="font-size: 0.7em;" aria-hidden="true"></i>
                </span>
                <span class="hb-stat-label">Construction &amp; Civil Supply</span>
            </div>
        </div>
    </div>
</section>

{{-- ===============================================
     ABOUT SECTION
     =============================================== --}}
<section class="hb-section" aria-labelledby="about-heading">
    <div class="hb-container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">

            <div class="hb-reveal-left">
                <p class="hb-kicker">Established in 1971</p>
                <div class="hb-divider"></div>
                <h2 class="hb-h2" id="about-heading" style="margin-bottom: 20px;">
                    Certified quarry materials from Philipstown Quarry.
                </h2>
                <p class="hb-body" style="margin-bottom: 16px;">
                    Hudson Brothers Ltd is renowned for high-quality, certified aggregate products from Philipstown Quarry in Blessington, Co. Wicklow. The company remains committed to quality products and excellent service as a leading independent supplier.
                </p>
                <p class="hb-body" style="margin-bottom: 32px;">
                    The state-of-the-art onsite laboratory supports comprehensive aggregate testing, including sieve analysis and compaction tests, helping materials meet EN standards for hydraulically bound materials, SR21 Annex E, and NRA Specifications for Road Works.
                </p>
                <a class="hb-text-link" href="{{ route('about') }}">
                    Learn more about us <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="hb-reveal-right">
                <div class="hb-info-panel">
                    <div class="hb-info-panel-header">
                        <i class="fa-solid fa-mountain-sun" aria-hidden="true"></i>
                        Philipstown Quarry
                    </div>
                    <div class="hb-info-metrics">
                        <div class="hb-metric">
                            <span class="hb-metric-num">1971</span>
                            <span class="hb-metric-label">Founded</span>
                        </div>
                        <div class="hb-metric">
                            <span class="hb-metric-num">50+</span>
                            <span class="hb-metric-label">Years</span>
                        </div>
                        <div class="hb-metric">
                            <span class="hb-metric-num">EN</span>
                            <span class="hb-metric-label">Standards</span>
                        </div>
                    </div>
                    <p class="hb-body">
                        Advanced crushing and grading processes produce materials for construction, building projects, roads, concrete, asphalt, earthworks, retaining walls, and civil engineering applications.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===============================================
     PRODUCTS & SERVICES
     =============================================== --}}
<section class="hb-section" style="background: var(--hb-surface); border-top: 1px solid var(--hb-line); border-bottom: 1px solid var(--hb-line);" aria-labelledby="products-heading">
    <div class="hb-container">

        <div class="hb-section-head centered hb-reveal">
            <p class="hb-kicker">Products and Services</p>
            <div class="hb-divider centered"></div>
            <h2 class="hb-h2" id="products-heading">Materials for local construction and civil engineering projects.</h2>
            <p class="hb-lead" style="margin-top: 16px;">Hudson Brothers Ltd produces quality aggregates, sands, gravels, crushed stone, washed materials, bagged products, and site clearance support for Dublin, North Wicklow, and Kildare.</p>
        </div>

        <div class="hb-grid hb-grid-3" style="gap: 24px;">
            @php
            $services = [
                ['icon' => 'fa-layer-group',    'title' => 'Bulk Aggregate Supply',    'desc' => 'Certified aggregate materials supplied for construction, building, road works, and civil engineering projects.'],
                ['icon' => 'fa-cubes-stacked',  'title' => 'Crushed Stone',            'desc' => 'High performance crushers and screeners produce specified quarried materials for project requirements.'],
                ['icon' => 'fa-water',          'title' => 'Washed Sands and Gravel',  'desc' => 'Modern grading and washing plants produce sands, gravels, and quality limestone pebble.'],
                ['icon' => 'fa-boxes-stacked',  'title' => 'Bagged Products',          'desc' => 'Materials are available in one tonne bags and pallets of 25 kg bags for convenient site placement.'],
                ['icon' => 'fa-truck',          'title' => 'Distribution Fleet',       'desc' => 'An in-house distribution fleet and subcontractors support demanding schedules, with collection also available.'],
                ['icon' => 'fa-recycle',        'title' => 'Site Clearance',           'desc' => 'Hudson Brothers Ltd can offer site clearance haulage and disposal service to local licensed waste facilities.'],
            ];
            @endphp

            @foreach($services as $i => $service)
            <article class="hb-feature-card hb-reveal" style="--reveal-delay: {{ $i * 70 }}ms;">
                <div class="hb-card-icon">
                    <i class="fa-solid {{ $service['icon'] }}" aria-hidden="true"></i>
                </div>
                <h3 class="hb-h4" style="margin-bottom: 12px;">{{ $service['title'] }}</h3>
                <p class="hb-body">{{ $service['desc'] }}</p>
            </article>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 56px;" class="hb-reveal">
            <a class="hb-btn hb-btn-primary hb-btn-lg" href="{{ route('certified') }}">View Certified Products</a>
            <a class="hb-btn hb-btn-outline hb-btn-lg" href="{{ route('products') }}" style="margin-left: 16px;">Open Full Product List</a>
        </div>

    </div>
</section>

{{-- ===============================================
     QUALITY CONTROL
     =============================================== --}}
<section class="hb-section" aria-labelledby="quality-heading">
    <div class="hb-container">
        <div style="display: grid; grid-template-columns: 1fr 1.4fr; gap: 80px; align-items: center;">

            <div class="hb-reveal-left">
                <p class="hb-kicker">Quality Control</p>
                <div class="hb-divider"></div>
                <h2 class="hb-h2" id="quality-heading" style="margin-bottom: 20px;">NSAI compliant quality support from an onsite laboratory.</h2>
                <p class="hb-body" style="margin-bottom: 32px;">
                    The Quality Division operates from the state-of-the-art onsite laboratory at New Paddocks, Blessington. In-house testing forms the foundation of Hudson's quality conformity, with outsourced testing at accredited laboratories providing additional compliance assurance.
                </p>
                <a class="hb-text-link" href="{{ route('quality') }}">
                    Read about quality control <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="hb-reveal-right">
                <div class="hb-quality-grid">
                    <div class="hb-quality-item">
                        <div class="hb-quality-icon">
                            <i class="fa-solid fa-microscope" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3>Comprehensive Testing</h3>
                            <p>Modern laboratory equipment supports aggregate testing and consistent product quality.</p>
                        </div>
                    </div>
                    <div class="hb-quality-item">
                        <div class="hb-quality-icon">
                            <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3>Certified Standards</h3>
                            <p>Aggregates are third-party tested and certified to EN standards, including SR21 Annex E and NRA Specifications for Road Works.</p>
                        </div>
                    </div>
                    <div class="hb-quality-item">
                        <div class="hb-quality-icon">
                            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3>NSAI Compliance</h3>
                            <p>All processes adhere to NSAI standards ensuring regulatory compliance and product integrity.</p>
                        </div>
                    </div>
                    <div class="hb-quality-item">
                        <div class="hb-quality-icon">
                            <i class="fa-solid fa-vial-circle-check" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3>Third-Party Verified</h3>
                            <p>External accredited laboratory testing provides independent compliance assurance.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===============================================
     PROCESS TIMELINE
     =============================================== --}}
<section class="hb-section" style="background: var(--hb-surface); border-top: 1px solid var(--hb-line);" aria-labelledby="process-heading">
    <div class="hb-container">

        <div class="hb-section-head centered hb-reveal">
            <p class="hb-kicker">How We Support Projects</p>
            <div class="hb-divider centered"></div>
            <h2 class="hb-h2" id="process-heading">From material production to collection or delivery.</h2>
        </div>

        <div class="hb-process">
            @php
            $steps = [
                ['num' => '01', 'title' => 'Enquiry',    'desc' => 'Discuss the project, quantity, and required material type with our team.'],
                ['num' => '02', 'title' => 'Selection',  'desc' => 'Identify suitable aggregates, sands, gravels, or bagged products for your project.'],
                ['num' => '03', 'title' => 'Production', 'desc' => 'Use crushing, screening, grading, and washing processes to produce your materials.'],
                ['num' => '04', 'title' => 'Testing',    'desc' => 'Support material conformity through onsite and accredited third-party testing.'],
                ['num' => '05', 'title' => 'Collection', 'desc' => 'Materials can be collected at the quarry in Blessington at your convenience.'],
                ['num' => '06', 'title' => 'Delivery',   'desc' => 'Fleet and subcontractor support can meet demanding project schedules.'],
            ];
            @endphp

            @foreach($steps as $i => $step)
            <div class="hb-process-step hb-reveal" style="--reveal-delay: {{ $i * 80 }}ms;">
                <div class="hb-process-step-num">{{ $step['num'] }}</div>
                <h3>{{ $step['title'] }}</h3>
                <p>{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>

    </div>
</section>

{{-- ===============================================
     CTA SECTION
     =============================================== --}}
<section class="hb-cta" aria-labelledby="cta-heading">
    <div class="hb-container">
        <div class="hb-cta-inner">
            <div class="hb-cta-text hb-reveal-left">
                <p class="hb-kicker">Product Enquiries</p>
                <h2 class="hb-h2" id="cta-heading">
                    Need certified aggregates, sands,<br>
                    gravels, or site clearance support?
                </h2>
            </div>
            <div class="hb-reveal-right">
                <a class="hb-btn hb-btn-primary hb-btn-lg" href="{{ route('contact') }}">
                    Contact Hudson Brothers Ltd
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Fix grid responsive for about and quality sections on mobile
(function() {
  function fixGrids() {
    var isMobile = window.innerWidth < 900;
    document.querySelectorAll('.hb-section [style*="grid-template-columns: 1fr 1fr"], .hb-section [style*="grid-template-columns: 1fr 1.4fr"]').forEach(function(el) {
      el.style.gridTemplateColumns = isMobile ? '1fr' : '';
    });
  }
  fixGrids();
  window.addEventListener('resize', fixGrids, {passive: true});
})();
</script>
@endpush
