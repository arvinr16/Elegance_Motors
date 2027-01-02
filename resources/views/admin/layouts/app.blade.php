<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Admin') — Elegance MOTORS</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />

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

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-dim": "rgb(var(--c-surface-dim) / <alpha-value>)",
                        "surface-container-low": "rgb(var(--c-surface-container-low) / <alpha-value>)",
                        "surface-container-mid": "rgb(var(--c-surface-container-mid) / <alpha-value>)",
                        "surface-mid": "rgb(var(--c-surface-container-mid) / <alpha-value>)",
                        "surface-container-high": "rgb(var(--c-surface-container-high) / <alpha-value>)",
                        "surface-high": "rgb(var(--c-surface-container-high) / <alpha-value>)",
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
            --c-surface-dim: 245 246 249;
            --c-surface-container-low: 255 255 255;
            --c-surface-container-mid: 241 243 247;
            --c-surface-container-high: 235 237 242;
            --c-surface-container-highest: 224 227 235;
            --c-on-surface: 20 20 24;
            --c-on-surface-variant: 82 82 91;
            --c-outline: 113 113 122;
            --c-outline-variant: 212 215 224;
            --c-primary: 20 20 24;
            --c-metallic-start: 220 38 56;
            --c-metallic-end: 146 0 28;

            --card-bg: rgba(255, 255, 255, 0.92);
            --card-border: rgba(15, 23, 42, 0.08);
            --card-shadow: 0 6px 24px rgba(15, 23, 42, 0.045);
            --card-hover-shadow: 0 10px 28px rgba(220, 38, 56, 0.08);
            --table-border: rgba(15, 23, 42, 0.07);
            --table-row-hover: rgba(15, 23, 42, 0.025);
            --btn-ghost-border: #cbd0dc;
            --btn-ghost-text: #52525b;
            --btn-ghost-hover-bg: rgba(15, 23, 42, 0.05);
            --btn-ghost-hover-text: #141418;
            --btn-edit-bg: rgba(15, 23, 42, 0.06);
            --btn-edit-text: #27272a;
            --btn-edit-hover-bg: rgba(15, 23, 42, 0.12);
            --btn-edit-hover-text: #09090b;
            --btn-danger-bg: rgba(220, 38, 56, 0.1);
            --btn-danger-text: #dc2638;
            --btn-danger-hover-bg: rgba(220, 38, 56, 0.18);
            --input-bg: #ffffff;
            --input-focus-bg: #ffffff;
            --input-border: #d4d6de;
            --input-text: #141418;
            --input-placeholder: #9ca3af;
            --label-text: #52525b;
            --sidebar-hover-bg: rgba(15, 23, 42, 0.045);
            --sidebar-active-bg: rgba(220, 38, 56, 0.1);
            --page-item-bg: rgba(15, 23, 42, 0.05);
            --page-item-text: #3f3f46;
            --scrollbar-track: #eef0f4;
            --scrollbar-thumb: #cbd0dc;
        }

        html.dark {
            --c-surface-dim: 19 19 22;
            --c-surface-container-low: 27 27 30;
            --c-surface-container-mid: 31 31 34;
            --c-surface-container-high: 42 42 45;
            --c-surface-container-highest: 53 52 56;
            --c-on-surface: 228 225 230;
            --c-on-surface-variant: 198 198 202;
            --c-outline: 144 145 148;
            --c-outline-variant: 70 70 74;
            --c-primary: 228 226 227;
            --c-metallic-start: 226 54 68;
            --c-metallic-end: 146 0 28;

            --card-bg: rgba(255, 255, 255, 0.03);
            --card-border: rgba(255, 255, 255, 0.08);
            --card-shadow: none;
            --card-hover-shadow: 0 6px 24px rgba(226, 54, 68, 0.09);
            --table-border: rgba(255, 255, 255, 0.06);
            --table-row-hover: rgba(255, 255, 255, 0.025);
            --btn-ghost-border: #46464a;
            --btn-ghost-text: #c6c6ca;
            --btn-ghost-hover-bg: rgba(255, 255, 255, 0.05);
            --btn-ghost-hover-text: #e4e1e6;
            --btn-edit-bg: rgba(255, 255, 255, 0.06);
            --btn-edit-text: #d4d4d8;
            --btn-edit-hover-bg: rgba(255, 255, 255, 0.12);
            --btn-edit-hover-text: #ffffff;
            --btn-danger-bg: rgba(226, 54, 68, 0.12);
            --btn-danger-text: #f87171;
            --btn-danger-hover-bg: rgba(226, 54, 68, 0.24);
            --input-bg: #1b1b1e;
            --input-focus-bg: #141417;
            --input-border: #3f3f46;
            --input-text: #e4e1e6;
            --input-placeholder: #71717a;
            --label-text: #a1a1aa;
            --sidebar-hover-bg: rgba(255, 255, 255, 0.05);
            --sidebar-active-bg: rgba(226, 54, 68, 0.12);
            --page-item-bg: rgba(255, 255, 255, 0.05);
            --page-item-text: #c6c6ca;
            --scrollbar-track: #131316;
            --scrollbar-thumb: #2a2a2d;
        }

        body {
            background-color: rgb(var(--c-surface-dim));
            color: rgb(var(--c-on-surface));
            font-family: 'Hanken Grotesk', sans-serif;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        @keyframes adminFadeIn {
            from { opacity: 0; transform: translate3d(0, 8px, 0); }
            to { opacity: 1; transform: none; }
        }

        .animate-fade-in {
            animation: adminFadeIn 0.35s cubic-bezier(0.22, 1, 0.36, 1) backwards;
        }

        .theme-icon-sun { display: none; }
        .theme-icon-moon { display: inline-flex; }
        html.dark .theme-icon-sun { display: inline-flex; }
        html.dark .theme-icon-moon { display: none; }

        /* Cards & Glassmorphism */
        .glass-panel,
        .admin-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
        }

        .admin-card:hover {
            border-color: rgba(220, 38, 56, 0.28);
            box-shadow: var(--card-hover-shadow);
        }

        @media (max-width: 767px) {
            .admin-card, .glass-panel {
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
            }
        }

        /* Buttons */
        .btn-metallic {
            background: linear-gradient(135deg, #e23644 0%, #92001c 100%);
            color: #ffffff;
            border-radius: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            box-shadow: 0 4px 15px rgba(226, 54, 68, 0.28);
        }

        .btn-metallic:hover {
            box-shadow: 0 8px 25px rgba(226, 54, 68, 0.45);
            transform: translateY(-1px);
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid var(--btn-ghost-border);
            color: var(--btn-ghost-text);
            border-radius: 8px;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .btn-ghost:hover {
            background: var(--btn-ghost-hover-bg);
            color: var(--btn-ghost-hover-text);
        }

        .btn-edit {
            background: var(--btn-edit-bg);
            color: var(--btn-edit-text);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            transition: background-color 0.2s ease, color 0.2s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-edit:hover {
            background: var(--btn-edit-hover-bg);
            color: var(--btn-edit-hover-text);
        }

        .btn-danger {
            background: var(--btn-danger-bg);
            color: var(--btn-danger-text);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            transition: background-color 0.2s ease, color 0.2s ease;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-danger:hover {
            background: var(--btn-danger-hover-bg);
        }

        /* Status badges */
        .badge-available {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.28);
            white-space: nowrap;
        }
        html.dark .badge-available { color: #34d399; }

        .badge-sold {
            background: rgba(220, 38, 56, 0.1);
            color: #dc2638;
            border: 1px solid rgba(220, 38, 56, 0.25);
            white-space: nowrap;
        }
        html.dark .badge-sold { color: #f87171; }

        .badge-read {
            background: var(--page-item-bg);
            color: rgb(var(--c-outline));
            white-space: nowrap;
        }

        .badge-unread {
            background: rgba(220, 38, 56, 0.1);
            color: #dc2638;
            border: 1px solid rgba(220, 38, 56, 0.25);
            white-space: nowrap;
        }
        html.dark .badge-unread { color: #f87171; }

        /* Table */
        .admin-table {
            border-collapse: collapse;
        }

        .admin-table th {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: rgb(var(--c-outline));
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--table-border);
            white-space: nowrap;
        }

        .admin-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--table-border);
            font-size: 14px;
            vertical-align: middle;
        }

        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }

        .admin-table tbody tr:hover {
            background: var(--table-row-hover);
        }

        /* Form Elements */
        .admin-label {
            display: block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--label-text);
            margin-bottom: 6px;
        }

        .admin-input,
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        input[type="tel"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            background-color: var(--input-bg) !important;
            border: 1px solid var(--input-border) !important;
            border-radius: 8px;
            color: var(--input-text) !important;
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .admin-input:focus,
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="tel"]:focus,
        input[type="url"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            background-color: var(--input-focus-bg) !important;
            border-color: #e23644 !important;
            box-shadow: 0 0 0 3px rgba(226, 54, 68, 0.16) !important;
        }

        .admin-input::placeholder,
        input::placeholder,
        textarea::placeholder {
            color: var(--input-placeholder) !important;
        }

        select option {
            background-color: var(--input-bg);
            color: var(--input-text);
        }

        textarea.admin-input,
        textarea {
            min-height: 120px;
        }

        .text-metallic-start {
            color: rgb(var(--c-metallic-start)) !important;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            overflow-x: auto;
        }

        .pagination nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 4px;
        }

        .pagination span,
        .pagination a {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-family: 'JetBrains Mono', monospace;
            background: var(--page-item-bg);
            color: var(--page-item-text);
            border: 1px solid transparent;
            text-decoration: none;
        }

        .pagination span[aria-current="page"] {
            background: linear-gradient(135deg, #e23644 0%, #92001c 100%);
            color: white;
        }

        .pagination a:hover {
            background: var(--btn-edit-hover-bg);
        }

        /* Sidebar */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease;
            margin-bottom: 4px;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover-bg);
            color: rgb(var(--c-primary));
        }

        .sidebar-link.active {
            background: var(--sidebar-active-bg);
            color: rgb(var(--c-metallic-start));
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--scrollbar-track); }
        ::-webkit-scrollbar-thumb { background: var(--scrollbar-thumb); border-radius: 99px; }

        @media (prefers-reduced-motion: reduce) {
            .animate-fade-in { animation: none; }
        }
    </style>
    @stack('styles')
