@extends('layouts.app')
@section('title', 'Gallery | Hudson Brothers Ltd')
@section('meta_description', 'Gallery of Philipstown Quarry operations, aggregate products, and fleet vehicles from Hudson Brothers Ltd, Blessington, Co. Wicklow.')
@section('nav_class', 'is-scrolled')

@push('styles')
<style>
.hb-gallery-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.hb-gallery-item {
  border-radius: var(--hb-radius-lg);
  overflow: hidden;
  position: relative;
  aspect-ratio: 4/3;
  background: var(--hb-surface);
  cursor: pointer;
}

.hb-gallery-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s var(--hb-ease), filter 0.4s ease;
}

.hb-gallery-item:hover img {
  transform: scale(1.06);
  filter: brightness(0.85);
}

.hb-gallery-item-overlay {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: flex-end;
  padding: 20px;
  background: linear-gradient(to top, rgba(15,13,11,0.7) 0%, transparent 60%);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.hb-gallery-item:hover .hb-gallery-item-overlay { opacity: 1; }

.hb-gallery-item-overlay span {
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 0.02em;
}

.hb-gallery-item.span-2 { grid-column: span 2; }
.hb-gallery-item.tall   { aspect-ratio: 3/4; }

/* Lightbox */
.hb-lightbox {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.92);
  z-index: 99990;
  align-items: center;
  justify-content: center;
  padding: 24px;
  backdrop-filter: blur(8px);
}

.hb-lightbox.is-open { display: flex; }

.hb-lightbox img {
  max-width: 100%;
  max-height: 90vh;
  object-fit: contain;
  border-radius: 12px;
}

.hb-lightbox-close {
  position: absolute;
  top: 20px;
  right: 20px;
  width: 40px;
  height: 40px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255,255,255,0.1);
  color: #fff;
  font-size: 18px;
  transition: background 0.2s;
}

.hb-lightbox-close:hover { background: rgba(255,255,255,0.2); }

@media (max-width: 768px) {
  .hb-gallery-grid { grid-template-columns: 1fr 1fr; }
  .hb-gallery-item.span-2 { grid-column: span 1; }
}

@media (max-width: 480px) {
  .hb-gallery-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

<div style="background: var(--hb-surface); border-bottom: 1px solid var(--hb-line); padding: calc(var(--hb-nav-height) + 64px) 0 64px;">
    <div class="hb-container">
        <p class="hb-kicker hb-reveal">Quarry &amp; Operations</p>
        <div class="hb-divider hb-reveal" style="--reveal-delay:80ms;"></div>
        <h1 class="hb-h1 hb-reveal" style="--reveal-delay:120ms;">Gallery</h1>
        <p class="hb-lead hb-reveal" style="--reveal-delay:180ms; max-width: 560px; margin-top: 16px;">A look at operations, products, and fleet at Philipstown Quarry, Blessington, Co. Wicklow.</p>
    </div>
</div>

<section class="hb-section">
    <div class="hb-container">

        @php
        $imageDir = public_path('assets/images');
        $extensions = ['jpg','jpeg','png','webp','JPG','JPEG','PNG'];
        $images = [];
        foreach ($extensions as $ext) {
            $found = glob($imageDir . '/*.' . $ext) ?: [];
            $images = array_merge($images, $found);
        }
        $images = array_filter($images, fn($f) => !str_contains(strtolower(basename($f)), 'logo'));
        $images = array_values(array_map(fn($f) => basename($f), $images));
        @endphp

        @if(count($images) > 0)
        <div class="hb-gallery-grid">
            @foreach($images as $i => $img)
            @php
            $span = ($i === 0 || $i === 5 || $i === 9) ? ' span-2' : '';
            @endphp
            <div class="hb-gallery-item{{ $span }} hb-reveal" style="--reveal-delay: {{ ($i % 6) * 60 }}ms;"
                 data-lightbox="{{ asset('assets/images/' . $img) }}"
                 data-caption="{{ ucfirst(str_replace(['-','_','.jpg','.jpeg','.png','.webp'], [' ',' ','','','',''], $img)) }}"
                 role="button"
                 tabindex="0"
                 aria-label="View image">
                <img src="{{ asset('assets/images/' . $img) }}"
                     alt="Philipstown Quarry — {{ ucfirst(str_replace(['-','_'], ' ', pathinfo($img, PATHINFO_FILENAME))) }}"
                     loading="{{ $i < 6 ? 'eager' : 'lazy' }}">
                <div class="hb-gallery-item-overlay">
                    <span>{{ ucfirst(str_replace(['-','_','.jpg','.jpeg','.png','.webp'], [' ',' ','','','',''], pathinfo($img, PATHINFO_FILENAME))) }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align: center; padding: 80px 0;">
            <i class="fa-solid fa-image" style="font-size: 48px; color: var(--hb-faint); margin-bottom: 20px;"></i>
            <p class="hb-lead">Gallery images will appear here.</p>
            <p class="hb-body" style="margin-top: 8px;">Images should be placed in <code>public/assets/images/</code>.</p>
        </div>
        @endif

    </div>
</section>

{{-- Lightbox --}}
<div class="hb-lightbox" id="hb-lightbox" role="dialog" aria-label="Image viewer" aria-modal="true">
    <button class="hb-lightbox-close" id="hb-lightbox-close" aria-label="Close image viewer">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
    <img src="" alt="" id="hb-lightbox-img">
</div>

@endsection

@push('scripts')
<script>
(function() {
  var lightbox   = document.getElementById('hb-lightbox');
  var lbImg      = document.getElementById('hb-lightbox-img');
  var lbClose    = document.getElementById('hb-lightbox-close');
  var items      = document.querySelectorAll('[data-lightbox]');

  function open(src, caption) {
    lbImg.src = src;
    lbImg.alt = caption || '';
    lightbox.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    lbClose.focus();
  }

  function close() {
    lightbox.classList.remove('is-open');
    document.body.style.overflow = '';
    lbImg.src = '';
  }

  items.forEach(function(item) {
    item.addEventListener('click', function() {
      open(item.dataset.lightbox, item.dataset.caption);
    });
    item.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        open(item.dataset.lightbox, item.dataset.caption);
      }
    });
  });

  lbClose.addEventListener('click', close);
  lightbox.addEventListener('click', function(e) {
    if (e.target === lightbox) close();
  });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && lightbox.classList.contains('is-open')) close();
  });
})();
</script>
@endpush
