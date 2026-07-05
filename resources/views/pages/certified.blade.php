@extends('layouts.app')
@section('title', 'Certified Products | Hudson Brothers Ltd')
@section('meta_description', 'Certified EN standard aggregate products from Hudson Brothers Ltd, Philipstown Quarry — hydraulically bound materials, SR21 Annex E, and NRA Specifications.')
@section('nav_class', 'is-scrolled')
@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <p class="hb-kicker hb-reveal">Standards &amp; Certification</p>
        <div class="hb-divider hb-reveal" style="--reveal-delay:80ms;"></div>
        <h1 class="hb-h1 hb-reveal" style="--reveal-delay:120ms; max-width: 640px;">Certified Products</h1>
        <p class="hb-lead hb-reveal" style="--reveal-delay:180ms; max-width: 600px; margin-top: 16px;">Aggregate products certified to European and Irish standards, backed by a state-of-the-art onsite laboratory.</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;" class="hb-responsive-grid">
            <div class="hb-reveal-left">
                <h2 class="hb-h2" style="margin-bottom: 20px;">Products certified to rigorous European and national standards.</h2>
                <p class="hb-body" style="margin-bottom: 16px;">Hudson Brothers Ltd products are certified and tested to meet the requirements of EN standards for hydraulically bound materials, SR21 Annex E, and National Roads Authority (NRA) Specifications for Road Works.</p>
                <p class="hb-body" style="margin-bottom: 16px;">Third-party testing at accredited external laboratories provides additional compliance assurance. Certificates of conformity are available upon request for all certified products.</p>
                <p class="hb-body" style="margin-bottom: 32px;">All products are supported by in-house testing from the onsite laboratory at New Paddocks, Blessington — including sieve analysis, compaction tests, and other specified requirements.</p>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a class="hb-btn hb-btn-primary" href="{{ route('contact') }}">Request Certificates</a>
                    <a class="hb-btn hb-btn-outline" href="{{ route('certs') }}">View Certification Documents</a>
                </div>
            </div>
            <div class="hb-reveal-right">
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    @php
                    $certs = [
                        ['icon'=>'fa-certificate','title'=>'EN 13242:2002+A1:2007','desc'=>'Aggregates for unbound and hydraulically bound materials for use in civil engineering work and road construction.'],
                        ['icon'=>'fa-certificate','title'=>'EN 12620:2002+A1:2008','desc'=>'Aggregates for concrete — ensures materials meet required standards for concrete production.'],
                        ['icon'=>'fa-road','title'=>'SR21 Annex E','desc'=>'Irish standard specifying aggregate requirements for use in road and civil engineering construction.'],
                        ['icon'=>'fa-road','title'=>'NRA Road Works Specifications','desc'=>'Materials supplied to meet National Roads Authority specifications for base courses and sub-bases.'],
                        ['icon'=>'fa-shield-halved','title'=>'NSAI Compliance','desc'=>'All quality processes are NSAI compliant, with systematic documentation and audit trails maintained.'],
                    ];
                    @endphp
                    @foreach($certs as $i => $cert)
                    <div class="hb-quality-item hb-reveal" style="--reveal-delay: {{ $i * 80 }}ms;">
                        <div class="hb-quality-icon"><i class="fa-solid {{ $cert['icon'] }}" aria-hidden="true"></i></div>
                        <div><h3>{{ $cert['title'] }}</h3><p>{{ $cert['desc'] }}</p></div>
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
            <p class="hb-kicker">Certified Product Range</p>
            <div class="hb-divider centered"></div>
            <h2 class="hb-h2">Products available with certification.</h2>
        </div>
        <div class="hb-grid hb-grid-3" style="gap: 20px;">
            @php
            $certProducts = [
                ['name'=>'Type 1 Sub-Base','std'=>'NRA · SR21','desc'=>'Granular sub-base for road construction. Available with DoP.'],
                ['name'=>'Hydraulically Bound Mix','std'=>'EN 14227','desc'=>'Hydraulically bound sub-base materials certified to EN standard.'],
                ['name'=>'Concrete Aggregate','std'=>'EN 12620','desc'=>'Graded aggregate for concrete certified to EN 12620.'],
                ['name'=>'Asphalt Aggregate','std'=>'EN 13043','desc'=>'Crushed stone for asphalt mixes, certified and tested.'],
                ['name'=>'Drainage Aggregate','std'=>'EN 13242','desc'=>'Open-graded drainage stone certified to EN 13242.'],
                ['name'=>'Road Base Material','std'=>'NRA','desc'=>'Crushed limestone base course material to NRA specification.'],
            ];
            @endphp
            @foreach($certProducts as $i => $cp)
            <div class="hb-card hb-reveal" style="--reveal-delay: {{ $i * 60 }}ms;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                    <div class="hb-card-icon" style="margin-bottom: 0; width: 40px; height: 40px; font-size: 18px;">
                        <i class="fa-solid fa-certificate" aria-hidden="true"></i>
                    </div>
                    <span class="hb-badge hb-badge-green">{{ $cp['std'] }}</span>
                </div>
                <h3 class="hb-h4" style="margin-bottom: 8px;">{{ $cp['name'] }}</h3>
                <p class="hb-body">{{ $cp['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="hb-cta">
    <div class="hb-container">
        <div class="hb-cta-inner">
            <div class="hb-cta-text hb-reveal-left">
                <p class="hb-kicker">Need Certified Materials?</p>
                <h2 class="hb-h2" style="color: #fff;">Request a declaration of performance or certificate of conformity.</h2>
            </div>
            <div class="hb-reveal-right">
                <a class="hb-btn hb-btn-primary hb-btn-lg" href="{{ route('contact') }}">
                    Contact Us <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
