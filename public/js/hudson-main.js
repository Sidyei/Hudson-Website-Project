/**
 * Hudson Brothers Ltd — Main Application JS
 * Cursor follower, dark mode, scroll reveal, counters,
 * nav behavior, page transitions, mobile menu
 */
(function () {
  'use strict';

  /* =================================================
     1. SCROLL PROGRESS BAR
     ================================================= */
  const progressBar = document.getElementById('hb-scroll-progress');

  function updateProgress() {
    if (!progressBar) return;
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    progressBar.style.width = pct.toFixed(2) + '%';
  }

  window.addEventListener('scroll', updateProgress, { passive: true });

  /* =================================================
     2. CURSOR FOLLOWER
     ================================================= */
  const cursorDot  = document.getElementById('hb-cursor');
  const cursorRing = document.getElementById('hb-cursor-ring');

  let cursorX = -100, cursorY = -100;
  let ringX = -100, ringY = -100;
  let rafCursor;

  if (cursorDot && cursorRing && window.matchMedia('(pointer: fine)').matches) {
    window.addEventListener('mousemove', (e) => {
      cursorX = e.clientX;
      cursorY = e.clientY;
      cursorDot.style.left = cursorX + 'px';
      cursorDot.style.top  = cursorY + 'px';
    }, { passive: true });

    // Smooth ring lag
    function animateCursor() {
      ringX += (cursorX - ringX) * 0.14;
      ringY += (cursorY - ringY) * 0.14;
      cursorRing.style.left = ringX + 'px';
      cursorRing.style.top  = ringY + 'px';
      rafCursor = requestAnimationFrame(animateCursor);
    }

    rafCursor = requestAnimationFrame(animateCursor);

    // Hover state on interactive elements
    const hoverTargets = 'a, button, .hb-btn, .hb-card, .hb-feature-card, input, textarea, label';
    document.addEventListener('mouseover', (e) => {
      if (e.target.closest(hoverTargets)) {
        document.body.classList.add('cursor-hover');
      }
    });
    document.addEventListener('mouseout', (e) => {
      if (e.target.closest(hoverTargets)) {
        document.body.classList.remove('cursor-hover');
      }
    });
  }

  /* =================================================
     3. DARK MODE TOGGLE
     ================================================= */
  const themeToggle = document.getElementById('hb-theme-toggle');
  const THEME_KEY = 'hb-theme';

  function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(THEME_KEY, theme);
  }

  function initTheme() {
    const saved = localStorage.getItem(THEME_KEY);
    if (saved === 'dark') {
      setTheme('dark');
    } else {
      setTheme('light'); // default light
    }
  }

  initTheme();

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const current = document.documentElement.getAttribute('data-theme') || 'light';
      setTheme(current === 'dark' ? 'light' : 'dark');
    });
  }

  /* =================================================
     4. NAVIGATION BEHAVIOR
     ================================================= */
  const nav = document.querySelector('.hb-nav');
  const hero = document.querySelector('.hb-hero');

  function updateNav() {
    if (!nav) return;
    const scrolled = window.scrollY > 24;

    if (hero) {
      nav.classList.toggle('is-hero', !scrolled);
      nav.classList.toggle('is-scrolled', scrolled);
    } else {
      nav.classList.remove('is-hero');
      nav.classList.add('is-scrolled');
    }
  }

  updateNav();
  window.addEventListener('scroll', updateNav, { passive: true });

  /* =================================================
     5. MOBILE MENU
     ================================================= */
  const menuBtn = document.getElementById('hb-menu-btn');
  const mobileMenu = document.getElementById('hb-mobile-menu');

  if (menuBtn && mobileMenu) {
    menuBtn.addEventListener('click', () => {
      const isOpen = menuBtn.classList.toggle('is-open');
      mobileMenu.classList.toggle('is-open', isOpen);
      menuBtn.setAttribute('aria-expanded', String(isOpen));
      mobileMenu.setAttribute('aria-hidden', String(!isOpen));
    });

    // Close on link click
    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        menuBtn.classList.remove('is-open');
        mobileMenu.classList.remove('is-open');
        menuBtn.setAttribute('aria-expanded', 'false');
      });
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
      if (!nav.contains(e.target)) {
        menuBtn.classList.remove('is-open');
        mobileMenu.classList.remove('is-open');
        menuBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* =================================================
     6. ACTIVE NAV LINK
     ================================================= */
  const currentPath = window.location.pathname;

  document.querySelectorAll('.hb-nav-link, .hb-mobile-menu a').forEach(link => {
    const href = link.getAttribute('href') || '';
    const linkPath = href.split('?')[0].split('#')[0];
    if (linkPath && currentPath.endsWith(linkPath)) {
      link.classList.add('active');
    }
  });

  /* =================================================
     7. SCROLL REVEAL (IntersectionObserver)
     ================================================= */
  const revealClasses = ['.hb-reveal', '.hb-reveal-left', '.hb-reveal-right', '.hb-reveal-scale'];
  const revealTargets = document.querySelectorAll(revealClasses.join(', '));

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (prefersReduced) {
    revealTargets.forEach(el => el.classList.add('is-visible'));
  } else if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, {
      rootMargin: '0px 0px -6% 0px',
      threshold: 0.12,
    });

    revealTargets.forEach((el, i) => {
      el.style.setProperty('--reveal-delay', `${(i % 5) * 80}ms`);
      revealObserver.observe(el);
    });
  } else {
    revealTargets.forEach(el => el.classList.add('is-visible'));
  }

  /* =================================================
     8. NUMBER COUNTERS
     ================================================= */
  const counters = document.querySelectorAll('[data-counter]');

  function animateCounter(el) {
    const target = parseFloat(el.dataset.counter);
    const isFloat = !Number.isInteger(target);
    const duration = target > 1000 ? 1200 : 1600;
    const start = performance.now();

    function tick(now) {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const value = target * eased;

      el.textContent = isFloat
        ? value.toFixed(1)
        : Math.round(value).toLocaleString();

      if (progress < 1) {
        requestAnimationFrame(tick);
      } else {
        el.textContent = isFloat ? target.toFixed(1) : target.toLocaleString();
      }
    }

    requestAnimationFrame(tick);
  }

  if (!prefersReduced && counters.length && 'IntersectionObserver' in window) {
    const counterObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        animateCounter(entry.target);
        obs.unobserve(entry.target);
      });
    }, { threshold: 0.5 });

    counters.forEach(el => counterObserver.observe(el));
  }

  /* =================================================
     9. PAGE TRANSITIONS
     ================================================= */
  const transitionEl = document.getElementById('hb-page-transition');

  if (transitionEl && !prefersReduced) {
    // Animate in (leaving overlay)
    requestAnimationFrame(() => {
      transitionEl.classList.add('leaving');
    });

    // Intercept internal links
    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href]');
      if (!link) return;

      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('mailto:') ||
          href.startsWith('tel:') || link.target === '_blank' ||
          link.hasAttribute('data-no-transition')) return;

      // Only same-origin
      try {
        const url = new URL(href, window.location.origin);
        if (url.origin !== window.location.origin) return;
      } catch { return; }

      e.preventDefault();

      // Enter transition
      transitionEl.classList.remove('leaving');
      transitionEl.classList.add('entering');

      setTimeout(() => {
        window.location.href = href;
      }, 480);
    });
  }

  /* =================================================
     10. PRODUCT FILTER (for product-list page)
     ================================================= */
  const filterScope = document.querySelector('[data-filter-scope]');

  if (filterScope) {
    const items = Array.from(filterScope.querySelectorAll('[data-filter-category]'));
    const buttons = Array.from(filterScope.querySelectorAll('.hb-filter-btn[data-filter-value]'));
    const searchInput = filterScope.querySelector('input[data-filter-text]');
    const countEl = filterScope.querySelector('[data-filter-count]');
    const emptyEl = filterScope.querySelector('[data-filter-empty]');

    let activeCategory = 'all';
    let searchQuery = '';

    function applyFilter() {
      let visible = 0;

      items.forEach(item => {
        const cat = item.dataset.filterCategory || '';
        const text = (item.textContent || '').toLowerCase();
        const catMatch = activeCategory === 'all' || cat === activeCategory;
        const searchMatch = !searchQuery || text.includes(searchQuery);
        const show = catMatch && searchMatch;

        item.hidden = !show;
        item.classList.toggle('filterable-hidden', !show);
        if (show) visible++;
      });

      if (countEl) countEl.textContent = `${visible} product${visible !== 1 ? 's' : ''}`;
      if (emptyEl) emptyEl.hidden = visible > 0;

      buttons.forEach(btn => {
        btn.setAttribute('aria-pressed', String(btn.dataset.filterValue === activeCategory));
      });
    }

    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        activeCategory = btn.dataset.filterValue || 'all';
        applyFilter();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        searchQuery = searchInput.value.toLowerCase().trim();
        applyFilter();
      });
    }

    applyFilter();
  }

  /* =================================================
     11. HERO IMAGE SLIDESHOW (if used)
     ================================================= */
  const imageHeroes = document.querySelectorAll('[data-hero-images]');

  imageHeroes.forEach(hero => {
    const slides = hero.querySelectorAll('.hb-hero-slide');
    const images = (hero.dataset.heroImages || '').split(',').map(s => s.trim()).filter(Boolean);

    if (!slides.length || !images.length || prefersReduced) return;

    slides.forEach((slide, i) => {
      slide.style.backgroundImage = `url("${images[i % images.length]}")`;
    });

    if (images.length < 2) return;

    let current = 0;
    let next = 1;

    setInterval(() => {
      const outgoing = slides[current];
      const incomingIdx = (current + 1) % slides.length;
      const incoming = slides[incomingIdx];

      incoming.style.backgroundImage = `url("${images[next % images.length]}")`;
      incoming.classList.add('is-active');
      outgoing.classList.remove('is-active');

      current = incomingIdx;
      next++;
    }, 6500);
  });

  /* =================================================
     12. SMOOTH ANCHOR SCROLL
     ================================================= */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

})();