</head>

<body class="min-h-screen bg-surface-dim">
    @php
        $unreadMessagesCount = $unreadMessages ?? \Illuminate\Support\Facades\Cache::remember(
            'admin_unread_messages_count',
            300,
            fn () => \App\Models\Message::where('is_read', false)->count()
        );
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop"
        class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"
        aria-hidden="true"></div>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside id="adminSidebar"
            class="w-64 bg-surface-container-low border-r border-outline-variant/40 flex flex-col fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out shadow-sm lg:shadow-none">
            <div class="h-16 px-5 border-b border-outline-variant/40 flex items-center justify-between shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="text-primary" aria-label="Elegance Admin">
                    <x-brand-logo subtitle="ADMIN" />
                </a>
                <button type="button" id="closeSidebarBtn" aria-label="Tutup menu admin"
                    class="lg:hidden p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-[22px] block">close</span>
                </button>
            </div>

            <nav id="adminSidebarNav" class="flex-1 p-4 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                <div class="mt-6 mb-2 px-3">
                    <div class="font-mono text-[10px] text-outline uppercase tracking-widest">Katalog</div>
                </div>

                <a href="{{ route('admin.brands.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.brands.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">branding_watermark</span>
                    <span class="font-medium text-sm">Merek</span>
                </a>

                <a href="{{ route('admin.cars.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.cars.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">directions_car</span>
                    <span class="font-medium text-sm">Mobil</span>
                </a>

                <div class="mt-6 mb-2 px-3">
                    <div class="font-mono text-[10px] text-outline uppercase tracking-widest">Konten</div>
                </div>

                <a href="{{ route('admin.categories.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">category</span>
                    <span class="font-medium text-sm">Kategori</span>
                </a>

                <a href="{{ route('admin.articles.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.articles.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">article</span>
                    <span class="font-medium text-sm">Artikel</span>
                </a>

                <a href="{{ route('admin.pages.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.pages.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">description</span>
                    <span class="font-medium text-sm">Halaman</span>
                </a>

                <div class="mt-6 mb-2 px-3">
                    <div class="font-mono text-[10px] text-outline uppercase tracking-widest">CRM</div>
                </div>

                <a href="{{ route('admin.messages.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">mail</span>
                    <span class="font-medium text-sm">Pesan</span>
                    @if($unreadMessagesCount > 0)
                    <span class="ml-auto bg-metallic-start text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                        {{ $unreadMessagesCount }}
                    </span>
                    @endif
                </a>

                <div class="mt-6 mb-2 px-3">
                    <div class="font-mono text-[10px] text-outline uppercase tracking-widest">Sistem Pakar (CF)</div>
                </div>

                <a href="{{ route('admin.es.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('admin.es.dashboard') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">psychology</span>
                    <span class="font-medium text-sm">Ringkasan ES</span>
                </a>

                <a href="{{ route('admin.es.car-types.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.es.car-types.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">commute</span>
                    <span class="font-medium text-sm">Segmen Tipe Mobil</span>
                </a>

                <a href="{{ route('admin.es.facts.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.es.facts.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">quiz</span>
                    <span class="font-medium text-sm">Fakta &amp; Pertanyaan</span>
                </a>

                <a href="{{ route('admin.es.rules.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.es.rules.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">account_tree</span>
                    <span class="font-medium text-sm">Aturan &amp; CF Pakar</span>
                </a>

                <a href="{{ route('admin.es.consultations.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.es.consultations.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">history</span>
                    <span class="font-medium text-sm">Riwayat Konsultasi</span>
                </a>

                <div class="mt-6 mb-2 px-3">
                    <div class="font-mono text-[10px] text-outline uppercase tracking-widest">SPK Asuransi (TOPSIS)</div>
                </div>

                <a href="{{ route('dss.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('dss.dashboard') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">analytics</span>
                    <span class="font-medium text-sm">Ringkasan SPK</span>
                </a>

                <a href="{{ route('dss.master.index') }}"
                    class="sidebar-link {{ request()->routeIs('dss.master.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">domain</span>
                    <span class="font-medium text-sm">Master Asuransi</span>
                </a>

                <a href="{{ route('dss.custom') }}"
                    class="sidebar-link {{ request()->routeIs('dss.custom', 'dss.topsis', 'dss.simulation', 'dss.criteria.*', 'dss.alternatives.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px] shrink-0">tune</span>
                    <span class="font-medium text-sm leading-snug">Kustom Sistem Pendukung Keputusan</span>
                </a>

                <a href="{{ route('dss.reports.index') }}"
                    class="sidebar-link {{ request()->routeIs('dss.reports.*') ? 'active' : 'text-on-surface-var' }}">
                    <span class="material-symbols-outlined text-[20px]">assignment</span>
                    <span class="font-medium text-sm">Laporan &amp; Snapshot</span>
                </a>
            </nav>
            <script>
                (function () {
                    try {
                        var nav = document.getElementById('adminSidebarNav');
                        var savedTop = sessionStorage.getItem('em_admin_sidebar_scroll');
                        if (nav && savedTop !== null) {
                            nav.scrollTop = parseInt(savedTop, 10) || 0;
                        }
                    } catch (e) {}
                })();
            </script>

            <!-- User Profile & Logout -->
            <div class="p-4 border-t border-outline-variant/40 shrink-0">
                <div class="flex items-center gap-3 mb-3 px-2">
                    <div class="w-8 h-8 rounded-full bg-metallic-start flex items-center justify-center text-white font-bold text-xs shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-primary truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-outline truncate">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link w-full text-on-surface-var hover:text-primary">
                        <span class="material-symbols-outlined text-[20px]">logout</span>
                        <span class="font-medium text-sm">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0 lg:ml-64 flex flex-col min-h-screen">
            <header class="h-16 border-b border-outline-variant/40 bg-surface-container-low/85 backdrop-blur-md sticky top-0 z-30 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="openSidebarBtn" aria-label="Buka menu admin"
                        class="lg:hidden p-2 -ml-1 rounded-lg text-on-surface-var hover:text-primary hover:bg-surface-container-high transition-colors shrink-0">
                        <span class="material-symbols-outlined text-[24px] block">menu</span>
                    </button>
                    <h1 class="font-display font-semibold text-base sm:text-xl text-primary truncate">
                        @yield('page-title', View::getSection('title', 'Dashboard'))
                    </h1>
                </div>
                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    <button type="button" data-theme-toggle aria-label="Ganti tema tampilan"
                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-lg bg-surface-container-mid border border-outline-variant/50 hover:border-metallic-start/50 text-primary flex items-center justify-center transition-colors">
                        <span class="material-symbols-outlined text-[19px] theme-icon-sun">light_mode</span>
                        <span class="material-symbols-outlined text-[19px] theme-icon-moon">dark_mode</span>
                    </button>

                    <a href="{{ route('home') }}" target="_blank"
                        class="text-xs sm:text-sm text-on-surface-var hover:text-primary bg-surface-container-mid border border-outline-variant/50 hover:border-metallic-start/50 px-3 py-2 rounded-lg transition-colors flex items-center gap-1.5 sm:gap-2">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                        <span class="hidden sm:inline">Lihat Website</span>
                        <span class="sm:hidden">Web</span>
                    </a>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 animate-fade-in">
                <!-- Flash Messages -->
                @if(session('success'))
                <div class="mb-6 p-4 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-green-400 text-sm flex items-center justify-between gap-3 animate-fade-in">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="material-symbols-outlined shrink-0">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="hover:opacity-75 text-xl leading-none shrink-0">&times;</button>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 p-4 rounded-lg bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm flex items-center justify-between gap-3 animate-fade-in">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="material-symbols-outlined shrink-0">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="hover:opacity-75 text-xl leading-none shrink-0">&times;</button>
                </div>
                @endif

                @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm animate-fade-in">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4">
        <div class="admin-card p-6 max-w-md w-full animate-fade-in">
            <h3 class="font-display font-bold text-lg text-primary mb-2">Konfirmasi Hapus</h3>
            <p id="deleteMessage" class="text-sm text-on-surface-var mb-6 leading-relaxed">Yakin ingin menghapus data ini?</p>
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5 sm:gap-3">
                <button type="button" onclick="closeDeleteModal()" class="btn-ghost px-5 py-2.5 rounded-lg text-sm font-medium w-full sm:w-auto">Batal</button>
                <form id="deleteForm" method="POST" class="inline w-full sm:w-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger px-5 py-2.5 rounded-lg text-sm font-bold w-full sm:w-auto">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    @stack('modals')

    <script>
        (function () {
            function applyTheme(theme) {
                var isDark = theme === 'dark';
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.dataset.theme = theme;
                document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                    btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                    btn.setAttribute('title', isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap');
                });
            }

            applyTheme(document.documentElement.classList.contains('dark') ? 'dark' : 'light');

            document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
                    try { localStorage.setItem('elegance-theme', next); } catch (e) {}
                    applyTheme(next);
                });
            });

            window.addEventListener('storage', function (e) {
                if (e.key === 'elegance-theme' && (e.newValue === 'light' || e.newValue === 'dark')) {
                    applyTheme(e.newValue);
                }
            });

            // Mobile Sidebar Drawer & Pertahankan Posisi Scroll Sidebar
            var sidebar = document.getElementById('adminSidebar');
            var sidebarNav = document.getElementById('adminSidebarNav');
            var backdrop = document.getElementById('sidebarBackdrop');
            var openBtn = document.getElementById('openSidebarBtn');
            var closeBtn = document.getElementById('closeSidebarBtn');
            var SIDEBAR_SCROLL_KEY = 'em_admin_sidebar_scroll';

            function saveSidebarScroll() {
                if (!sidebarNav) return;
                try {
                    sessionStorage.setItem(SIDEBAR_SCROLL_KEY, String(sidebarNav.scrollTop));
                } catch (e) {}
            }

            function restoreSidebarScroll() {
                if (!sidebarNav) return;
                try {
                    var saved = sessionStorage.getItem(SIDEBAR_SCROLL_KEY);
                    if (saved !== null) {
                        sidebarNav.scrollTop = parseInt(saved, 10) || 0;
                    } else {
                        var activeLink = sidebarNav.querySelector('.sidebar-link.active');
                        if (activeLink && typeof activeLink.scrollIntoView === 'function') {
                            activeLink.scrollIntoView({ block: 'nearest' });
                        }
                    }
                } catch (e) {}
            }

            if (sidebarNav) {
                restoreSidebarScroll();

                var scrollTicking = false;
                sidebarNav.addEventListener('scroll', function () {
                    if (!scrollTicking) {
                        requestAnimationFrame(function () {
                            saveSidebarScroll();
                            scrollTicking = false;
                        });
                        scrollTicking = true;
                    }
                }, { passive: true });

                sidebarNav.querySelectorAll('a.sidebar-link').forEach(function (link) {
                    link.addEventListener('click', saveSidebarScroll);
                });

                window.addEventListener('beforeunload', saveSidebarScroll);
            }

            function openSidebar() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('opacity-0', 'pointer-events-none');
                backdrop.classList.add('opacity-100');
                document.body.style.overflow = 'hidden';
                restoreSidebarScroll();
            }

            function closeSidebar() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('opacity-0', 'pointer-events-none');
                backdrop.classList.remove('opacity-100');
                document.body.style.overflow = '';
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) {
                    document.body.style.overflow = '';
                    if (backdrop) {
                        backdrop.classList.add('opacity-0', 'pointer-events-none');
                        backdrop.classList.remove('opacity-100');
                    }
                }
            }, { passive: true });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeSidebar();
                    closeDeleteModal();
                }
            });
        })();

        function confirmDelete(url, message) {
            var modal = document.getElementById('deleteModal');
            var form = document.getElementById('deleteForm');
            var msg = document.getElementById('deleteMessage');
            form.action = url;
            msg.textContent = message;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            var modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('deleteModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
