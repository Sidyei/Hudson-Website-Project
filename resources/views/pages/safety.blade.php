@extends('layouts.app')
@section('title', 'Health & Safety | Hudson Brothers Ltd')
@section('meta_description', 'Hudson Brothers Ltd Health and Safety — committed to the wellbeing of our employees, contractors, and visitors at Philipstown Quarry, Blessington.')
@section('nav_class', 'is-scrolled')
@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <p class="hb-kicker hb-reveal">Wellbeing &amp; Standards</p>
        <div class="hb-divider hb-reveal" style="--reveal-delay:80ms;"></div>
        <h1 class="hb-h1 hb-reveal" style="--reveal-delay:120ms;">Health &amp; Safety</h1>
        <p class="hb-lead hb-reveal" style="--reveal-delay:180ms; max-width: 600px; margin-top: 16px;">Protecting the wellbeing of our employees, contractors, and visitors at Philipstown Quarry.</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;" class="hb-responsive-grid">
            <div class="hb-reveal-left">
                <h2 class="hb-h2" style="margin-bottom: 20px;">Our commitment to a safe working environment.</h2>
                <p class="hb-body" style="margin-bottom: 16px;">Hudson Brothers Ltd places the highest priority on the health, safety, and welfare of all employees, contractors, and visitors at Philipstown Quarry and its associated locations.</p>
                <p class="hb-body" style="margin-bottom: 16px;">All operations are conducted in accordance with Irish health and safety legislation including the Safety, Health and Welfare at Work Act 2005 and associated regulations.</p>
                <p class="hb-body">We operate a rigorous safety management system supported by regular risk assessment, on-site training, and continuous improvement initiatives to maintain the highest standards of safety across all quarry operations.</p>
            </div>
            <div class="hb-reveal-right">
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    @php
                    $commitments = [
                        ['icon'=>'fa-hard-hat','title'=>'PPE Requirements','desc'=>'All on-site personnel are required to wear appropriate personal protective equipment at all times.'],
                        ['icon'=>'fa-clipboard-list','title'=>'Risk Assessment','desc'=>'Regular and thorough risk assessments are conducted across all quarry operations and activities.'],
                        ['icon'=>'fa-person-chalkboard','title'=>'Safety Training','desc'=>'All employees and contractors receive comprehensive safety induction and ongoing training.'],
                        ['icon'=>'fa-triangle-exclamation','title'=>'Incident Reporting','desc'=>'A clear incident reporting process is in place to investigate and prevent recurrence.'],
                        ['icon'=>'fa-file-shield','title'=>'Safety Statement','desc'=>'A current, legally compliant Safety Statement is maintained and reviewed annually.'],
                    ];
                    @endphp
                    @foreach($commitments as $i => $item)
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
            <p class="hb-kicker">Visitor Information</p>
            <div class="hb-divider centered"></div>
            <h2 class="hb-h2">Visiting Philipstown Quarry.</h2>
            <p class="hb-lead" style="margin-top: 16px;">For the safety of all, visitors must adhere to quarry safety requirements.</p>
        </div>
        <div class="hb-grid hb-grid-3" style="gap: 20px;">
            @php
            $rules = [
                ['icon'=>'fa-hard-hat','title'=>'Wear PPE','desc'=>'Hard hats, high-visibility vests, and safety boots are mandatory for all visitors on site.'],
                ['icon'=>'fa-person','title'=>'Report to Reception','desc'=>'All visitors must report to the site office on arrival and sign the visitor register.'],
                ['icon'=>'fa-car','title'=>'Vehicle Safety','desc'=>'All vehicles must adhere to on-site speed limits and use designated access routes only.'],
                ['icon'=>'fa-smoking-ban','title'=>'No Smoking On-Site','desc'=>'Smoking is prohibited on-site except in designated areas in accordance with Irish law.'],
                ['icon'=>'fa-dog','title'=>'No Pets','desc'=>'Animals are not permitted on the quarry site for safety reasons.'],
                ['icon'=>'fa-phone','title'=>'Emergency Contact','desc'=>'In case of emergency contact the site office immediately. Emergency number is posted at the main entrance.'],
            ];
            @endphp
            @foreach($rules as $i => $rule)
            <div class="hb-card hb-reveal" style="--reveal-delay: {{ $i * 60 }}ms;">
                <div class="hb-card-icon"><i class="fa-solid {{ $rule['icon'] }}" aria-hidden="true"></i></div>
                <h3 class="hb-h4">{{ $rule['title'] }}</h3>
                <p class="hb-body">{{ $rule['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
