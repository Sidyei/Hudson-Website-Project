/**
 * Hudson Brothers Ltd — Preloader
 * SVG path animation → text reveal → progress bar → fade out
 */
(function () {
  'use strict';

  const preloader = document.getElementById('hb-preloader');
  if (!preloader) return;

  const logo = preloader.querySelector('.preloader-logo');
  const text = preloader.querySelector('.preloader-text');
  const fill = preloader.querySelector('.preloader-bar-fill');
  const paths = preloader.querySelectorAll('path');

  let progress = 0;
  let dismissed = false;
  let pageLoaded = false;

  // --- Animate bar progress ---
  function tick() {
    if (dismissed) return;
    // Simulate progress (fast to 85, then waits for real load)
    const target = pageLoaded ? 100 : 85;
    progress += (target - progress) * 0.05;
    if (fill) fill.style.width = progress.toFixed(1) + '%';

    if (progress < 99.5) {
      requestAnimationFrame(tick);
    } else {
      dismiss();
    }
  }

  // --- Draw SVG paths ---
  function drawPaths() {
    paths.forEach((path, i) => {
      const len = path.getTotalLength ? path.getTotalLength() : 300;
      path.style.strokeDasharray = len;
      path.style.strokeDashoffset = len;
      path.style.transition = `stroke-dashoffset 0.8s cubic-bezier(0.22,1,0.36,1) ${i * 0.2}s, fill 0.4s ease ${0.7 + i * 0.15}s`;
    });

    if (logo) {
      logo.style.opacity = '1';
      logo.style.transition = 'opacity 0.5s ease';
    }

    // Trigger draw after next frame
    requestAnimationFrame(() => {
      paths.forEach(p => { p.style.strokeDashoffset = '0'; });
    });
  }

  // --- Reveal brand text ---
  function revealText() {
    if (!text) return;
    text.style.transition = 'opacity 0.6s ease, transform 0.6s cubic-bezier(0.22,1,0.36,1)';
    text.style.opacity = '1';
    text.style.transform = 'translateY(0)';
  }

  // --- Dismiss preloader ---
  function dismiss() {
    if (dismissed) return;
    dismissed = true;

    preloader.style.transition = 'opacity 0.6s cubic-bezier(0.22,1,0.36,1), transform 0.6s cubic-bezier(0.22,1,0.36,1)';
    preloader.style.opacity = '0';
    preloader.style.transform = 'translateY(-20px)';

    setTimeout(() => {
      preloader.style.display = 'none';
      document.body.classList.remove('preloading');
      document.dispatchEvent(new CustomEvent('hb:loaded'));
    }, 650);
  }

  // --- Init sequence ---
  document.body.classList.add('preloading');

  // Draw logo paths at 100ms
  setTimeout(drawPaths, 100);

  // Reveal text at 600ms
  setTimeout(revealText, 600);

  // Start progress bar
  setTimeout(() => requestAnimationFrame(tick), 200);

  // Mark page loaded when DOM + resources ready
  if (document.readyState === 'complete') {
    pageLoaded = true;
  } else {
    window.addEventListener('load', () => { pageLoaded = true; }, { once: true });
  }

  // Hard cap: always dismiss within 3s
  setTimeout(() => {
    pageLoaded = true;
    progress = 99.9;
  }, 3000);
})();
