(function () {
  "use strict";

  const nav = document.querySelector(".navbar");
  const navToggle = document.querySelector(".navbar-toggler");
  const navCollapse = document.getElementById("primaryMenu");
  const navLinks = document.querySelectorAll(".navbar-nav .nav-link");
  const counters = document.querySelectorAll("[data-counter]");
  const sections = document.querySelectorAll("main section[id]");
  const currentPage = document.body.dataset.page;
  const imageHeroes = document.querySelectorAll("[data-hero-images]");
  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function updateNavState() {
    if (!nav) return;
    nav.classList.toggle("is-scrolled", window.scrollY > 24);
  }

  updateNavState();
  window.addEventListener("scroll", updateNavState, { passive: true });

  function closeMobileMenu() {
    if (!navCollapse || !navCollapse.classList.contains("show")) return;

    if (window.bootstrap && window.bootstrap.Collapse) {
      const collapse = bootstrap.Collapse.getOrCreateInstance(navCollapse);
      collapse.hide();
    } else {
      navCollapse.classList.remove("show");
      navToggle?.setAttribute("aria-expanded", "false");
    }
  }

  if (navToggle && navCollapse && !(window.bootstrap && window.bootstrap.Collapse)) {
    navToggle.addEventListener("click", () => {
      const isOpen = navCollapse.classList.toggle("show");
      navToggle.setAttribute("aria-expanded", String(isOpen));
    });
  }

  navLinks.forEach((link) => {
    link.addEventListener("click", closeMobileMenu);
  });

  function setActiveNavLink() {
    if (currentPage) {
      navLinks.forEach((link) => {
        link.classList.toggle("active", link.dataset.pageLink === currentPage);
      });
      return;
    }

    if (!sections.length) return;

    let current = "top";
    const offset = 130;

    sections.forEach((section) => {
      if (section.getBoundingClientRect().top <= offset) {
        current = section.id;
      }
    });

    navLinks.forEach((link) => {
      const target = link.getAttribute("href")?.replace("#", "");
      link.classList.toggle("active", target === current);
    });
  }

  setActiveNavLink();
  window.addEventListener("scroll", setActiveNavLink, { passive: true });

  imageHeroes.forEach((hero) => {
    const slides = hero.querySelectorAll(".hero-slide");
    const images = (hero.dataset.heroImages || "")
      .split(",")
      .map((image) => image.trim())
      .filter(Boolean);

    if (!slides.length || !images.length) return;

    slides.forEach((slide, index) => {
      slide.style.backgroundImage = `url("${images[index % images.length]}")`;
    });

    if (prefersReducedMotion || images.length < 2 || slides.length < 2) return;

    let activeIndex = 0;
    let nextImageIndex = 1;

    window.setInterval(() => {
      const outgoing = slides[activeIndex];
      const incomingIndex = (activeIndex + 1) % slides.length;
      const incoming = slides[incomingIndex];

      incoming.style.backgroundImage = `url("${images[nextImageIndex % images.length]}")`;
      incoming.classList.add("is-active");
      outgoing.classList.remove("is-active");

      activeIndex = incomingIndex;
      nextImageIndex += 1;
    }, 6500);
  });

  function normalizeFilterValue(value) {
    return (value || "")
      .toString()
      .trim()
      .toLowerCase()
      .replace(/\s+/g, " ");
  }

  function initFilterScopes() {
    const scopes = document.querySelectorAll("[data-filter-scope]");
    if (!scopes.length) return;

    scopes.forEach((scope) => {
      const scopeName = scope.dataset.filterScope;
      const isProducts = scopeName === "products";
      const categoryParam = isProducts ? "productCategory" : "galleryCategory";
      const searchParam = isProducts ? "q" : "";
      const itemSelector = isProducts ? ".product-item" : ".gallery-grid figure";
      const items = Array.from(scope.querySelectorAll(itemSelector));
      const groups = isProducts ? Array.from(scope.querySelectorAll(".product-category")) : [];
      const categoryButtons = Array.from(scope.querySelectorAll("button[data-filter-category]"));
      const searchInput = scope.querySelector("input[data-filter-text]");
      const countTarget = scope.querySelector("[data-filter-count]");
      const emptyTarget = scope.querySelector("[data-filter-empty]");
      const resetButtons = Array.from(scope.querySelectorAll("[data-filter-reset]"));

      if (!items.length || !categoryButtons.length) return;

      let selectedCategory = "all";
      let searchQuery = "";

      items.forEach((item) => {
        const groupCategory = item.closest("[data-filter-category]")?.dataset.filterCategory;

        if (!item.dataset.filterCategory && groupCategory) {
          item.dataset.filterCategory = groupCategory;
        }

        if (!item.dataset.filterText) {
          const categoryText = item.closest(".product-category")?.querySelector(".section-kicker")?.textContent || "";
          item.dataset.filterText = normalizeFilterValue(`${item.textContent} ${categoryText} ${item.dataset.filterCategory || ""}`);
        } else {
          item.dataset.filterText = normalizeFilterValue(item.dataset.filterText);
        }
      });

      function readUrlState() {
        const params = new URLSearchParams(window.location.search);
        const category = params.get(categoryParam);
        const validCategories = new Set(categoryButtons.map((button) => button.dataset.filterCategory));

        selectedCategory = category && validCategories.has(category) ? category : "all";
        searchQuery = searchParam ? normalizeFilterValue(params.get(searchParam)) : "";

        if (searchInput) {
          searchInput.value = searchQuery;
        }
      }

      function writeUrlState(mode) {
        const url = new URL(window.location.href);

        if (selectedCategory === "all") {
          url.searchParams.delete(categoryParam);
        } else {
          url.searchParams.set(categoryParam, selectedCategory);
        }

        if (searchParam) {
          if (searchQuery) {
            url.searchParams.set(searchParam, searchQuery);
          } else {
            url.searchParams.delete(searchParam);
          }
        }

        const next = `${url.pathname}${url.search}${url.hash}`;
        if (next === `${window.location.pathname}${window.location.search}${window.location.hash}`) return;

        if (mode === "replace") {
          window.history.replaceState({}, "", next);
        } else {
          window.history.pushState({}, "", next);
        }
      }

      function setVisible(element, isVisible) {
        element.hidden = !isVisible;
        element.classList.toggle("filterable-hidden", !isVisible);

        if (isVisible) {
          element.classList.add("is-visible");
        }
      }

      function updateCount(visibleCount) {
        if (!countTarget) return;

        if (isProducts) {
          countTarget.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? "product" : "products"}`;
        } else {
          countTarget.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? "image" : "images"}`;
        }
      }

      function applyFilters(options = {}) {
        const shouldSyncUrl = options.syncUrl !== false;
        const historyMode = options.historyMode || "push";
        let visibleCount = 0;

        categoryButtons.forEach((button) => {
          button.setAttribute("aria-pressed", String(button.dataset.filterCategory === selectedCategory));
        });

        items.forEach((item) => {
          const categoryMatches = selectedCategory === "all" || item.dataset.filterCategory === selectedCategory;
          const textMatches = !searchQuery || normalizeFilterValue(item.dataset.filterText).includes(searchQuery);
          const isVisible = categoryMatches && textMatches;

          setVisible(item, isVisible);
          if (isVisible) visibleCount += 1;
        });

        groups.forEach((group) => {
          const hasVisibleItems = Array.from(group.querySelectorAll(".product-item")).some((item) => !item.hidden);
          setVisible(group, hasVisibleItems);
        });

        if (emptyTarget) {
          emptyTarget.hidden = visibleCount > 0;
          emptyTarget.classList.toggle("filterable-hidden", visibleCount > 0);
        }

        updateCount(visibleCount);

        if (shouldSyncUrl) {
          writeUrlState(historyMode);
        }
      }

      categoryButtons.forEach((button) => {
        button.addEventListener("click", () => {
          selectedCategory = button.dataset.filterCategory || "all";
          applyFilters({ historyMode: "push" });
        });
      });

      if (searchInput) {
        searchInput.addEventListener("input", () => {
          searchQuery = normalizeFilterValue(searchInput.value);
          applyFilters({ historyMode: "replace" });
        });
      }

      resetButtons.forEach((button) => {
        button.addEventListener("click", () => {
          selectedCategory = "all";
          searchQuery = "";

          if (searchInput) {
            searchInput.value = "";
          }

          applyFilters({ historyMode: "push" });
        });
      });

      window.addEventListener("popstate", () => {
        readUrlState();
        applyFilters({ syncUrl: false });
      });

      readUrlState();
      applyFilters({ syncUrl: false });
    });
  }

  initFilterScopes();

  const revealTargets = document.querySelectorAll(
    ".section-heading, .service-card, .quality-item, .process-step, .stat-card, .detail-card, .feature-strip, .product-item, .contact-item, .department-card, .download-card, .news-card, .gallery-grid figure, .split-panel, .catalog-intro, .cta-content, .image-feature, .product-visual-card"
  );

  revealTargets.forEach((target, index) => {
    target.classList.add("reveal-on-scroll");
    target.style.setProperty("--reveal-delay", `${Math.min(index % 6, 5) * 45}ms`);
  });

  if (prefersReducedMotion) {
    revealTargets.forEach((target) => target.classList.add("is-visible"));
  } else if ("IntersectionObserver" in window && revealTargets.length) {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        });
      },
      { rootMargin: "0px 0px -8% 0px", threshold: 0.16 }
    );

    revealTargets.forEach((target) => revealObserver.observe(target));
  } else {
    revealTargets.forEach((target) => target.classList.add("is-visible"));
  }

  if ("IntersectionObserver" in window && counters.length && !prefersReducedMotion) {
    const observer = new IntersectionObserver(
      (entries, counterObserver) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;

          const counter = entry.target;
          const target = Number(counter.dataset.counter);
          const duration = target > 1000 ? 900 : 1200;
          const startTime = performance.now();

          function tick(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            counter.textContent = Math.round(target * eased).toLocaleString();

            if (progress < 1) {
              requestAnimationFrame(tick);
            } else {
              counter.textContent = target.toLocaleString();
            }
          }

          requestAnimationFrame(tick);
          counterObserver.unobserve(counter);
        });
      },
      { threshold: 0.45 }
    );

    counters.forEach((counter) => observer.observe(counter));
  }
})();
