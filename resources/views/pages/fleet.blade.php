@extends('layouts.app')
@section('title', 'Our Fleet | Hudson Brothers Ltd')
@section('meta_description', 'Hudson Brothers Ltd operates a modern distribution fleet delivering certified aggregate products throughout Dublin, North Wicklow, and Kildare.')
@section('nav_class', 'is-scrolled')
@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <p class="hb-kicker hb-reveal">Delivery &amp; Collection</p>
        <div class="hb-divider hb-reveal" style="--reveal-delay:80ms;"></div>
        <h1 class="hb-h1 hb-reveal" style="--reveal-delay:120ms;">Our Fleet</h1>
        <p class="hb-lead hb-reveal" style="--reveal-delay:180ms; max-width: 600px; margin-top: 16px;">Hudson Brothers Ltd operates a modern distribution fleet supplying aggregate materials throughout Dublin, North Wicklow, and Kildare.</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;" class="hb-responsive-grid">
            <div class="hb-reveal-left">
                <h2 class="hb-h2" style="margin-bottom: 20px;">A distribution fleet built for reliability and demanding schedules.</h2>
                <p class="hb-body" style="margin-bottom: 16px;">Hudson Brothers Ltd operates a modern in-house distribution fleet supported by a network of trusted subcontractors to meet the demands of even the most time-critical construction projects.</p>
                <p class="hb-body" style="margin-bottom: 16px;">Materials are delivered throughout the greater Dublin area, North Wicklow, and Kildare. Customers may also arrange to collect materials directly from Philipstown Quarry in Blessington.</p>
                <p class="hb-body" style="margin-bottom: 32px;">All vehicles are maintained to the highest standards of roadworthiness and safety, and all drivers hold the required licences and certifications for aggregate haulage.</p>
                <a class="hb-btn hb-btn-primary" href="{{ route('contact') }}">Arrange Delivery</a>
            </div>
            <div>
                <div class="hb-grid" style="gap: 16px;">
                    @php
                    $fleet = [
                        ['icon'=>'fa-truck','title'=>'8-Wheel Tippers','desc'=>'Heavy-duty eight-wheel tipper trucks for bulk aggregate delivery to construction sites.'],
                        ['icon'=>'fa-truck-moving','title'=>'Articulated Tippers','desc'=>'Large capacity articulated tipper trucks for high-volume civil engineering supply.'],
                        ['icon'=>'fa-truck-flatbed','title'=>'6-Wheel Rigid Tippers','desc'=>'Versatile six-wheel tipper trucks for medium-scale aggregate delivery.'],
                        ['icon'=>'fa-dolly','title'=>'Grab Lorries','desc'=>'Grab lorries for material collection and site clearance operations.'],
                    ];
                    @endphp
                    @foreach($fleet as $i => $item)
                    <div class="hb-quality-item hb-reveal" style="--reveal-delay: {{ $i * 80 }}ms;">
                        <div class="hb-quality-icon"><i class="fa-solid {{ $item['icon'] }}" aria-hidden="true"></i></div>
                        <div><h3>{{ $item['title'] }}</h3><p>{{ $item['desc'] }}</p></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="hb-section" style="background: var(--hb-surface); border-top: 1px solid var(--hb-line);">
    <div class="hb-container">
        <div class="hb-section-head centered hb-reveal">
            <p class="hb-kicker">Delivery Coverage</p>
            <div class="hb-divider centered"></div>
            <h2 class="hb-h2">We deliver to your project site.</h2>
        </div>
        <div class="hb-grid hb-grid-3" style="gap: 20px;">
            @php
            $areas = [
                ['icon'=>'fa-location-dot','area'=>'Dublin City &amp; County','desc'=>'Full delivery coverage across Dublin City and surrounding areas.'],
                ['icon'=>'fa-location-dot','area'=>'North Wicklow','desc'=>'Delivery throughout North Wicklow including Bray, Greystones, and Wicklow Town.'],
                ['icon'=>'fa-location-dot','area'=>'Co. Kildare','desc'=>'Full coverage throughout Co. Kildare for construction and civil engineering projects.'],
                ['icon'=>'fa-warehouse','area'=>'Collection Available','desc'=>'Materials can also be collected directly from Philipstown Quarry, Blessington.'],
                ['icon'=>'fa-clock','area'=>'Flexible Scheduling','desc'=>'Deliveries can be arranged to meet demanding project timelines and schedules.'],
                ['icon'=>'fa-phone','area'=>'Contact to Arrange','desc'=>'Call or email us to discuss your delivery requirements and schedule.'],
            ];
            @endphp
            @foreach($areas as $i => $area)
            <div class="hb-card hb-reveal" style="--reveal-delay: {{ $i * 60 }}ms;">
                <div class="hb-card-icon"><i class="fa-solid {{ $area['icon'] }}" aria-hidden="true"></i></div>
                <h3 class="hb-h4">{!! $area['area'] !!}</h3>
                <p class="hb-body">{{ $area['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="hb-cta">
    <div class="hb-container">
        <div class="hb-cta-inner">
            <div class="hb-cta-text hb-reveal-left">
                <p class="hb-kicker">Ready to Order?</p>
                <h2 class="hb-h2" style="color: #fff;">Arrange bulk aggregate delivery to your project site.</h2>
            </div>
            <div class="hb-reveal-right">
                <a class="hb-btn hb-btn-primary hb-btn-lg" href="{{ route('contact') }}">
                    Get a Delivery Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
