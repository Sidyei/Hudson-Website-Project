@extends('layouts.app')
@section('title', 'Products | Hudson Brothers Ltd')
@section('meta_description', 'Browse and order certified aggregate products from Hudson Brothers Ltd — crushed stone, sands, gravels, limestone, fill materials, and bagged products from Philipstown Quarry.')
@section('nav_class', 'is-scrolled')

@section('content')

{{-- Page Header --}}
<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <p class="hb-kicker hb-reveal">Philipstown Quarry</p>
        <div class="hb-divider hb-reveal" style="--reveal-delay:80ms;"></div>
        <h1 class="hb-h1 hb-reveal" style="--reveal-delay:120ms; max-width: 680px;">Aggregates, Sands &amp; Quarried Materials</h1>
        <p class="hb-lead hb-reveal" style="--reveal-delay:180ms; max-width: 600px; margin-top: 16px;">
            Add products to your cart and submit an enquiry — we'll confirm pricing and availability within 1–2 business days.
        </p>
    </div>
</div>

{{-- Product Catalogue --}}
<section class="hb-section">
    <div class="hb-container" data-filter-scope>

        {{-- Filter + Search bar --}}
        <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 40px;">
            <div class="hb-filter-bar" style="flex: 1; flex-wrap: wrap; min-width: 0;">
                <button class="hb-filter-btn" data-filter-value="all" aria-pressed="true">All Products</button>
                <button class="hb-filter-btn" data-filter-value="crushed-stone">Crushed Stone</button>
                <button class="hb-filter-btn" data-filter-value="sand">Sand</button>
                <button class="hb-filter-btn" data-filter-value="gravel">Gravel</button>
                <button class="hb-filter-btn" data-filter-value="fill">Fill</button>
                <button class="hb-filter-btn" data-filter-value="specialist">Specialist</button>
                <button class="hb-filter-btn" data-filter-value="bagged">Bagged</button>
            </div>
            <div style="position: relative; flex-shrink: 0;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--hb-faint); font-size: 13px;" aria-hidden="true"></i>
                <input type="search" class="hb-input" style="padding-left: 36px; width: 220px;" placeholder="Search products..." data-filter-text aria-label="Search products">
            </div>
        </div>

        {{-- Result count --}}
        <p class="hb-small" style="margin-bottom: 32px; color: var(--hb-muted);">
            Showing <strong data-filter-count>all</strong> products
        </p>

        {{-- Product Grid --}}
        @php
        $products = [
            // Crushed Stone
            ['cat'=>'crushed-stone','icon'=>'fa-mountain','name'=>'804 Crushed Limestone','desc'=>'Mechanically bound base layer for roads and earthworks.','unit'=>'Bulk / Bag'],
            ['cat'=>'crushed-stone','icon'=>'fa-mountain','name'=>'20mm Limestone','desc'=>'Washed and graded for concrete, drainage and construction.','unit'=>'Bulk / Bag'],
            ['cat'=>'crushed-stone','icon'=>'fa-mountain','name'=>'10mm Limestone','desc'=>'Suitable for concrete mixes and surface dressing.','unit'=>'Bulk / Bag'],
            ['cat'=>'crushed-stone','icon'=>'fa-mountain','name'=>'40mm Limestone','desc'=>'Drainage blankets, soakaways, and French drain construction.','unit'=>'Bulk'],
            ['cat'=>'crushed-stone','icon'=>'fa-mountain','name'=>'Limestone Dust','desc'=>'Fine crushed limestone for stabilisation and compaction.','unit'=>'Bulk'],
            ['cat'=>'crushed-stone','icon'=>'fa-road','name'=>'Type 1 Sub-Base','desc'=>'NRA compliant granular sub-base for road construction.','unit'=>'Bulk'],
            // Sand
            ['cat'=>'sand','icon'=>'fa-circle-dot','name'=>'Builder\'s Sand','desc'=>'Coarse washed sand for mortar, plastering, and general use.','unit'=>'Bulk / Bag'],
            ['cat'=>'sand','icon'=>'fa-circle-dot','name'=>'Plastering Sand','desc'=>'Fine washed sand for internal and external plastering.','unit'=>'Bulk / Bag'],
            ['cat'=>'sand','icon'=>'fa-circle-dot','name'=>'Concrete Sand','desc'=>'Sharp washed sand for concrete mixes to EN 12620.','unit'=>'Bulk / Bag'],
            ['cat'=>'sand','icon'=>'fa-circle-dot','name'=>'Fine Sand','desc'=>'For block paving joints, top-dressing and specialist uses.','unit'=>'Bulk / Bag'],
            // Gravel
            ['cat'=>'gravel','icon'=>'fa-droplet','name'=>'10mm Pea Gravel','desc'=>'Rounded washed pea gravel for drainage and landscaping.','unit'=>'Bulk / Bag'],
            ['cat'=>'gravel','icon'=>'fa-droplet','name'=>'20mm Pea Gravel','desc'=>'Washed 20mm rounded gravel for soakaways and drainage.','unit'=>'Bulk / Bag'],
            ['cat'=>'gravel','icon'=>'fa-droplet','name'=>'Limestone Pebble','desc'=>'Quality rounded limestone from modern grading and washing.','unit'=>'Bulk / Bag'],
            // Fill
            ['cat'=>'fill','icon'=>'fa-layer-group','name'=>'Topsoil','desc'=>'General purpose topsoil for landscaping and restoration.','unit'=>'Bulk'],
            ['cat'=>'fill','icon'=>'fa-layer-group','name'=>'Fill Material','desc'=>'Site fill for bulk earthworks and general levelling.','unit'=>'Bulk'],
            ['cat'=>'fill','icon'=>'fa-layer-group','name'=>'Structural Fill','desc'=>'Compactable granular fill for road sub-base and backfill.','unit'=>'Bulk'],
            // Specialist
            ['cat'=>'specialist','icon'=>'fa-flask','name'=>'Hydraulically Bound Mix','desc'=>'EN certified HBM for road sub-base construction.','unit'=>'Bulk'],
            ['cat'=>'specialist','icon'=>'fa-flask','name'=>'Concrete Aggregate','desc'=>'Graded aggregate for concrete production, EN 12620.','unit'=>'Bulk'],
            ['cat'=>'specialist','icon'=>'fa-flask','name'=>'Asphalt Aggregate','desc'=>'Specified crushed limestone for asphalt and bituminous mixes.','unit'=>'Bulk'],
            ['cat'=>'specialist','icon'=>'fa-flask','name'=>'Drainage Stone','desc'=>'Clean open-graded for French drains and soakaways.','unit'=>'Bulk'],
            // Bagged
            ['cat'=>'bagged','icon'=>'fa-box','name'=>'Bagged 20mm Limestone','desc'=>'Washed 20mm limestone in convenient 25kg bags.','unit'=>'25kg Bag'],
            ['cat'=>'bagged','icon'=>'fa-box','name'=>'Bagged Builder\'s Sand','desc'=>'General purpose builder\'s sand in 25kg bags.','unit'=>'25kg Bag'],
            ['cat'=>'bagged','icon'=>'fa-box','name'=>'Bagged Pea Gravel','desc'=>'Washed pea gravel in 25kg bags for garden paths.','unit'=>'25kg Bag'],
            ['cat'=>'bagged','icon'=>'fa-box','name'=>'1 Tonne Bag — Limestone','desc'=>'Crushed limestone in a convenient one tonne bulk bag.','unit'=>'1t Bag'],
            ['cat'=>'bagged','icon'=>'fa-box','name'=>'1 Tonne Bag — Sand','desc'=>'Builder\'s sand in one tonne bulk bag.','unit'=>'1t Bag'],
            ['cat'=>'bagged','icon'=>'fa-box','name'=>'1 Tonne Bag — Gravel','desc'=>'Washed pea gravel in a one tonne bulk bag.','unit'=>'1t Bag'],
        ];
        @endphp

        <div class="hb-grid hb-grid-3" style="gap: 20px;" id="product-grid">
            @foreach($products as $i => $product)
            @php
            $slug = Str::slug($product['name']);
            @endphp
            <article class="hb-product-card hb-reveal"
                     data-filter-category="{{ $product['cat'] }}"
                     style="--reveal-delay: {{ ($i % 6) * 50 }}ms;"
                     id="product-{{ $slug }}">

                <div class="hb-product-card-img">
                    <i class="fa-solid {{ $product['icon'] }}" aria-hidden="true"></i>
                </div>

                <div class="hb-product-card-body">
                    <span class="hb-product-card-cat">{{ ucfirst(str_replace('-', ' ', $product['cat'])) }}</span>
                    <h3 class="hb-product-card-name">{{ $product['name'] }}</h3>
                    <p class="hb-product-card-desc">{{ $product['desc'] }}</p>
                </div>

                <div class="hb-product-card-footer">
                    <span class="hb-product-card-unit">
                        <i class="fa-solid fa-weight-hanging" aria-hidden="true" style="margin-right: 4px; font-size: 11px;"></i>
                        {{ $product['unit'] }}
                    </span>
                    <button class="hb-add-to-cart"
                            data-slug="{{ $slug }}"
                            data-name="{{ $product['name'] }}"
                            data-unit="{{ $product['unit'] }}"
                            data-category="{{ $product['cat'] }}"
                            aria-label="Add {{ $product['name'] }} to cart"
                            type="button">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        Add to Cart
                    </button>
                </div>

            </article>
            @endforeach
        </div>

        {{-- Empty state --}}
        <div data-filter-empty hidden style="text-align: center; padding: 64px 0;">
            <i class="fa-solid fa-box-open" style="font-size: 40px; color: var(--hb-faint); margin-bottom: 16px;"></i>
            <p class="hb-lead">No products match your search.</p>
            <button class="hb-btn hb-btn-outline" style="margin-top: 16px;" onclick="document.querySelector('[data-filter-value=\'all\']').click();">
                Reset filters
            </button>
        </div>

    </div>
