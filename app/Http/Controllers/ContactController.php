<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\ContactRequest;
use App\Models\ContactInquiry;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * ContactController
 *
 * Handles the contact form:
 *  - GET  /contact  → show form
 *  - POST /contact  → validate → honeypot → persist → (optionally mail) → redirect
 *
 * Security measures:
 *  - CSRF (Laravel default middleware)
 *  - Rate limiting (5 req/min per IP via 'throttle:contact' middleware)
 *  - Honeypot field (server-side check in ContactRequest)
 *  - Input validation via FormRequest
 *  - All outputs escaped by Blade
 *  - IP logged for audit trail
 */
class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact', ['page' => 'contact']);
    }

    public function submit(ContactRequest $request): RedirectResponse
    {
        // Honeypot: silently pass if bot filled the hidden field
        if (!empty($request->input('website'))) {
            // Fake success — do not reveal to bot
            return redirect()->route('contact')
                ->with('success', 'Thank you for your message. We will be in touch shortly.');
        }

        $validated = $request->validated();

        try {
            // Persist inquiry to database
            ContactInquiry::create([
                'name'       => $validated['name'],
                'email'      => $validated['email'],
                'phone'      => $validated['phone'] ?? null,
                'company'    => $validated['company'] ?? null,
                'subject'    => $validated['subject'],
                'message'    => $validated['message'],
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            ]);
        } catch (\Throwable $e) {
            Log::error('Contact form DB error: ' . $e->getMessage(), [
                'email' => $validated['email'],
                'ip'    => $request->ip(),
            ]);
            // Do not expose DB errors to user
        }

        // Log for audit trail
        Log::info('Contact form submitted', [
            'email'   => $validated['email'],
            'subject' => $validated['subject'],
            'ip'      => $request->ip(),
        ]);

        return redirect()->route('contact')
            ->with('success', 'Thank you, ' . e($validated['name']) . '! Your enquiry has been received. We\'ll be in touch within 1–2 business days.');
    }
}
