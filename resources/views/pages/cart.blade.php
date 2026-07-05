@extends('layouts.app')
@section('title', 'My Cart | Hudson Brothers Ltd')
@section('meta_description', 'Review your selected aggregate products and submit an enquiry to Hudson Brothers Ltd, Blessington, Co. Wicklow.')
@section('nav_class', 'is-scrolled')

@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 48px) 0 48px;">
    <div class="hb-container">
        <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap; justify-content: space-between;">
            <div>
                <p class="hb-kicker">Order Enquiry</p>
                <h1 class="hb-h1" style="margin-top: 4px;">My Cart</h1>
            </div>
            @if(!empty($cart))
            <button class="hb-btn hb-btn-outline" id="hb-clear-cart" type="button" style="border-color: var(--hb-rust); color: var(--hb-rust);">
                <i class="fa-solid fa-trash-can" aria-hidden="true"></i> Clear Cart
            </button>
            @endif
        </div>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container">

        @if(session('success'))
        <div class="hb-alert hb-alert-success" role="alert" style="margin-bottom: 32px;">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            <p>{{ session('success') }}</p>
        </div>
        @endif

        @if($errors->any())
        <div class="hb-alert hb-alert-error" role="alert" style="margin-bottom: 32px;">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            <ul style="padding-left: 16px; margin-top: 4px;">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif

        @if(empty($cart))
        {{-- Empty state --}}
        <div style="text-align: center; padding: 80px 0;">
            <i class="fa-solid fa-cart-shopping" style="font-size: 56px; color: var(--hb-faint); margin-bottom: 20px;"></i>
            <h2 class="hb-h3" style="margin-bottom: 12px;">Your cart is empty</h2>
            <p class="hb-lead" style="margin-bottom: 32px;">Browse our product range and add items to your enquiry.</p>
            <a class="hb-btn hb-btn-primary hb-btn-lg" href="{{ route('products') }}">
                <i class="fa-solid fa-layer-group" aria-hidden="true"></i> Browse Products
            </a>
        </div>
        @else
        {{-- Cart with items --}}
        <div style="display: grid; grid-template-columns: 1fr 360px; gap: 40px; align-items: start;" class="hb-responsive-grid">

            {{-- Cart Items Table --}}
            <div>
                <div style="overflow-x: auto;">
                    <table class="hb-cart-table" id="hb-cart-table" aria-label="Cart items">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Unit</th>
                                <th style="width: 100px;">Quantity</th>
                                <th style="width: 48px;" aria-label="Remove"></th>
                            </tr>
                        </thead>
                        <tbody id="hb-cart-body">
                            @foreach($cart as $slug => $item)
                            <tr id="cart-row-{{ $slug }}" data-slug="{{ $slug }}">
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 40px; height: 40px; background: var(--hb-line); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <i class="fa-solid fa-mountain" style="color: var(--hb-gold); font-size: 16px;" aria-hidden="true"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; font-size: 14px; color: var(--hb-ink);">{{ $item['name'] }}</div>
                                            <div style="font-size: 11px; color: var(--hb-gold); font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; margin-top: 2px;">{{ ucfirst(str_replace('-', ' ', $item['category'])) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size: 13px; color: var(--hb-muted);">{{ $item['unit'] }}</td>
                                <td>
                                    <input class="hb-qty-input" type="number" value="{{ $item['qty'] }}"
                                           min="1" max="9999"
                                           data-slug="{{ $slug }}"
                                           data-original="{{ $item['qty'] }}"
                                           aria-label="Quantity for {{ $item['name'] }}">
                                </td>
                                <td>
                                    <button class="hb-cart-remove" data-slug="{{ $slug }}" aria-label="Remove {{ $item['name'] }} from cart">
                                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <a class="hb-text-link" href="{{ route('products') }}">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Continue Shopping
                    </a>
                    <p class="hb-small" style="color: var(--hb-muted);">Quantities represent your estimated needs. Final amounts confirmed at delivery.</p>
                </div>
            </div>

            {{-- Enquiry Summary + Form --}}
            <div>
                <div class="hb-cart-summary">
                    <h2 class="hb-h3" style="margin-bottom: 4px;">Submit Enquiry</h2>
                    <p class="hb-small" style="color: var(--hb-muted); margin-bottom: 24px;">We'll contact you with pricing and availability within 1–2 business days.</p>

                    <div style="margin-bottom: 24px; padding: 16px; background: var(--hb-bg); border: 1px solid var(--hb-line); border-radius: var(--hb-radius);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="hb-small">Total items in cart</span>
                            <span class="hb-cart-total" id="cart-total-display">{{ array_sum(array_column($cart, 'qty')) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                            <span class="hb-small">Products selected</span>
                            <span style="font-weight: 700;">{{ count($cart) }}</span>
                        </div>
                    </div>

                    <form action="{{ route('cart.enquire') }}" method="POST" id="cart-enquire-form" novalidate>
                        @csrf

                        <div class="hb-form-group">
                            <label class="hb-label" for="c-name">Full Name <span style="color: var(--hb-rust);">*</span></label>
                            <input class="hb-input @error('name') is-error @enderror" type="text" id="c-name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="John Smith">
                        </div>

                        <div class="hb-form-group">
                            <label class="hb-label" for="c-email">Email Address <span style="color: var(--hb-rust);">*</span></label>
                            <input class="hb-input @error('email') is-error @enderror" type="email" id="c-email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="john@example.com">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div class="hb-form-group">
                                <label class="hb-label" for="c-phone">Phone</label>
                                <input class="hb-input" type="tel" id="c-phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+353...">
                            </div>
                            <div class="hb-form-group">
                                <label class="hb-label" for="c-company">Company</label>
                                <input class="hb-input" type="text" id="c-company" name="company" value="{{ old('company') }}" autocomplete="organization" placeholder="Your company">
                            </div>
                        </div>

                        <div class="hb-form-group">
                            <label class="hb-label" for="c-notes">Additional Notes</label>
                            <textarea class="hb-textarea" id="c-notes" name="notes" placeholder="Delivery location, timeline, special requirements...">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="hb-btn hb-btn-primary" style="width: 100%; justify-content: center;" id="cart-submit">
                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                            Submit Enquiry
                        </button>

                        <p class="hb-small" style="text-align: center; margin-top: 12px; color: var(--hb-muted);">No payment required. Pricing confirmed by our team.</p>
                    </form>
                </div>
            </div>

        </div>
        @endif

    </div>
</section>

@endsection

@push('scripts')
<script>
(function() {
    // ── CSRF setup for fetch ─────────────────────────────
    var CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function fetchCart(url, body) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(body),
        }).then(function(r) { return r.json(); });
    }

    // ── Quantity change (debounced) ───────────────────────
    var qtyInputs = document.querySelectorAll('.hb-qty-input');
    qtyInputs.forEach(function(input) {
        var timer;
        input.addEventListener('change', function() {
            clearTimeout(timer);
            var slug = input.dataset.slug;
            var qty  = parseInt(input.value, 10);
            if (isNaN(qty) || qty < 1) { input.value = 1; qty = 1; }
            timer = setTimeout(function() {
                fetchCart('{{ route("cart.update") }}', { slug: slug, qty: qty })
                    .then(function(data) {
                        if (data.success) updateBadge(data.cartCount);
                    });
            }, 400);
        });
    });

    // ── Remove row ────────────────────────────────────────
    document.querySelectorAll('.hb-cart-remove').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var slug = btn.dataset.slug;
            var row  = document.getElementById('cart-row-' + slug);
            fetchCart('{{ route("cart.remove") }}', { slug: slug })
                .then(function(data) {
                    if (data.success) {
                        row?.remove();
                        updateBadge(data.cartCount);
                        if (data.cartCount === 0) location.reload();
                    }
                });
        });
    });

    // ── Clear cart ────────────────────────────────────────
    var clearBtn = document.getElementById('hb-clear-cart');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            if (!confirm('Clear all items from cart?')) return;
            fetchCart('{{ route("cart.clear") }}', {})
                .then(function(data) {
                    if (data.success) { updateBadge(0); location.reload(); }
                });
        });
    }

    function updateBadge(count) {
        var badge = document.getElementById('hb-cart-badge');
        if (badge) {
            badge.textContent = count;
            badge.dataset.count = count;
        }
    }
})();
</script>
@endpush
