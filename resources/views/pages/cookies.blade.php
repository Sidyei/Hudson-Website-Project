@extends('layouts.app')
@section('title', 'Cookie Policy | Hudson Brothers Ltd')
@section('nav_class', 'is-scrolled')
@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <h1 class="hb-h1">Cookie Policy</h1>
        <p class="hb-small" style="margin-top: 12px; color: var(--hb-muted);">Last updated: {{ date('F Y') }}</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container" style="max-width: 800px;">
        <div class="hb-reveal" style="margin-bottom: 40px;">
            <h2 class="hb-h3" style="margin-bottom: 12px;">What are cookies?</h2>
            <p class="hb-body">Cookies are small text files stored on your device when you visit a website. They allow the website to recognise your browser and remember certain information about your visit.</p>
        </div>
        <div class="hb-reveal" style="--reveal-delay: 80ms; margin-bottom: 40px;">
            <h2 class="hb-h3" style="margin-bottom: 12px;">Cookies we use</h2>
            <p class="hb-body" style="margin-bottom: 20px;">This website uses the following categories of cookies:</p>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--hb-line);">
                            <th style="text-align: left; padding: 12px 16px; color: var(--hb-ink); font-weight: 700;">Cookie</th>
                            <th style="text-align: left; padding: 12px 16px; color: var(--hb-ink); font-weight: 700;">Type</th>
                            <th style="text-align: left; padding: 12px 16px; color: var(--hb-ink); font-weight: 700;">Purpose</th>
                            <th style="text-align: left; padding: 12px 16px; color: var(--hb-ink); font-weight: 700;">Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid var(--hb-line);">
                            <td style="padding: 12px 16px; color: var(--hb-muted);">laravel_session</td>
                            <td style="padding: 12px 16px;"><span class="hb-badge hb-badge-green">Essential</span></td>
                            <td style="padding: 12px 16px; color: var(--hb-muted);">Maintains your session, required for contact form security (CSRF).</td>
                            <td style="padding: 12px 16px; color: var(--hb-muted);">Session</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--hb-line);">
                            <td style="padding: 12px 16px; color: var(--hb-muted);">XSRF-TOKEN</td>
                            <td style="padding: 12px 16px;"><span class="hb-badge hb-badge-green">Essential</span></td>
                            <td style="padding: 12px 16px; color: var(--hb-muted);">Security token to protect against cross-site request forgery.</td>
                            <td style="padding: 12px 16px; color: var(--hb-muted);">Session</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--hb-line);">
                            <td style="padding: 12px 16px; color: var(--hb-muted);">hb-theme</td>
                            <td style="padding: 12px 16px;"><span class="hb-badge hb-badge-gold">Preference</span></td>
                            <td style="padding: 12px 16px; color: var(--hb-muted);">Stores your light/dark mode preference. Stored in localStorage.</td>
                            <td style="padding: 12px 16px; color: var(--hb-muted);">Persistent</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="hb-reveal" style="--reveal-delay: 160ms; margin-bottom: 40px;">
            <h2 class="hb-h3" style="margin-bottom: 12px;">Managing cookies</h2>
            <p class="hb-body">You can control and manage cookies through your browser settings. Disabling essential cookies may affect the functionality of our contact form. Removing the <code>hb-theme</code> localStorage item will reset your theme preference.</p>
        </div>
        <div class="hb-reveal" style="--reveal-delay: 200ms;">
            <h2 class="hb-h3" style="margin-bottom: 12px;">Contact</h2>
            <p class="hb-body">Questions about our Cookie Policy? Contact us at <a href="mailto:reception@hudsonbrothers.ie" style="color: var(--hb-gold);">reception@hudsonbrothers.ie</a>.</p>
        </div>
    </div>
</section>

@endsection
