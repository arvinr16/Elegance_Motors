<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Elegance MOTORS') — Login Access</title>

    <!-- Anti-FOUC Theme Initialization -->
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

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Hanken+Grotesk:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <!-- Tailwind CDN (Konsisten dengan Frontend) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-dim": "rgb(var(--c-surface-dim) / <alpha-value>)",
                        "surface-container-low": "rgb(var(--c-surface-container-low) / <alpha-value>)",
                        "surface-container-high": "rgb(var(--c-surface-container-high) / <alpha-value>)",
                        "surface-container-highest": "rgb(var(--c-surface-container-highest) / <alpha-value>)",
                        "on-surface": "rgb(var(--c-on-surface) / <alpha-value>)",
                        "on-surface-var": "rgb(var(--c-on-surface-variant) / <alpha-value>)",
                        "outline": "rgb(var(--c-outline) / <alpha-value>)",
                        "outline-variant": "rgb(var(--c-outline-variant) / <alpha-value>)",
                        "primary": "rgb(var(--c-primary) / <alpha-value>)",
                        "metallic-start": "rgb(var(--c-metallic-start) / <alpha-value>)",
                        "metallic-end": "rgb(var(--c-metallic-end) / <alpha-value>)",
                    },
                    fontFamily: {
                        "display": ["Sora"],
                        "body": ["Hanken Grotesk"],
                        "mono": ["JetBrains Mono"],
                    },
                },
            },
        };
    </script>

    <style>
        :root {
            --c-surface-dim: 246 247 249;
            --c-surface-container-low: 255 255 255;
            --c-surface-container-high: 231 233 239;
            --c-surface-container-highest: 221 224 232;
            --c-on-surface: 20 20 24;
            --c-on-surface-variant: 82 82 91;
            --c-outline: 113 113 122;
            --c-outline-variant: 212 214 222;
            --c-primary: 20 20 24;
            --c-metallic-start: 220 38 56;
            --c-metallic-end: 146 0 28;

            --guest-grid: rgba(15, 23, 42, 0.055);
            --guest-glow: rgba(220, 38, 56, 0.08);
            --guest-glass-bg: rgba(255, 255, 255, 0.88);
            --guest-glass-border: rgba(15, 23, 42, 0.08);
            --guest-glass-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            --input-bg: #ffffff;
            --input-border: #d4d6de;
            --input-text: #141418;
            --label-text: #52525b;
            --muted-text: #52525b;
        }

        html.dark {
            --c-surface-dim: 19 19 22;
            --c-surface-container-low: 27 27 30;
            --c-surface-container-high: 42 42 45;
            --c-surface-container-highest: 53 52 56;
            --c-on-surface: 228 225 230;
            --c-on-surface-variant: 198 198 202;
            --c-outline: 144 145 148;
            --c-outline-variant: 70 70 74;
            --c-primary: 228 226 227;
            --c-metallic-start: 226 54 68;
            --c-metallic-end: 146 0 28;

            --guest-grid: rgba(255, 255, 255, 0.045);
            --guest-glow: rgba(226, 54, 68, 0.11);
            --guest-glass-bg: rgba(255, 255, 255, 0.035);
            --guest-glass-border: rgba(255, 255, 255, 0.08);
            --guest-glass-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            --input-bg: #1b1b1e;
            --input-border: #46464a;
            --input-text: #e4e1e6;
            --label-text: #909194;
            --muted-text: #c6c6ca;
        }

        body {
            background-color: rgb(var(--c-surface-dim));
            color: rgb(var(--c-on-surface));
            font-family: 'Hanken Grotesk', sans-serif;
            -webkit-font-smoothing: antialiased;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .glass-panel {
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            background: var(--guest-glass-bg);
            border: 1px solid var(--guest-glass-border);
            box-shadow: var(--guest-glass-shadow);
        }

        @keyframes guestFadeIn {
            from { opacity: 0; transform: translate3d(0, 14px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }

        .guest-enter {
            animation: guestFadeIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .theme-icon-sun { display: none; }
        .theme-icon-moon { display: inline-flex; }
        html.dark .theme-icon-sun { display: inline-flex; }
        html.dark .theme-icon-moon { display: none; }

        /* Adaptive Breeze Overrides */
        input[type="text"], input[type="email"], input[type="password"], textarea, select {
            background-color: var(--input-bg) !important;
            border-color: var(--input-border) !important;
            color: var(--input-text) !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease !important;
        }
        input[type="checkbox"] {
            background-color: var(--input-bg) !important;
            border-color: var(--input-border) !important;
            color: #dc2638 !important;
            border-radius: 4px !important;
        }
        input:focus, textarea:focus, select:focus {
            border-color: #e23644 !important;
            box-shadow: 0 0 0 2px rgba(226,54,68,0.2) !important;
            outline: none !important;
        }

        label {
            color: var(--label-text) !important;
            font-family: 'JetBrains Mono', monospace !important;
            font-size: 11px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            margin-bottom: 6px !important;
        }

        button[type="submit"], .inline-flex.items-center.px-4.py-2.bg-gray-800 {
            background: linear-gradient(135deg, #e23644 0%, #92001c 100%) !important;
            color: white !important;
            border-radius: 8px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            border: none !important;
            transition: transform 0.25s ease, box-shadow 0.25s ease !important;
            box-shadow: 0 4px 15px rgba(226, 54, 68, 0.3) !important;
        }
        button[type="submit"]:hover {
            box-shadow: 0 8px 25px rgba(226, 54, 68, 0.5) !important;
            transform: translateY(-1px) !important;
        }

        a { color: #dc2638; transition: color 0.2s ease; }
        html.dark a { color: #e23644; }
        a:hover { color: #b91c1c; }
        html.dark a:hover { color: #ff4d5a; }
        .text-sm.text-red-600 { color: #dc2626 !important; }
        html.dark .text-sm.text-red-600 { color: #ff4d5a !important; }
        .text-gray-600, .text-gray-500, .text-gray-700 { color: var(--muted-text) !important; }

        @media (prefers-reduced-motion: reduce) {
            .guest-enter { animation: none; }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-x-hidden py-8 sm:py-12 px-4">
    <!-- Background Grid & Glow -->
    <div class="fixed inset-0 pointer-events-none z-0" aria-hidden="true" style="background-size: 50px 50px; background-image: linear-gradient(to right, var(--guest-grid) 1px, transparent 1px), linear-gradient(to bottom, var(--guest-grid) 1px, transparent 1px); mask-image: radial-gradient(circle at center, black, transparent 80%); -webkit-mask-image: radial-gradient(circle at center, black, transparent 80%);"></div>
    <div class="fixed inset-0 z-0 pointer-events-none" aria-hidden="true" style="background: radial-gradient(560px circle at 50% 45%, var(--guest-glow), transparent 45%);"></div>

    <!-- Theme Toggle -->
    <button type="button" data-theme-toggle aria-label="Ganti tema tampilan"
        class="fixed top-4 right-4 sm:top-6 sm:right-6 z-20 w-10 h-10 rounded-full bg-surface-container-low border border-outline-variant/60 text-primary hover:border-metallic-start/50 flex items-center justify-center shadow-sm transition-colors">
        <span class="material-symbols-outlined text-[20px] theme-icon-sun">light_mode</span>
        <span class="material-symbols-outlined text-[20px] theme-icon-moon">dark_mode</span>
    </button>

    <div class="w-full max-w-md relative z-10 guest-enter">
        <!-- Logo / Brand -->
        <div class="text-center mb-6 sm:mb-8">
            <a href="/" class="font-display text-2xl sm:text-3xl font-bold tracking-tighter !text-primary">
                Elegance <span class="text-metallic-start">MOTORS</span>
            </a>
            <p class="font-mono text-[11px] text-outline tracking-widest uppercase mt-2">Login Portal Access</p>
        </div>

        <!-- Form Container -->
        <div class="glass-panel p-6 sm:p-8 rounded-2xl">
            {{ $slot }}
        </div>

        <!-- Back to Home Link -->
        <div class="mt-6 text-center">
            <a href="/" class="font-mono text-xs !text-outline hover:!text-primary transition-colors inline-flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        (function () {
            function applyTheme(theme) {
                var isDark = theme === "dark";
                document.documentElement.classList.toggle("dark", isDark);
                document.documentElement.dataset.theme = theme;
                document.querySelectorAll("[data-theme-toggle]").forEach(function (btn) {
                    btn.setAttribute("aria-pressed", isDark ? "true" : "false");
                    btn.setAttribute("title", isDark ? "Beralih ke White Mode" : "Beralih ke Dark Mode");
                });
            }

            document.querySelectorAll("[data-theme-toggle]").forEach(function (btn) {
                btn.addEventListener("click", function () {
                    var next = document.documentElement.classList.contains("dark") ? "light" : "dark";
                    try { localStorage.setItem("elegance-theme", next); } catch (e) {}
                    applyTheme(next);
                });
            });

            window.addEventListener("storage", function (e) {
                if (e.key === "elegance-theme" && (e.newValue === "light" || e.newValue === "dark")) {
                    applyTheme(e.newValue);
                }
            });
        })();
    </script>
</body>
</html>
