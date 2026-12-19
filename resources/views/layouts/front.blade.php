<!doctype html>

<html class="dark scroll-smooth" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>@yield('title', 'Elegance MOTORS INDONESIA')</title>

  <!-- Anti-FOUC Theme Initialization (Synced across User, Auth & Admin) -->
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('elegance-theme');
        var theme = (saved === 'light' || saved === 'dark') ? saved : 'dark';
        document.documentElement.classList.toggle('dark', theme === 'dark');
        document.documentElement.dataset.theme = theme;
      } catch (e) {}
    })();
  </script>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&amp;family=Hanken+Grotesk:wght@400;500;600&amp;family=JetBrains+Mono:wght@500&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />

  <style>
    /* ============================================================
       SYNCHRONIZED THEME TOKENS — WHITE (LIGHT) & OBSIDIAN (DARK)
       ============================================================ */
    :root {
      --c-surface-dim: 246 247 249;
      --c-surface: 246 247 249;
      --c-surface-container-lowest: 255 255 255;
      --c-surface-container-low: 255 255 255;
      --c-surface-container: 238 240 244;
      --c-surface-container-high: 231 233 239;
      --c-surface-container-highest: 221 224 232;
      --c-surface-variant: 226 229 236;
      --c-surface-bright: 255 255 255;
      --c-primary: 20 20 24;
      --c-on-primary: 255 255 255;
      --c-on-surface: 20 20 24;
      --c-on-surface-variant: 82 82 91;
      --c-outline: 113 113 122;
      --c-outline-variant: 212 214 222;
      --c-metallic-start: 220 38 56;
      --c-metallic-end: 146 0 28;
      --c-secondary: 71 85 105;

      --metallic-gradient: linear-gradient(135deg, #dc2638 0%, #92001c 100%);
      --grid-line: rgba(15, 23, 42, 0.055);
      --glow-color: rgba(220, 38, 56, 0.075);
      --card-sheen: rgba(220, 38, 56, 0.06);
      --glass-bg: rgba(255, 255, 255, 0.82);
      --glass-card-bg: rgba(255, 255, 255, 0.88);
      --glass-border: rgba(15, 23, 42, 0.08);
      --glass-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
      --nav-float-bg: rgba(255, 255, 255, 0.86);
      --nav-float-border: rgba(15, 23, 42, 0.09);
      --nav-float-shadow: 0 14px 34px rgba(15, 23, 42, 0.1);
      --scrollbar-track: #eef0f4;
      --scrollbar-thumb: #cbd0dc;
      --mouse-x: 50%;
      --mouse-y: 50%;
    }

    html.dark {
      --c-surface-dim: 19 19 22;
      --c-surface: 19 19 22;
      --c-surface-container-lowest: 14 14 17;
      --c-surface-container-low: 27 27 30;
      --c-surface-container: 31 31 34;
      --c-surface-container-high: 42 42 45;
      --c-surface-container-highest: 53 52 56;
      --c-surface-variant: 53 52 56;
      --c-surface-bright: 57 57 60;
      --c-primary: 228 226 227;
      --c-on-primary: 48 48 49;
      --c-on-surface: 228 225 230;
      --c-on-surface-variant: 198 198 202;
      --c-outline: 144 145 148;
      --c-outline-variant: 70 70 74;
      --c-metallic-start: 226 54 68;
      --c-metallic-end: 146 0 28;
      --c-secondary: 189 200 211;

      --metallic-gradient: linear-gradient(135deg, #e23644 0%, #92001c 100%);
      --grid-line: rgba(255, 255, 255, 0.045);
      --glow-color: rgba(226, 54, 68, 0.11);
      --card-sheen: rgba(255, 255, 255, 0.09);
      --glass-bg: rgba(255, 255, 255, 0.03);
      --glass-card-bg: rgba(255, 255, 255, 0.035);
      --glass-border: rgba(255, 255, 255, 0.08);
      --glass-shadow: none;
      --nav-float-bg: rgba(24, 24, 28, 0.8);
      --nav-float-border: rgba(255, 255, 255, 0.1);
      --nav-float-shadow: 0 18px 36px rgba(0, 0, 0, 0.45);
      --scrollbar-track: #0e0e11;
      --scrollbar-thumb: #2a2a2d;
    }

    body {
      background-color: rgb(var(--c-surface-dim));
      color: rgb(var(--c-on-surface));
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      transition: background-color 0.25s ease, color 0.25s ease;
    }

    /* 1. Lightweight GPU-Composited Animated Grid Background */
    .bg-grid-animate {
      overflow: hidden;
      mask-image: radial-gradient(circle at center, black 10%, transparent 80%);
      -webkit-mask-image: radial-gradient(circle at center, black 10%, transparent 80%);
    }

    .bg-grid-animate::before {
      content: "";
      position: absolute;
      inset: -50px;
      background-size: 50px 50px;
      background-image:
        linear-gradient(to right, var(--grid-line) 1px, transparent 1px),
        linear-gradient(to bottom, var(--grid-line) 1px, transparent 1px);
      will-change: transform;
      animation: grid-drift 18s linear infinite;
    }

    @keyframes grid-drift {
      0% { transform: translate3d(0, 0, 0); }
      100% { transform: translate3d(50px, 50px, 0); }
    }

    /* 2. Global Mouse Glow Effect (Desktop pointer only) */
    .mouse-glow {
      position: fixed;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      opacity: 0;
      transition: opacity 0.4s ease;
      background: radial-gradient(560px circle at var(--mouse-x) var(--mouse-y),
          var(--glow-color),
          transparent 42%);
    }

    @media (hover: hover) and (pointer: fine) {
      .mouse-glow.is-active { opacity: 1; }
    }

    /* 3. Refined Tilt Card with Internal Glow (Lightweight GPU) */
    .tilt-card {
      position: relative;
      transform-style: preserve-3d;
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s ease, box-shadow 0.3s ease, background-color 0.25s ease;
      overflow: hidden;
    }

    .tilt-card::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      background: radial-gradient(360px circle at var(--card-mouse-x, 50%) var(--card-mouse-y, 50%),
          var(--card-sheen),
          transparent 42%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    @media (hover: hover) and (pointer: fine) {
      .tilt-card:hover::before { opacity: 1; }
    }

    /* Adaptive Lightweight Glassmorphism */
    .glass-panel {
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
    }

    .glass-card {
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      background: var(--glass-card-bg);
      border: 1px solid var(--glass-border);
      box-shadow: var(--glass-shadow);
    }

    @media (max-width: 767px) {
      .glass-panel, .glass-card {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
      }
    }

    .metallic-cta, .metallic-button {
      background: var(--metallic-gradient);
      color: #ffffff;
      box-shadow: 0 4px 16px rgba(220, 38, 56, 0.28);
      transition: transform 0.28s cubic-bezier(0.23, 1, 0.32, 1), box-shadow 0.28s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .metallic-cta:hover, .metallic-button:hover {
      box-shadow: 0 10px 28px rgba(220, 38, 56, 0.42);
      transform: translateY(-2px);
    }

    .metallic-cta:active, .metallic-button:active {
      transform: translateY(0) scale(0.99);
    }

    .text-glow { text-shadow: 0 0 32px rgba(220, 38, 56, 0.2); }
    html.dark .text-glow { text-shadow: 0 0 36px rgba(226, 54, 68, 0.3); }

    .sheen-effect {
      position: relative;
      overflow: hidden;
    }
    .sheen-effect::after {
      content: "";
      position: absolute;
      top: 0; left: -150%;
      width: 60%; height: 100%;
      background: linear-gradient(120deg, transparent, rgba(255,255,255,0.12), transparent);
      transition: left 1s ease;
      pointer-events: none;
    }
    .sheen-effect:hover::after { left: 150%; }

    /* Subtle GPU Scroll Reveal */
    [data-reveal] {
      opacity: 0;
      transform: translate3d(0, 14px, 0);
      transition: opacity 0.42s cubic-bezier(0.22, 1, 0.36, 1), transform 0.42s cubic-bezier(0.22, 1, 0.36, 1);
      will-change: opacity, transform;
    }

    [data-reveal].is-revealed {
      opacity: 1;
      transform: translate3d(0, 0, 0);
      will-change: auto;
    }

    /* Navbar Smooth Floating Transition */
    #main-nav {
      left: 50%;
      transform: translateX(-50%);
      width: 100%;
      transition:
        width 0.42s cubic-bezier(0.22, 1, 0.36, 1),
        margin-top 0.42s cubic-bezier(0.22, 1, 0.36, 1),
        border-radius 0.42s cubic-bezier(0.22, 1, 0.36, 1),
        background-color 0.3s ease,
        box-shadow 0.3s ease,
        border-color 0.3s ease;
    }

    #main-nav.nav-floating {
      margin-top: 0.75rem;
      width: calc(100% - 1.5rem);
      max-width: 1280px;
      border-radius: 9999px;
      background: var(--nav-float-bg);
      border: 1px solid var(--nav-float-border);
      box-shadow: var(--nav-float-shadow);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
    }

    @media (min-width: 768px) {
      #main-nav.nav-floating {
        margin-top: 1rem;
        width: calc(100% - 2.5rem);
      }
    }

    /* Theme Toggle Icon Swap */
    .theme-icon-sun { display: none; }
    .theme-icon-moon { display: inline-flex; }
    html.dark .theme-icon-sun { display: inline-flex; }
    html.dark .theme-icon-moon { display: none; }

    /* Prevent scrollbar jump when mobile menu opens */
    body.menu-open {
      overflow: hidden;
      padding-right: var(--scrollbar-width, 0px);
    }

    #mobile-menu-overlay {
      transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.32s ease;
      opacity: 0;
      visibility: hidden;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
    }

    #mobile-menu-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    #mobile-menu-content {
      transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.36s ease;
      transform: translate3d(0, -14px, 0);
      opacity: 0;
    }

    #mobile-menu-overlay.active #mobile-menu-content {
      transform: translate3d(0, 0, 0);
      opacity: 1;
    }

    /* Respect Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
      .bg-grid-animate::before { animation: none; }
      [data-reveal] { opacity: 1; transform: none; transition: none; }
      .tilt-card, #main-nav, #mobile-menu-overlay, #mobile-menu-content { transition: none; }
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: var(--scrollbar-track); }
    ::-webkit-scrollbar-thumb { background: var(--scrollbar-thumb); border-radius: 99px; }

    @media print {
      #main-nav, footer, .mouse-glow, .bg-grid-animate, .no-print { display: none !important; }
      body { background: #ffffff !important; color: #111827 !important; }
    }
  </style>
  @stack('styles')

  <!-- Tailwind Runtime Config (Token-driven for synced White & Dark mode) -->
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "surface-dim": "rgb(var(--c-surface-dim) / <alpha-value>)",
            background: "rgb(var(--c-surface-dim) / <alpha-value>)",
            surface: "rgb(var(--c-surface) / <alpha-value>)",
            "surface-container-lowest": "rgb(var(--c-surface-container-lowest) / <alpha-value>)",
            "surface-container-low": "rgb(var(--c-surface-container-low) / <alpha-value>)",
            "surface-container": "rgb(var(--c-surface-container) / <alpha-value>)",
            "surface-container-high": "rgb(var(--c-surface-container-high) / <alpha-value>)",
            "surface-container-highest": "rgb(var(--c-surface-container-highest) / <alpha-value>)",
            "surface-variant": "rgb(var(--c-surface-variant) / <alpha-value>)",
            "surface-bright": "rgb(var(--c-surface-bright) / <alpha-value>)",
            primary: "rgb(var(--c-primary) / <alpha-value>)",
            "on-primary": "rgb(var(--c-on-primary) / <alpha-value>)",
            "on-surface": "rgb(var(--c-on-surface) / <alpha-value>)",
            "on-background": "rgb(var(--c-on-surface) / <alpha-value>)",
            "on-surface-variant": "rgb(var(--c-on-surface-variant) / <alpha-value>)",
            outline: "rgb(var(--c-outline) / <alpha-value>)",
            "outline-variant": "rgb(var(--c-outline-variant) / <alpha-value>)",
            "metallic-start": "rgb(var(--c-metallic-start) / <alpha-value>)",
            "metallic-end": "rgb(var(--c-metallic-end) / <alpha-value>)",
            secondary: "rgb(var(--c-secondary) / <alpha-value>)",
          },
          borderRadius: {
            DEFAULT: "0.125rem",
            lg: "0.25rem",
            xl: "0.5rem",
            full: "0.75rem",
          },
          spacing: {
            "container-max": "1440px",
            "unit-base": "8px",
            gutter: "32px",
            "section-gap": "120px",
            "margin-desktop": "80px",
            "margin-mobile": "20px",
          },
          fontFamily: {
            "headline-xl-mobile": ["Sora"],
            "body-md": ["Hanken Grotesk"],
            "headline-xl": ["Sora"],
            "headline-md": ["Sora"],
            "display-lg": ["Sora"],
            "label-sm": ["JetBrains Mono"],
            "body-lg": ["Hanken Grotesk"],
            headline: ["Sora"],
          },
          fontSize: {
            "headline-xl-mobile": ["32px", { lineHeight: "1.2", fontWeight: "700" }],
            "body-md": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
            "headline-xl": ["48px", { lineHeight: "1.2", fontWeight: "700" }],
            "headline-md": ["32px", { lineHeight: "1.3", fontWeight: "600" }],
            "display-lg": ["72px", { lineHeight: "1.1", letterSpacing: "-0.02em", fontWeight: "800" }],
            "label-sm": ["12px", { lineHeight: "1.0", letterSpacing: "0.05em", fontWeight: "500" }],
            "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }],
          },
        },
      },
    };
  </script>
</head>

<body class="relative min-h-screen flex flex-col bg-surface-dim selection:bg-metallic-start selection:text-white">
  <div class="mouse-glow" id="mouse-glow" aria-hidden="true"></div>
  <div class="fixed inset-0 bg-grid-animate pointer-events-none z-0" aria-hidden="true"></div>

  <!-- Navbar -->
  @include('components.navbar')

  <!-- Main Content -->
  <div class="flex-1">
    @yield('content')
  </div>

  <!-- Footer -->
  @include('components.footer')

  <script>
    (function () {
      // 0. Synchronized Theme Controller (User + Auth + Admin + Cross-Tab)
      function applyTheme(theme) {
        var isDark = theme === "dark";
        document.documentElement.classList.toggle("dark", isDark);
        document.documentElement.dataset.theme = theme;
        document.querySelectorAll("[data-theme-toggle]").forEach(function (btn) {
          btn.setAttribute("aria-pressed", isDark ? "true" : "false");
          btn.setAttribute("title", isDark ? "Beralih ke White Mode" : "Beralih ke Dark Mode");
          var label = btn.querySelector("[data-theme-label]");
          if (label) label.textContent = isDark ? "White Mode" : "Dark Mode";
        });
      }

      window.toggleEleganceTheme = function () {
        var next = document.documentElement.classList.contains("dark") ? "light" : "dark";
        try { localStorage.setItem("elegance-theme", next); } catch (e) {}
        applyTheme(next);
      };

      applyTheme(document.documentElement.classList.contains("dark") ? "dark" : "light");

      document.querySelectorAll("[data-theme-toggle]").forEach(function (btn) {
        btn.addEventListener("click", window.toggleEleganceTheme);
      });

      window.addEventListener("storage", function (e) {
        if (e.key === "elegance-theme" && (e.newValue === "light" || e.newValue === "dark")) {
          applyTheme(e.newValue);
        }
      });

      var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      var isFinePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

      // 1. Lightweight rAF Mouse Glow & Per-Card 3D Tilt (Desktop pointer only)
      if (isFinePointer && !prefersReducedMotion) {
        var mouseGlow = document.getElementById("mouse-glow");
        var mouseX = 0;
        var mouseY = 0;
        var glowScheduled = false;

        document.addEventListener("pointermove", function (e) {
          mouseX = e.clientX;
          mouseY = e.clientY;
          if (mouseGlow && !mouseGlow.classList.contains("is-active")) {
            mouseGlow.classList.add("is-active");
          }
          if (!glowScheduled) {
            glowScheduled = true;
            requestAnimationFrame(function () {
              document.documentElement.style.setProperty("--mouse-x", mouseX + "px");
              document.documentElement.style.setProperty("--mouse-y", mouseY + "px");
              glowScheduled = false;
            });
          }
        }, { passive: true });

        document.querySelectorAll(".tilt-card").forEach(function (card) {
          var cardFrame = null;
          var cachedRect = null;

          card.addEventListener("pointerenter", function () {
            cachedRect = card.getBoundingClientRect();
          }, { passive: true });

          card.addEventListener("pointermove", function (e) {
            if (!cachedRect) cachedRect = card.getBoundingClientRect();
            var clientX = e.clientX;
            var clientY = e.clientY;

            if (cardFrame) return;
            cardFrame = requestAnimationFrame(function () {
              var x = clientX - cachedRect.left;
              var y = clientY - cachedRect.top;
              card.style.setProperty("--card-mouse-x", x + "px");
              card.style.setProperty("--card-mouse-y", y + "px");

              var rotateX = ((y - cachedRect.height / 2) / 90).toFixed(2);
              var rotateY = ((cachedRect.width / 2 - x) / 90).toFixed(2);
              card.style.transform = "perspective(1000px) rotateX(" + rotateX + "deg) rotateY(" + rotateY + "deg) scale3d(1.01, 1.01, 1.01)";
              cardFrame = null;
            });
          }, { passive: true });

          card.addEventListener("pointerleave", function () {
            if (cardFrame) {
              cancelAnimationFrame(cardFrame);
              cardFrame = null;
            }
            cachedRect = null;
            card.style.transform = "";
          }, { passive: true });
        });
      }

      // 2. Lightweight IntersectionObserver Scroll Reveal
      var revealEls = document.querySelectorAll("[data-reveal]");
      if (revealEls.length > 0) {
        if (prefersReducedMotion || !("IntersectionObserver" in window)) {
          revealEls.forEach(function (el) { el.classList.add("is-revealed"); });
        } else {
          var revealObserver = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
              if (entry.isIntersecting) {
                var delay = entry.target.getAttribute("data-reveal-delay");
                if (delay) entry.target.style.transitionDelay = delay + "ms";
                entry.target.classList.add("is-revealed");
                obs.unobserve(entry.target);
              }
            });
          }, { threshold: 0.08, rootMargin: "0px 0px -30px 0px" });

          revealEls.forEach(function (el) { revealObserver.observe(el); });
        }
      }

      // 3. Floating Navbar & Accessible Mobile Menu
      var mainNav = document.getElementById("main-nav");
      var hamburgerBtn = document.getElementById("hamburger-btn");
      var closeMenuBtn = document.getElementById("close-menu-btn");
      var mobileMenu = document.getElementById("mobile-menu-overlay");
      var SCROLL_THRESHOLD = 48;

      function setScrollbarWidthVar() {
        var scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        document.documentElement.style.setProperty("--scrollbar-width", scrollbarWidth + "px");
      }
      setScrollbarWidthVar();
      window.addEventListener("resize", setScrollbarWidthVar, { passive: true });

      var isTicking = false;
      function updateNavbarState() {
        if (mainNav) {
          mainNav.classList.toggle("nav-floating", window.scrollY > SCROLL_THRESHOLD);
        }
        isTicking = false;
      }

      window.addEventListener("scroll", function () {
        if (!isTicking) {
          requestAnimationFrame(updateNavbarState);
          isTicking = true;
        }
      }, { passive: true });
      updateNavbarState();

      function openMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.add("active");
        mobileMenu.setAttribute("aria-hidden", "false");
        document.body.classList.add("menu-open");
        if (hamburgerBtn) hamburgerBtn.setAttribute("aria-expanded", "true");
      }

      function closeMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.remove("active");
        mobileMenu.setAttribute("aria-hidden", "true");
        document.body.classList.remove("menu-open");
        if (hamburgerBtn) hamburgerBtn.setAttribute("aria-expanded", "false");
      }

      if (hamburgerBtn) hamburgerBtn.addEventListener("click", openMobileMenu);
      if (closeMenuBtn) closeMenuBtn.addEventListener("click", closeMobileMenu);

      if (mobileMenu) {
        mobileMenu.querySelectorAll("a").forEach(function (link) {
          link.addEventListener("click", closeMobileMenu);
        });
      }

      document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && mobileMenu && mobileMenu.classList.contains("active")) {
          closeMobileMenu();
        }
      });
    })();
  </script>
  @stack('scripts')
</body>

</html>
