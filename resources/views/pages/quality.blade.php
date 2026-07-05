@extends('layouts.app')
@section('title', 'Quality Control | Hudson Brothers Ltd')
@section('meta_description', 'Hudson Brothers Ltd quality control - NSAI compliant testing, EN standards certification, and onsite laboratory at Philipstown Quarry, Blessington.')
@section('nav_class', 'is-scrolled')
@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <p class="hb-kicker hb-reveal">Standards &amp; Testing</p>
        <div class="hb-divider hb-reveal" style="--reveal-delay:80ms;"></div>
        <h1 class="hb-h1 hb-reveal" style="--reveal-delay:120ms; max-width: 640px;">Quality Control</h1>
        <p class="hb-lead hb-reveal" style="--reveal-delay:180ms; max-width: 560px; margin-top: 16px;">NSAI compliant quality assurance from a state-of-the-art onsite laboratory.</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;" class="hb-responsive-grid">
            <div class="hb-reveal-left">
                <h2 class="hb-h2" style="margin-bottom: 20px;">NSAI compliant quality support from an onsite laboratory.</h2>
                <p class="hb-body" style="margin-bottom: 16px;">The Quality Division operates from the state-of-the-art onsite laboratory at New Paddocks, Blessington. In-house testing forms the foundation of Hudson's quality conformity, with outsourced testing at accredited laboratories providing additional compliance assurance.</p>
                <p class="hb-body" style="margin-bottom: 16px;">Aggregate testing covers sieve analysis, compaction tests, and other specialist requirements to ensure materials meet all specified performance requirements.</p>
                <p class="hb-body">Hudson Brothers aggregates are third-party tested and certified to EN standards for hydraulically bound materials, SR21 Annex E, and NRA Specifications for Road Works.</p>
            </div>
            <div>
                <div class="hb-quality-grid">
                    @php $items = [
                        ['icon'=>'fa-microscope','title'=>'Comprehensive Testing','desc'=>'Modern laboratory equipment supports aggregate testing and consistent product quality.'],
                        ['icon'=>'fa-clipboard-check','title'=>'Certified Standards','desc'=>'Aggregates tested and certified to EN standards including SR21 Annex E and NRA Specifications.'],
                        ['icon'=>'fa-shield-halved','title'=>'NSAI Compliance','desc'=>'All processes adhere to NSAI standards ensuring regulatory compliance and product integrity.'],
                        ['icon'=>'fa-vial-circle-check','title'=>'Third-Party Verified','desc'=>'External accredited laboratory testing provides independent compliance assurance.'],
                    ]; @endphp
                    @foreach($items as $i => $item)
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
            <p class="hb-kicker">Standards We Meet</p>
            <div class="hb-divider centered"></div>
            <h2 class="hb-h2">Regulatory compliance and certification.</h2>
        </div>
        <div class="hb-grid hb-grid-3" style="gap: 24px;">
            @php $standards = [
                ['title'=>'EN Standards','desc'=>'European standards for hydraulically bound materials ensuring aggregate quality meets specified performance requirements.'],
                ['title'=>'SR21 Annex E','desc'=>'Irish standard for aggregates used in construction, ensuring quality and consistency.'],
                ['title'=>'NRA Specifications','desc'=>'National Roads Authority specifications for road works materials including base courses and sub-base.'],
            ]; @endphp
            @foreach($standards as $i => $s)
            <div class="hb-card hb-reveal" style="--reveal-delay: {{ $i * 80 }}ms;">
                <div class="hb-card-icon"><i class="fa-solid fa-certificate" aria-hidden="true"></i></div>
                <h3 class="hb-h4">{{ $s['title'] }}</h3>
                <p class="hb-body">{{ $s['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
