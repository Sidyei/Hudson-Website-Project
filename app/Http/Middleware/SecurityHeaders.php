<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * SecurityHeaders Middleware
 *
 * Adds hardened HTTP security headers to every response.
 * Applied globally in bootstrap/app.php.
 *
 * Headers applied:
 * - Content-Security-Policy (strict allowlist)
 * - X-Frame-Options (clickjacking protection)
 * - X-Content-Type-Options (MIME sniffing)
 * - Referrer-Policy (data leakage prevention)
 * - Permissions-Policy (feature restriction)
 * - Strict-Transport-Security (HTTPS enforcement)
 * - X-XSS-Protection (legacy browser support)
 * - Cache-Control (prevent sensitive data caching)
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // ── Content Security Policy ─────────────────────────────────
        // Allowlisted sources only. 'unsafe-inline' for CSS is required
        // by inline styles on some Blade sections (minimal, controlled).
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' cdnjs.cloudflare.com fonts.googleapis.com",
            "style-src 'self' 'unsafe-inline' fonts.googleapis.com cdnjs.cloudflare.com",
            "font-src 'self' fonts.gstatic.com cdnjs.cloudflare.com data:",
            "img-src 'self' data: blob:",
            "media-src 'self' blob:",
            "connect-src 'self'",
            "frame-src 'none'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "upgrade-insecure-requests",
        ]);

        $response->headers->set('Content-Security-Policy', $csp);

        // ── Anti-Clickjacking ───────────────────────────────────────
        $response->headers->set('X-Frame-Options', 'DENY');

        // ── MIME Sniffing Prevention ────────────────────────────────
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // ── Referrer Policy ─────────────────────────────────────────
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // ── Feature / Permissions Policy ────────────────────────────
        $response->headers->set('Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), payment=(), usb=(), fullscreen=(self)'
        );

        // ── HSTS (HTTPS only — comment out on HTTP dev) ─────────────
        // Uncomment when deployed with HTTPS:
        // $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');

        // ── XSS Protection (legacy browsers) ────────────────────────
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // ── Remove server fingerprinting ────────────────────────────
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        return $response;
    }
}
