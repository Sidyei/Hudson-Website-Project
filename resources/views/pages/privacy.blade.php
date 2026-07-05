@extends('layouts.app')
@section('title', 'Privacy Policy | Hudson Brothers Ltd')
@section('nav_class', 'is-scrolled')
@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <h1 class="hb-h1">Privacy Policy</h1>
        <p class="hb-small" style="margin-top: 12px; color: var(--hb-muted);">Last updated: {{ date('F Y') }}</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container" style="max-width: 800px;">
        @php
        $sections = [
            ['title' => '1. Introduction', 'content' => 'Hudson Brothers Ltd ("we", "our", "us") is committed to protecting and respecting your privacy. This Policy explains how we collect, use, and protect your personal information when you visit our website or contact us.'],
            ['title' => '2. Information We Collect', 'content' => 'We collect information you provide directly to us, including your name, email address, phone number, company name, and the message content when you submit our contact form. We also collect standard web analytics data such as pages visited and browser type.'],
            ['title' => '3. How We Use Your Information', 'content' => 'We use the information you provide to respond to your enquiries about our products and services, to manage our business relationship with you, to comply with our legal obligations, and to improve our website and services.'],
            ['title' => '4. Legal Basis for Processing', 'content' => 'We process your personal data on the legal basis of legitimate interests (responding to enquiries) and, where applicable, your consent. We do not process your data for automated decision-making.'],
            ['title' => '5. Data Retention', 'content' => 'We retain your enquiry information for as long as necessary to respond to your query and for a reasonable period thereafter for record-keeping and legal compliance purposes. Contact enquiries are retained for up to 3 years.'],
            ['title' => '6. Data Security', 'content' => 'We implement appropriate technical and organisational security measures to protect your personal data against unauthorised access, loss, or misuse. Our website uses CSRF protection and input validation on all forms.'],
            ['title' => '7. Your Rights', 'content' => 'Under GDPR, you have the right to access, correct, or request deletion of your personal data. You may also object to processing or request portability. To exercise any of these rights, contact us at reception@hudsonbrothers.ie.'],
            ['title' => '8. Third Parties', 'content' => 'We do not sell or share your personal data with third parties for marketing purposes. We may share data with trusted service providers who assist us in operating our website, subject to appropriate data processing agreements.'],
            ['title' => '9. Cookies', 'content' => 'Our website uses essential cookies to ensure basic functionality and security. See our Cookie Policy for details. You can control cookies through your browser settings.'],
            ['title' => '10. Contact', 'content' => 'If you have questions about this Privacy Policy or wish to exercise your rights, please contact us at: reception@hudsonbrothers.ie or Hudson Brothers Ltd, New Paddocks, Blessington, Co. Wicklow.'],
        ];
        @endphp

        @foreach($sections as $i => $section)
        <div class="hb-reveal" style="--reveal-delay: {{ $i * 40 }}ms; margin-bottom: 40px;">
            <h2 class="hb-h3" style="margin-bottom: 12px;">{{ $section['title'] }}</h2>
            <p class="hb-body">{{ $section['content'] }}</p>
        </div>
        @endforeach
    </div>
</section>

@endsection
