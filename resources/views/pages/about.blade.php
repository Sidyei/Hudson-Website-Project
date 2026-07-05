@extends('layouts.app')
@section('title', 'About Us | Hudson Brothers Ltd')
@section('meta_description', 'Learn about Hudson Brothers Ltd, established 1971, a leading independent aggregate supplier from Philipstown Quarry in Blessington, Co. Wicklow.')
@section('nav_class', 'is-scrolled')
@section('content')

{{-- Page Hero --}}
<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <p class="hb-kicker hb-reveal">Our Story</p>
        <div class="hb-divider hb-reveal" style="--reveal-delay:80ms;"></div>
        <h1 class="hb-h1 hb-reveal" style="--reveal-delay:120ms; max-width: 640px;">About Hudson Brothers Ltd</h1>
        <p class="hb-lead hb-reveal" style="--reveal-delay:180ms; max-width: 600px; margin-top: 16px;">A leading independent supplier of certified aggregate products since 1971.</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;" class="hb-responsive-grid">
            <div class="hb-reveal-left">
                <h2 class="hb-h2" style="margin-bottom: 20px;">Serving Ireland's construction industry since 1971.</h2>
                <p class="hb-body" style="margin-bottom: 16px;">Hudson Brothers Ltd is renowned for high-quality, certified aggregate products from Philipstown Quarry in Blessington, Co. Wicklow. The company remains committed to quality products and excellent service as a leading independent supplier.</p>
                <p class="hb-body" style="margin-bottom: 16px;">Advanced crushing and grading processes produce materials for construction, building projects, roads, concrete, asphalt, earthworks, retaining walls, and civil engineering applications.</p>
                <p class="hb-body">The state-of-the-art onsite laboratory supports comprehensive aggregate testing, including sieve analysis and compaction tests, helping materials meet EN standards for hydraulically bound materials, SR21 Annex E, and NRA Specifications for Road Works.</p>
            </div>
            <div class="hb-reveal-right">
                <div class="hb-info-panel">
                    <div class="hb-info-panel-header"><i class="fa-solid fa-mountain-sun"></i> Philipstown Quarry</div>
                    <div class="hb-info-metrics">
                        <div class="hb-metric"><span class="hb-metric-num">1971</span><span class="hb-metric-label">Founded</span></div>
                        <div class="hb-metric"><span class="hb-metric-num">50+</span><span class="hb-metric-label">Years</span></div>
                        <div class="hb-metric"><span class="hb-metric-num">EN</span><span class="hb-metric-label">Standards</span></div>
                    </div>
                    <p class="hb-body">Located in Blessington, Co. Wicklow, supplying Dublin, North Wicklow, and Kildare.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="hb-section" style="background: var(--hb-surface); border-top: 1px solid var(--hb-line);">
    <div class="hb-container">
        <div class="hb-section-head centered hb-reveal">
            <p class="hb-kicker">What We Offer</p>
            <div class="hb-divider centered"></div>
            <h2 class="hb-h2">Capabilities and expertise.</h2>
        </div>
        <div class="hb-grid hb-grid-3" style="gap: 24px;">
            @php $caps = [
                ['icon'=>'fa-gears','title'=>'Crushing & Screening','desc'=>'High-performance plant produces specified quarried materials to exact project requirements.'],
                ['icon'=>'fa-water','title'=>'Grading & Washing','desc'=>'Modern grading and washing plants produce quality sands, gravels, and limestone pebble.'],
                ['icon'=>'fa-microscope','title'=>'Onsite Laboratory','desc'=>'In-house testing ensures consistent product quality and regulatory compliance.'],
                ['icon'=>'fa-truck','title'=>'Distribution Fleet','desc'=>'In-house fleet and trusted subcontractors meet even the most demanding schedules.'],
                ['icon'=>'fa-boxes-stacked','title'=>'Bagged Products','desc'=>'Materials available in one tonne bags and pallets of 25 kg bags.'],
                ['icon'=>'fa-recycle','title'=>'Site Clearance','desc'=>'Haulage and disposal service to local licensed waste facilities.'],
            ]; @endphp
            @foreach($caps as $i => $cap)
            <article class="hb-card hb-reveal" style="--reveal-delay: {{ $i * 60 }}ms;">
                <div class="hb-card-icon"><i class="fa-solid {{ $cap['icon'] }}" aria-hidden="true"></i></div>
                <h3 class="hb-h4">{{ $cap['title'] }}</h3>
                <p class="hb-body">{{ $cap['desc'] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>

@endsection
