<!doctype html>

<html class="dark scroll-smooth" lang="id">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>@yield('title', 'Elegance Motors Indonesia')</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />

  <script>
    (function () {
      try {
        var saved = localStorage.getItem('elegance-theme');
        var theme = (saved === 'light' || saved === 'dark') ? saved : 'dark';
        document.documentElement.classList.toggle('dark', theme === 'dark');
        document.documentElement.dataset.theme = theme;

        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var lowPower = (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2)
          || (navigator.deviceMemory && navigator.deviceMemory <= 2);
        if (lowPower) {
          document.documentElement.classList.add('em-low-power');
        }

        var navEntry = (window.performance && performance.getEntriesByType)
          ? performance.getEntriesByType('navigation')[0]
          : null;
        var isReload = navEntry && navEntry.type === 'reload';
        var isHome = window.location.pathname === '/' || window.location.pathname === '';
        if (!reduced && (!sessionStorage.getItem('elegance_preloader_seen') || (isReload && isHome))) {
          document.documentElement.classList.add('em-preloader-active');
        }
      } catch (e) {}
    })();
  </script>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&amp;family=Hanken+Grotesk:wght@400;500;600&amp;family=JetBrains+Mono:wght@500&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />

  <style>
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
      --tilt-hover-shadow: 0 18px 38px rgba(15, 23, 42, 0.09), 0 0 0 1px rgba(220, 38, 56, 0.14);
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
      --tilt-hover-shadow: 0 18px 40px rgba(0, 0, 0, 0.38), 0 0 26px rgba(226, 54, 68, 0.08);
      --nav-float-bg: rgba(24, 24, 28, 0.8);
      --nav-float-border: rgba(255, 255, 255, 0.1);
      --nav-float-shadow: 0 18px 36px rgba(0, 0, 0, 0.45);
      --scrollbar-track: #0e0e11;
      --scrollbar-thumb: #2a2a2d;
    }

    html {
      overflow-y: scroll;
    }

    body {
      background-color: rgb(var(--c-surface-dim));
      color: rgb(var(--c-on-surface));
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      transition: background-color 0.25s ease, color 0.25s ease;
    }

    /* Animated background grid */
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

    /* Cursor spotlight on desktop */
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

    /* Interactive card tilt & cursor sheen */
    .tilt-card {
      position: relative;
      transform-style: preserve-3d;
      backface-visibility: hidden;
      -webkit-backface-visibility: hidden;
      transition:
        transform 0.26s cubic-bezier(0.22, 1, 0.36, 1),
        border-color 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        background-color 0.25s ease;
      overflow: hidden;
    }

    .tilt-card.is-tilting {
      will-change: transform;
    }

    .tilt-card::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      background: radial-gradient(380px circle at var(--card-mouse-x, 50%) var(--card-mouse-y, 50%),
          var(--card-sheen),
          transparent 44%);
      opacity: 0;
      transition: opacity 0.24s ease;
    }

    .tilt-card .tilt-media {
      transition: transform 0.48s cubic-bezier(0.22, 1, 0.36, 1);
    }

    @media (hover: hover) and (pointer: fine) {
      .tilt-card.is-tilting,
      .tilt-card:hover {
        border-color: rgb(var(--c-metallic-start) / 0.38);
        box-shadow: var(--tilt-hover-shadow);
      }
      .tilt-card.is-tilting::before {
        opacity: 1;
      }
      .tilt-card:hover .tilt-media {
        will-change: transform;
        transform: scale3d(1.022, 1.022, 1);
      }
    }

    /* Glass surfaces */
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

    /* First-Visit Liquid Circle Preloader (2 waves at different speeds) */
    #em-preloader {
      display: none;
      opacity: 1;
      will-change: opacity;
      transition: opacity 0.52s cubic-bezier(0.22, 1, 0.36, 1);
    }

    #em-preloader .em-preloader-core {
      opacity: 1;
      transform: translate3d(0, 0, 0) scale(1);
      will-change: transform, opacity;
      transition:
        opacity 0.44s cubic-bezier(0.22, 1, 0.36, 1),
        transform 0.52s cubic-bezier(0.22, 1, 0.36, 1);
    }

    html.em-preloader-active #em-preloader {
      display: flex;
    }

    html.em-preloader-active::-webkit-scrollbar-track {
      background: rgb(var(--c-surface-dim));
    }

    html.em-preloader-active::-webkit-scrollbar-thumb {
      background: transparent;
    }

    #em-preloader.is-exiting {
      display: flex;
      opacity: 0;
      pointer-events: none;
    }

    #em-preloader.is-exiting .em-preloader-core {
      opacity: 0;
      transform: translate3d(0, 0, 0) scale(0.96);
    }

    .em-liquid-rise {
      transform: translate3d(0, 142px, 0);
      animation: emLiquidRise 2.85s cubic-bezier(0.42, 0, 0.28, 1) forwards;
    }

    .em-wave-back {
      transform: translate3d(-160px, 0, 0);
      animation: emWaveSlideRight 3.2s linear infinite;
    }

    .em-wave-front {
      transform: translate3d(0, 0, 0);
      animation: emWaveSlideLeft 1.65s linear infinite;
    }

    @keyframes emLiquidRise {
      0% { transform: translate3d(0, 142px, 0); }
      100% { transform: translate3d(0, -38px, 0); }
    }

    @keyframes emWaveSlideLeft {
      0% { transform: translate3d(0, 0, 0); }
      100% { transform: translate3d(-160px, 0, 0); }
    }

    @keyframes emWaveSlideRight {
      0% { transform: translate3d(-160px, 0, 0); }
      100% { transform: translate3d(0, 0, 0); }
    }

    /* Super-Smooth Lightweight Section Reveal (GPU compositor-only) */
    html.em-smooth-wheel {
      scroll-behavior: auto !important;
    }

    [data-reveal]:not(.is-revealed) {
      opacity: 0;
      transform: translate3d(0, 30px, 0) scale(0.985);
    }

    [data-reveal] {
      transition:
        opacity 0.9s cubic-bezier(0.16, 1, 0.3, 1),
        transform 1.05s cubic-bezier(0.16, 1, 0.3, 1);
    }

    [data-reveal].is-revealed {
      opacity: 1;
      transform: translate3d(0, 0, 0) scale(1);
    }

    html.em-low-power [data-reveal]:not(.is-revealed) {
      transform: translate3d(0, 14px, 0);
    }

    html.em-low-power [data-reveal] {
      transition:
        opacity 0.52s cubic-bezier(0.22, 1, 0.36, 1),
        transform 0.58s cubic-bezier(0.22, 1, 0.36, 1);
    }

    html.em-low-power .glass-panel,
    html.em-low-power .glass-card {
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
    }

    [data-reveal].is-revealed.tilt-card {
      transition:
        transform 0.26s cubic-bezier(0.22, 1, 0.36, 1),
        border-color 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        background-color 0.25s ease;
      transition-delay: 0ms !important;
    }

    /* Floating navbar */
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
    html.menu-open,
    body.menu-open {
      overflow: hidden;
    }

    html.menu-open body {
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
      .bg-grid-animate::before,
      .em-liquid-rise,
      .em-wave-back,
      .em-wave-front { animation: none; }
      #em-preloader { display: none !important; }
      [data-reveal] { opacity: 1; transform: none; transition: none; }
      .tilt-card, #main-nav, #mobile-menu-overlay, #mobile-menu-content { transition: none; }
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: var(--scrollbar-track); }
    ::-webkit-scrollbar-thumb { background: var(--scrollbar-thumb); border-radius: 99px; }

    @media print {
      :root, html.dark {
        --c-surface-dim: 255 255 255;
        --c-surface: 255 255 255;
        --c-surface-container-lowest: 255 255 255;
        --c-surface-container-low: 255 255 255;
        --c-surface-container: 248 250 252;
        --c-surface-container-high: 241 245 249;
        --c-surface-container-highest: 226 232 240;
        --c-primary: 17 24 39;
        --c-on-primary: 255 255 255;
        --c-on-surface: 17 24 39;
        --c-on-surface-variant: 55 65 81;
        --c-outline: 100 116 139;
        --c-outline-variant: 203 213 225;
        --c-metallic-start: 200 30 48;
        --glass-bg: #ffffff;
        --glass-card-bg: #ffffff;
        --glass-border: #cbd5e1;
        --glass-shadow: none;
      }
      #main-nav, #mobile-menu-overlay, #em-preloader, footer, .mouse-glow, .bg-grid-animate, .no-print {
        display: none !important;
      }
      body {
        background: #ffffff !important;
        color: #111827 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
      [data-reveal], [data-reveal]:not(.is-revealed) {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
      .tilt-card, .glass-card, .glass-panel {
        transform: none !important;
        transform-style: flat !important;
        transition: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        box-shadow: none !important;
        background: #ffffff !important;
        border-color: #cbd5e1 !important;
      }
      .tilt-card::before {
        display: none !important;
      }
    }
  </style>
  @stack('styles')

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
  <!-- First-Visit Liquid Circle Preloader -->
  <div id="em-preloader" class="fixed inset-0 z-[300] flex-col items-center justify-center bg-surface-dim select-none" aria-hidden="true">
    <div class="em-preloader-core relative flex flex-col items-center">
      <div class="relative w-20 h-20 sm:w-24 sm:h-24">
        <div class="absolute -inset-3 rounded-full bg-metallic-start/12 blur-xl pointer-events-none"></div>
        <svg viewBox="0 0 160 160" class="relative w-full h-full drop-shadow-xl" aria-hidden="true">
          <defs>
            <clipPath id="emPreloaderCircleClip">
              <circle cx="80" cy="80" r="69"></circle>
            </clipPath>
            <linearGradient id="emWaveFrontGrad" x1="0%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" stop-color="#e23644" stop-opacity="0.96"></stop>
              <stop offset="42%" stop-color="#b91c2e" stop-opacity="0.98"></stop>
              <stop offset="100%" stop-color="#6f0015" stop-opacity="1"></stop>
            </linearGradient>
            <linearGradient id="emWaveBackGrad" x1="0%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" stop-color="#fda4af" stop-opacity="0.72"></stop>
              <stop offset="38%" stop-color="#fb7185" stop-opacity="0.58"></stop>
              <stop offset="100%" stop-color="#be123c" stop-opacity="0.48"></stop>
            </linearGradient>
          </defs>

          <!-- Circular Vessel Background -->
          <circle cx="80" cy="80" r="71" class="fill-surface-container-low stroke-outline-variant/65" stroke-width="1.5"></circle>

          <!-- Liquid Fill with 2 Waves at Different Speeds -->
          <g clip-path="url(#emPreloaderCircleClip)">
            <g class="em-liquid-rise">
              <path class="em-wave-back" fill="url(#emWaveBackGrad)" stroke="rgba(255,228,230,0.52)" stroke-width="1.2"
                    d="M 0 20 Q 40 -12 80 20 T 160 20 T 240 20 T 320 20 L 320 230 L 0 230 Z"></path>
              <path class="em-wave-front" fill="url(#emWaveFrontGrad)" stroke="rgba(255,255,255,0.28)" stroke-width="1"
                    d="M 0 30 Q 40 60 80 30 T 160 30 T 240 30 T 320 30 L 320 230 L 0 230 Z"></path>
            </g>
          </g>

          <!-- Subtle Inner Glass Rim & Outer Ring -->
          <circle cx="80" cy="80" r="69.5" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="1"></circle>
          <path d="M 38 35 A 60 60 0 0 1 92 22" fill="none" stroke="rgba(255,255,255,0.34)" stroke-width="2" stroke-linecap="round"></path>

          <!-- Minimalist Elegance Monogram Center -->
          <g transform="translate(60, 60)" opacity="0.96">
            <polygon points="12.5,3 27.5,3 37,12.5 37,27.5 27.5,37 12.5,37 3,27.5 3,12.5"
                     fill="rgba(19, 19, 22, 0.42)" stroke="rgba(255,255,255,0.72)" stroke-width="1.25"></polygon>
            <path d="M14 13.5H26.5M14 20H23.5M14 26.5H26.5M14 13.5V26.5"
                  stroke="#ffffff" stroke-width="2.1" stroke-linecap="square"></path>
            <rect x="25.4" y="18.7" width="2.6" height="2.6" transform="rotate(45 26.7 20)" fill="#ffffff"></rect>
          </g>
        </svg>
      </div>

      <div class="mt-4 flex flex-col items-center">
        <span class="font-headline text-[11px] sm:text-xs font-bold uppercase tracking-[0.28em] text-primary">
          Elegance <span class="text-metallic-start">Motors</span>
        </span>
      </div>
    </div>
  </div>

  <div class="mouse-glow" id="mouse-glow" aria-hidden="true"></div>
  <div class="fixed inset-0 bg-grid-animate pointer-events-none z-0" aria-hidden="true"></div>

  @include('components.navbar')

  <div class="flex-1">
    @yield('content')
  </div>

  @include('components.footer')

  <script>
    (function () {
      // Theme toggle
      function applyTheme(theme) {
        var isDark = theme === "dark";
        document.documentElement.classList.toggle("dark", isDark);
        document.documentElement.dataset.theme = theme;
        document.querySelectorAll("[data-theme-toggle]").forEach(function (btn) {
          btn.setAttribute("aria-pressed", isDark ? "true" : "false");
          btn.setAttribute("title", isDark ? "Beralih ke Mode Terang" : "Beralih ke Mode Gelap");
          var label = btn.querySelector("[data-theme-label]");
          if (label) {
            label.textContent = isDark ? "Mode Terang" : "Mode Gelap";
          }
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
      var isLowPower = document.documentElement.classList.contains("em-low-power");

      // First-Visit Liquid Preloader Controller
      var preloaderEl = document.getElementById("em-preloader");
      var preloaderActive = document.documentElement.classList.contains("em-preloader-active") && !!preloaderEl;

      function startSectionReveals() {
        var revealEls = document.querySelectorAll("[data-reveal]");
        if (revealEls.length === 0) return;

        if (prefersReducedMotion || !("IntersectionObserver" in window)) {
          revealEls.forEach(function (el) { el.classList.add("is-revealed"); });
          return;
        }

        var clearMs = isLowPower ? 680 : 1150;
        var revealObserver = new IntersectionObserver(function (entries, obs) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              var target = entry.target;
              var delay = parseInt(target.getAttribute("data-reveal-delay") || "0", 10);
              if (isLowPower && delay > 120) delay = 80;
              target.style.willChange = "opacity, transform";
              if (delay > 0) {
                target.style.transitionDelay = delay + "ms";
              }
              requestAnimationFrame(function () {
                target.classList.add("is-revealed");
              });
              setTimeout(function () {
                target.style.transitionDelay = "";
                target.style.willChange = "";
              }, delay + clearMs);
              obs.unobserve(target);
            }
          });
        }, { threshold: 0.06, rootMargin: "0px 0px -36px 0px" });

        revealEls.forEach(function (el) { revealObserver.observe(el); });
      }

      if (preloaderActive) {
        try { sessionStorage.setItem("elegance_preloader_seen", "1"); } catch (e) {}

        var dismissed = false;

        function preventPreloaderScroll(e) {
          e.preventDefault();
        }

        function preventPreloaderKeys(e) {
          if (
            e.key === "ArrowDown" ||
            e.key === "ArrowUp" ||
            e.key === "PageDown" ||
            e.key === "PageUp" ||
            e.key === "Home" ||
            e.key === "End" ||
            e.key === " "
          ) {
            e.preventDefault();
          }
        }

        window.addEventListener("wheel", preventPreloaderScroll, { passive: false });
        window.addEventListener("touchmove", preventPreloaderScroll, { passive: false });
        window.addEventListener("keydown", preventPreloaderKeys, { passive: false });

        function dismissPreloader() {
          if (dismissed) return;
          dismissed = true;
          window.removeEventListener("wheel", preventPreloaderScroll);
          window.removeEventListener("touchmove", preventPreloaderScroll);
          window.removeEventListener("keydown", preventPreloaderKeys);
          preloaderEl.classList.add("is-exiting");
          document.documentElement.classList.remove("em-preloader-active");
          startSectionReveals();
          setTimeout(function () {
            if (preloaderEl) preloaderEl.style.display = "none";
          }, 560);
        }

        var minDone = false;
        var pageLoaded = document.readyState === "complete";
        setTimeout(function () {
          minDone = true;
          if (pageLoaded) dismissPreloader();
        }, 2950);

        if (!pageLoaded) {
          window.addEventListener("load", function () {
            pageLoaded = true;
            if (minDone) dismissPreloader();
          }, { once: true });
        }

        // Batas maksimal agar tidak pernah menunggu terlalu lama bila jaringan lambat
        setTimeout(dismissPreloader, 3700);
      } else {
        startSectionReveals();
      }

      // Aesthetic Weighted Smooth Scroll (khusus desktop pointer halus & perangkat non-low-power)
      if (isFinePointer && !prefersReducedMotion && !isLowPower) {
        document.documentElement.classList.add("em-smooth-wheel");
        var smoothCurrentY = window.scrollY;
        var smoothTargetY = window.scrollY;
        var smoothRafId = null;
        var smoothLastTime = 0;

        function getMaxScrollY() {
          return Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
        }

        function isInsideScrollableChild(el, deltaY) {
          var node = el;
          while (node && node !== document.body && node !== document.documentElement) {
            if (node.tagName === "TEXTAREA" || node.tagName === "SELECT") return true;
            var style = window.getComputedStyle(node);
            var overflowY = style.overflowY;
            if ((overflowY === "auto" || overflowY === "scroll") && node.scrollHeight > node.clientHeight + 2) {
              var atTop = node.scrollTop <= 0 && deltaY < 0;
              var atBottom = node.scrollTop + node.clientHeight >= node.scrollHeight - 1 && deltaY > 0;
              if (!atTop && !atBottom) return true;
            }
            node = node.parentElement;
          }
          return false;
        }

        function smoothStep(now) {
          if (!smoothLastTime) smoothLastTime = now;
          var dt = Math.min(0.05, Math.max(0.001, (now - smoothLastTime) / 1000));
          smoothLastTime = now;

          // Redaman eksponensial agak berbobot & konsisten di 60Hz/120Hz/144Hz
          var alpha = 1 - Math.exp(-6.2 * dt);
          smoothCurrentY += (smoothTargetY - smoothCurrentY) * alpha;

          if (Math.abs(smoothTargetY - smoothCurrentY) < 0.35) {
            smoothCurrentY = smoothTargetY;
            window.scrollTo(0, smoothCurrentY);
            smoothRafId = null;
            smoothLastTime = 0;
            return;
          }

          window.scrollTo(0, smoothCurrentY);
          smoothRafId = requestAnimationFrame(smoothStep);
        }

        window.addEventListener("wheel", function (e) {
          if (e.ctrlKey || e.defaultPrevented) return;
          if (document.documentElement.classList.contains("em-preloader-active")) return;
          if (document.body.classList.contains("menu-open") || document.body.style.overflow === "hidden") return;
          if (isInsideScrollableChild(e.target, e.deltaY)) return;

          e.preventDefault();

          var rawDelta = e.deltaY;
          if (e.deltaMode === 1) rawDelta *= 32;
          else if (e.deltaMode === 2) rawDelta *= window.innerHeight * 0.85;

          // Skala lembut agar terasa berbobot & super halus
          var clampedDelta = Math.max(-240, Math.min(240, rawDelta * 0.92));

          if (!smoothRafId) {
            smoothCurrentY = window.scrollY;
            smoothTargetY = window.scrollY;
          }

          smoothTargetY = Math.max(0, Math.min(getMaxScrollY(), smoothTargetY + clampedDelta));

          if (!smoothRafId) {
            smoothLastTime = 0;
            smoothRafId = requestAnimationFrame(smoothStep);
          }
        }, { passive: false });

        // Sinkronkan bila pengguna memakai scrollbar, keyboard, atau klik tautan anchor
        window.addEventListener("scroll", function () {
          if (!smoothRafId) {
            smoothCurrentY = window.scrollY;
            smoothTargetY = window.scrollY;
          }
        }, { passive: true });

        window.addEventListener("keydown", function (e) {
          if (["ArrowUp", "ArrowDown", "PageUp", "PageDown", "Home", "End", " "].indexOf(e.key) !== -1) {
            if (smoothRafId) {
              cancelAnimationFrame(smoothRafId);
              smoothRafId = null;
              smoothLastTime = 0;
            }
          }
        }, { passive: true });

        window.addEventListener("mousedown", function () {
          if (smoothRafId) {
            cancelAnimationFrame(smoothRafId);
            smoothRafId = null;
            smoothLastTime = 0;
          }
        }, { passive: true });
      }

      // Card tilt & cursor glow
      var pointerClientX = 0;
      var pointerClientY = 0;
      var hasActivePointer = false;
      var hoveredTiltCard = null;

      function resetTiltCard(card) {
        if (!card) return;
        card.classList.remove("is-tilting");
        card.style.transform = "";
      }

      function syncTiltCardAtPoint(card, clientX, clientY) {
        if (!card) return;
        var rect = card.getBoundingClientRect();
        if (rect.width <= 0 || rect.height <= 0) return;

        var x = clientX - rect.left;
        var y = clientY - rect.top;
        card.style.setProperty("--card-mouse-x", x.toFixed(1) + "px");
        card.style.setProperty("--card-mouse-y", y.toFixed(1) + "px");

        var normX = Math.max(-0.5, Math.min(0.5, (x / rect.width) - 0.5));
        var normY = Math.max(-0.5, Math.min(0.5, (y / rect.height) - 0.5));
        var rotateX = (normY * 4.2).toFixed(2);
        var rotateY = (-normX * 4.2).toFixed(2);

        card.classList.add("is-tilting");
        card.style.transform =
          "perspective(1100px) rotateX(" + rotateX + "deg) rotateY(" + rotateY + "deg) translate3d(0, -2px, 0) scale3d(1.01, 1.01, 1.01)";
      }

      function syncHoveredCardFromViewportPoint() {
        if (!hasActivePointer) return;
        var el = document.elementFromPoint(pointerClientX, pointerClientY);
        var nextCard = (el && el.closest) ? el.closest(".tilt-card") : null;

        if (hoveredTiltCard && hoveredTiltCard !== nextCard) {
          resetTiltCard(hoveredTiltCard);
        }
        hoveredTiltCard = nextCard;
        if (hoveredTiltCard) {
          syncTiltCardAtPoint(hoveredTiltCard, pointerClientX, pointerClientY);
        }
      }

      if (isFinePointer && !prefersReducedMotion) {
        var mouseGlow = document.getElementById("mouse-glow");
        var pointerScheduled = false;

        document.addEventListener("pointermove", function (e) {
          if (e.pointerType && e.pointerType !== "mouse" && e.pointerType !== "pen") return;
          pointerClientX = e.clientX;
          pointerClientY = e.clientY;
          hasActivePointer = true;

          if (mouseGlow && !mouseGlow.classList.contains("is-active")) {
            mouseGlow.classList.add("is-active");
          }

          var directCard = (e.target && e.target.closest) ? e.target.closest(".tilt-card") : null;
          if (hoveredTiltCard && hoveredTiltCard !== directCard) {
            resetTiltCard(hoveredTiltCard);
          }
          hoveredTiltCard = directCard;

          if (!pointerScheduled) {
            pointerScheduled = true;
            requestAnimationFrame(function () {
              document.documentElement.style.setProperty("--mouse-x", pointerClientX + "px");
              document.documentElement.style.setProperty("--mouse-y", pointerClientY + "px");
              if (hoveredTiltCard && hasActivePointer) {
                syncTiltCardAtPoint(hoveredTiltCard, pointerClientX, pointerClientY);
              }
              pointerScheduled = false;
            });
          }
        }, { passive: true });

        document.documentElement.addEventListener("pointerleave", function () {
          hasActivePointer = false;
          if (hoveredTiltCard) {
            resetTiltCard(hoveredTiltCard);
            hoveredTiltCard = null;
          }
          if (mouseGlow) {
            mouseGlow.classList.remove("is-active");
          }
        }, { passive: true });

        window.addEventListener("blur", function () {
          hasActivePointer = false;
          if (hoveredTiltCard) {
            resetTiltCard(hoveredTiltCard);
            hoveredTiltCard = null;
          }
        }, { passive: true });
      }

      // Navbar scroll state & mobile drawer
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
      window.addEventListener("resize", function () {
        setScrollbarWidthVar();
        if (isFinePointer && !prefersReducedMotion && hasActivePointer) {
          syncHoveredCardFromViewportPoint();
        }
      }, { passive: true });

      var isTicking = false;
      function onScrollFrame() {
        if (mainNav) {
          mainNav.classList.toggle("nav-floating", window.scrollY > SCROLL_THRESHOLD);
        }
        if (isFinePointer && !prefersReducedMotion && hasActivePointer) {
          syncHoveredCardFromViewportPoint();
        }
        isTicking = false;
      }

      window.addEventListener("scroll", function () {
        if (!isTicking) {
          requestAnimationFrame(onScrollFrame);
          isTicking = true;
        }
      }, { passive: true });
      onScrollFrame();

      function openMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.add("active");
        mobileMenu.setAttribute("aria-hidden", "false");
        document.documentElement.classList.add("menu-open");
        document.body.classList.add("menu-open");
        if (hamburgerBtn) hamburgerBtn.setAttribute("aria-expanded", "true");
      }

      function closeMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.remove("active");
        mobileMenu.setAttribute("aria-hidden", "true");
        document.documentElement.classList.remove("menu-open");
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
