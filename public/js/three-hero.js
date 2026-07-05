/**
 * Hudson Brothers Ltd — Three.js Hero Background
 * Floating stone/aggregate particles reacting to mouse
 * Mobile: gracefully disabled (CSS fallback)
 */

(function () {
  'use strict';

  const canvas = document.getElementById('hb-three-canvas');
  if (!canvas) return;

  // Mobile: skip Three.js, use CSS gradient instead
  const isMobile = /iPhone|iPad|Android/i.test(navigator.userAgent) ||
    window.innerWidth < 768;

  if (isMobile) {
    canvas.style.display = 'none';
    return;
  }

  // Check WebGL support
  function hasWebGL() {
    try {
      const testCanvas = document.createElement('canvas');
      return !!(testCanvas.getContext('webgl') || testCanvas.getContext('experimental-webgl'));
    } catch (e) { return false; }
  }

  if (!hasWebGL()) {
    canvas.style.display = 'none';
    return;
  }

  // Load Three.js from CDN
  const script = document.createElement('script');
  script.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js';
  script.onload = initThree;
  script.onerror = () => { canvas.style.display = 'none'; };
  document.head.appendChild(script);

  function initThree() {
    if (typeof THREE === 'undefined') return;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 5;

    const renderer = new THREE.WebGLRenderer({
      canvas,
      alpha: true,
      antialias: false, // performance
    });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
    renderer.setClearColor(0x000000, 0);

    // --- Particle system: floating stone aggregate ---
    const PARTICLE_COUNT = 900;
    const positions = new Float32Array(PARTICLE_COUNT * 3);
    const colors = new Float32Array(PARTICLE_COUNT * 3);
    const sizes = new Float32Array(PARTICLE_COUNT);
    const velocities = [];

    // Stone/quarry color palette
    const stoneColors = [
      new THREE.Color('#8a7a6a'),  // warm stone
      new THREE.Color('#c8922a'),  // gold accent
      new THREE.Color('#6b5c4e'),  // dark stone
      new THREE.Color('#a89880'),  // light stone
      new THREE.Color('#b07840'),  // amber stone
    ];

    for (let i = 0; i < PARTICLE_COUNT; i++) {
      const i3 = i * 3;

      // Spread in a volume
      positions[i3]     = (Math.random() - 0.5) * 18;
      positions[i3 + 1] = (Math.random() - 0.5) * 12;
      positions[i3 + 2] = (Math.random() - 0.5) * 8;

      // Random stone color
      const c = stoneColors[Math.floor(Math.random() * stoneColors.length)];
      const brightness = 0.3 + Math.random() * 0.5;
      colors[i3]     = c.r * brightness;
      colors[i3 + 1] = c.g * brightness;
      colors[i3 + 2] = c.b * brightness;

      sizes[i] = 0.5 + Math.random() * 3;

      velocities.push({
        x: (Math.random() - 0.5) * 0.002,
        y: (Math.random() - 0.5) * 0.002,
        z: (Math.random() - 0.5) * 0.001,
      });
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
    geometry.setAttribute('size', new THREE.BufferAttribute(sizes, 1));

    const material = new THREE.PointsMaterial({
      size: 0.04,
      vertexColors: true,
      transparent: true,
      opacity: 0.55,
      sizeAttenuation: true,
      blending: THREE.AdditiveBlending,
      depthWrite: false,
    });

    const particles = new THREE.Points(geometry, material);
    scene.add(particles);

    // --- Mouse parallax ---
    let mouseX = 0;
    let mouseY = 0;
    let targetX = 0;
    let targetY = 0;

    window.addEventListener('mousemove', (e) => {
      mouseX = (e.clientX / window.innerWidth - 0.5) * 2;
      mouseY = -(e.clientY / window.innerHeight - 0.5) * 2;
    }, { passive: true });

    // --- Resize ---
    window.addEventListener('resize', () => {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    }, { passive: true });

    // --- Animation loop ---
    let frame = 0;
    let rafId;
    let isVisible = true;

    // Pause when tab hidden (battery optimization)
    document.addEventListener('visibilitychange', () => {
      isVisible = !document.hidden;
      if (isVisible) animate();
    });

    function animate() {
      if (!isVisible) return;
      rafId = requestAnimationFrame(animate);
      frame++;

      // Smooth mouse follow
      targetX += (mouseX - targetX) * 0.03;
      targetY += (mouseY - targetY) * 0.03;

      // Drift particles
      const posAttr = geometry.attributes.position;
      for (let i = 0; i < PARTICLE_COUNT; i++) {
        const i3 = i * 3;
        posAttr.array[i3]     += velocities[i].x;
        posAttr.array[i3 + 1] += velocities[i].y;
        posAttr.array[i3 + 2] += velocities[i].z;

        // Wrap bounds
        if (posAttr.array[i3]     >  9) posAttr.array[i3]     = -9;
        if (posAttr.array[i3]     < -9) posAttr.array[i3]     =  9;
        if (posAttr.array[i3 + 1] >  6) posAttr.array[i3 + 1] = -6;
        if (posAttr.array[i3 + 1] < -6) posAttr.array[i3 + 1] =  6;
      }
      posAttr.needsUpdate = true;

      // Rotate slightly + mouse parallax
      particles.rotation.y = targetX * 0.15 + frame * 0.0003;
      particles.rotation.x = targetY * 0.10;

      renderer.render(scene, camera);
    }

    animate();

    // Stop Three.js when hero scrolls out of view (performance)
    const hero = document.querySelector('.hb-hero');
    if (hero && 'IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        isVisible = entries[0].isIntersecting;
        if (isVisible) animate();
      }, { threshold: 0 });
      observer.observe(hero);
    }
  }
})();
