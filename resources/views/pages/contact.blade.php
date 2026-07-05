@extends('layouts.app')
@section('title', 'Contact Us | Hudson Brothers Ltd')
@section('meta_description', 'Contact Hudson Brothers Ltd for certified aggregate products, sands, gravels, and site clearance services. Located in Blessington, Co. Wicklow.')
@section('nav_class', 'is-scrolled')
@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <p class="hb-kicker hb-reveal">Get In Touch</p>
        <div class="hb-divider hb-reveal" style="--reveal-delay:80ms;"></div>
        <h1 class="hb-h1 hb-reveal" style="--reveal-delay:120ms; max-width: 600px;">Contact Hudson Brothers Ltd</h1>
        <p class="hb-lead hb-reveal" style="--reveal-delay:180ms; max-width: 520px; margin-top: 16px;">Enquire about certified aggregates, sands, gravels, bagged materials, or site clearance support.</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container">
        <div class="hb-contact-grid">

            {{-- Contact Info --}}
            <div class="hb-contact-info hb-reveal-left">
                <div>
                    <h2 class="hb-h3" style="margin-bottom: 8px;">Quarry Office</h2>
                    <p class="hb-body">New Paddocks, Blessington, Co. Wicklow, Ireland</p>
                </div>

                <div class="hb-contact-item">
                    <div class="hb-contact-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <h4>Address</h4>
                        <p>New Paddocks, Blessington, Co. Wicklow</p>
                    </div>
                </div>

                <div class="hb-contact-item">
                    <div class="hb-contact-icon"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <h4>Telephone</h4>
                        <a href="tel:+35345865880">+353 (0)45 865 880</a>
                    </div>
                </div>

                <div class="hb-contact-item">
                    <div class="hb-contact-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <h4>Email</h4>
                        <a href="mailto:reception@hudsonbrothers.ie">reception@hudsonbrothers.ie</a>
                    </div>
                </div>

                <div class="hb-contact-item">
                    <div class="hb-contact-icon"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <h4>Opening Hours</h4>
                        <p>Monday to Friday<br>7:00 AM – 5:00 PM</p>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="hb-contact-form-wrap hb-reveal-right">
                <h2 class="hb-h3" style="margin-bottom: 8px;">Send an Enquiry</h2>
                <p class="hb-body" style="margin-bottom: 32px;">We'll get back to you within 1–2 business days.</p>

                @if($errors->any())
                <div class="hb-alert hb-alert-error" role="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div>
                        <strong>Please correct the following errors:</strong>
                        <ul style="margin-top: 8px; padding-left: 16px;">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" id="contact-form" novalidate>
                    @csrf
                    {{-- Honeypot (security) --}}
                    <div style="display: none;" aria-hidden="true">
                        <label for="website">Website (leave blank)</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="hb-form-group">
                            <label class="hb-label" for="name">Full Name <span style="color: var(--hb-rust);">*</span></label>
                            <input class="hb-input @error('name') is-error @enderror" type="text" id="name" name="name" value="{{ old('name') }}" placeholder="John Smith" required autocomplete="name">
                            @error('name')<span class="hb-field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="hb-form-group">
                            <label class="hb-label" for="email">Email Address <span style="color: var(--hb-rust);">*</span></label>
                            <input class="hb-input @error('email') is-error @enderror" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required autocomplete="email">
                            @error('email')<span class="hb-field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="hb-form-group">
                            <label class="hb-label" for="phone">Phone Number</label>
                            <input class="hb-input" type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+353 xx xxx xxxx" autocomplete="tel">
                        </div>
                        <div class="hb-form-group">
                            <label class="hb-label" for="company">Company / Organisation</label>
                            <input class="hb-input" type="text" id="company" name="company" value="{{ old('company') }}" placeholder="Your company name" autocomplete="organization">
                        </div>
                    </div>

                    <div class="hb-form-group">
                        <label class="hb-label" for="subject">Subject <span style="color: var(--hb-rust);">*</span></label>
                        <select class="hb-select @error('subject') is-error @enderror" id="subject" name="subject" required>
                            <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Select an enquiry type</option>
                            <option value="Product Enquiry" {{ old('subject') === 'Product Enquiry' ? 'selected' : '' }}>Product Enquiry</option>
                            <option value="Bulk Aggregate Order" {{ old('subject') === 'Bulk Aggregate Order' ? 'selected' : '' }}>Bulk Aggregate Order</option>
                            <option value="Delivery Quote" {{ old('subject') === 'Delivery Quote' ? 'selected' : '' }}>Delivery Quote</option>
                            <option value="Quality Certification" {{ old('subject') === 'Quality Certification' ? 'selected' : '' }}>Quality Certification</option>
                            <option value="Site Clearance" {{ old('subject') === 'Site Clearance' ? 'selected' : '' }}>Site Clearance</option>
                            <option value="General Enquiry" {{ old('subject') === 'General Enquiry' ? 'selected' : '' }}>General Enquiry</option>
                        </select>
                        @error('subject')<span class="hb-field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="hb-form-group">
                        <label class="hb-label" for="message">Message <span style="color: var(--hb-rust);">*</span></label>
                        <textarea class="hb-textarea @error('message') is-error @enderror" id="message" name="message" placeholder="Describe your project, required materials, quantities, or any questions..." required minlength="10">{{ old('message') }}</textarea>
                        @error('message')<span class="hb-field-error">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="hb-btn hb-btn-primary hb-btn-lg" style="width: 100%; justify-content: center;" id="contact-submit">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                        Send Enquiry
                    </button>

                    <p class="hb-small" style="text-align: center; margin-top: 16px;">
                        By submitting, you agree to our <a href="{{ route('privacy') }}" style="color: var(--hb-gold);">Privacy Policy</a>.
                    </p>
                </form>
            </div>

        </div>
    </div>
</section>

@endsection