</section>

{{-- Floating Cart Summary --}}
<div id="hb-floating-cart" style="display:none; position: fixed; bottom: 28px; right: 28px; background: var(--hb-gold); color: var(--hb-stone-950); border-radius: 50px; padding: 14px 24px; font-weight: 700; font-size: 14px; cursor: pointer; box-shadow: 0 8px 32px rgba(0,0,0,0.2); z-index: 9990; display: none; align-items: center; gap: 10px; transition: transform 0.2s ease;" onclick="window.location='{{ route('cart') }}'">
    <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
    <span id="hb-floating-count">0</span> item(s) — View Cart
</div>

@endsection

@push('scripts')
<script>
(function() {
    var CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
    var cartRoute = '{{ route("cart.add") }}';

    // Load current cart count
    fetch('{{ route("cart.count") }}')
        .then(function(r) { return r.json(); })
        .then(function(d) { syncBadge(d.count); });

    document.querySelectorAll('.hb-add-to-cart').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var original = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Adding...';

            fetch(cartRoute, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    slug: btn.dataset.slug,
                    name: btn.dataset.name,
                    unit: btn.dataset.unit,
                    category: btn.dataset.category,
                    qty: 1,
                }),
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    btn.classList.add('added');
                    btn.innerHTML = '<i class="fa-solid fa-check"></i> Added!';
                    syncBadge(data.cartCount);
                    setTimeout(function() {
                        btn.classList.remove('added');
                        btn.innerHTML = original;
                        btn.disabled = false;
                    }, 2000);
                }
            })
            .catch(function() {
                btn.innerHTML = original;
                btn.disabled = false;
            });
        });
    });

    function syncBadge(count) {
        var badge = document.getElementById('hb-cart-badge');
        var floating = document.getElementById('hb-floating-cart');
        var floatingCount = document.getElementById('hb-floating-count');

        if (badge) {
            badge.textContent = count;
            badge.dataset.count = count;
        }
        if (floating && floatingCount) {
            floatingCount.textContent = count;
            floating.style.display = count > 0 ? 'flex' : 'none';
        }
    }
})();
</script>
@endpush
