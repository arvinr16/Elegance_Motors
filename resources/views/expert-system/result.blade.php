@extends('layouts.front')
@section('title', 'Hasil Rekomendasi Mobil ' . $consultation->session_code . ' — Elegance MOTORS')

@push('styles')
<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm 14mm;
        }

        .es-print-root {
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }

        .es-print-header {
            padding-bottom: 12px !important;
            margin-bottom: 16px !important;
            border-bottom: 2px solid #e23644 !important;
        }

        .es-print-hero {
            padding: 16px 20px !important;
            margin-bottom: 18px !important;
            border: 1px solid #cbd5e1 !important;
            border-left: 4px solid #e23644 !important;
            border-radius: 10px !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .es-print-hero-inner {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 16px !important;
        }

        .es-print-score-box {
            padding: 12px 16px !important;
            min-width: 130px !important;
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
        }

        .es-print-section {
            margin-bottom: 18px !important;
        }

        .es-print-section-head {
            margin-bottom: 10px !important;
            break-after: avoid !important;
            page-break-after: avoid !important;
        }

        /* Block layout prevents Chromium CSS-Grid mid-row clipping across A4 pages */
        .es-print-car-grid {
            display: block !important;
        }

        .es-print-car-wrap {
            display: block !important;
            margin-bottom: 10px !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .es-print-car-card {
            display: flex !important;
            flex-direction: row !important;
            align-items: flex-start !important;
            gap: 14px !important;
            padding: 11px 12px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            background: #ffffff !important;
            overflow: visible !important;
            height: auto !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .es-print-car-media {
            width: 150px !important;
            min-width: 150px !important;
            height: 98px !important;
            margin: 0 !important;
            border-radius: 8px !important;
            overflow: hidden !important;
            flex-shrink: 0 !important;
        }

        .es-print-car-media img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            transform: none !important;
        }

        .es-print-car-body {
            padding: 0 !important;
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }

        .es-print-car-desc {
            margin-bottom: 0 !important;
            overflow: visible !important;
        }

        .es-print-alt-card {
            padding: 14px 16px !important;
            margin-bottom: 12px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            overflow: visible !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .es-print-alt-car-grid {
            display: block !important;
        }

        .es-print-alt-car-item {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 12px !important;
            padding: 8px 10px !important;
            margin-bottom: 8px !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            overflow: visible !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .es-print-alt-car-media {
            width: 110px !important;
            min-width: 110px !important;
            height: 72px !important;
            border-radius: 6px !important;
            overflow: hidden !important;
            flex-shrink: 0 !important;
        }

        .es-print-alt-car-body {
            padding: 0 !important;
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }

        .es-print-alt-car-body h4,
        .es-print-alt-car-body div {
            white-space: normal !important;
            overflow: visible !important;
            text-overflow: unset !important;
        }

        .es-print-summary-grid {
            display: block !important;
        }

        .es-print-summary-card {
            padding: 14px 16px !important;
            margin-bottom: 12px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
    }
</style>
@endpush

@section('content')
<main class="es-print-root relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
    {{-- Header & Action Bar (Justify-Between User Title & Action Buttons) --}}
    <div class="es-print-header w-full flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 mb-8 border-b border-outline-variant/30" data-reveal>
        <div class="min-w-0 flex-1">
            <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-1.5">
                Hasil Konsultasi Personal &bull; {{ $consultation->session_code }}
            </span>
            <h1 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary leading-tight">
                Rekomendasi Mobil untuk {{ $consultation->customer_name }}
            </h1>
            <p class="text-xs sm:text-sm text-outline font-label-sm mt-1.5">
                Waktu Konsultasi: {{ $consultation->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
            </p>
        </div>

        <div class="no-print shrink-0 flex flex-wrap items-center gap-2.5 md:justify-end">
            <button type="button" onclick="window.print()" class="px-4 py-2.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary font-label-sm text-xs uppercase font-bold inline-flex items-center gap-1.5 transition-colors whitespace-nowrap">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Cetak</span>
            </button>
            <a href="{{ route('es.history') }}" class="px-4 py-2.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary font-label-sm text-xs uppercase font-bold inline-flex items-center gap-1.5 transition-colors whitespace-nowrap">
                <span class="material-symbols-outlined text-[16px]">history</span>
                <span>Riwayat</span>
            </a>
            <a href="{{ route('es.reset') }}" class="metallic-cta px-5 py-2.5 rounded-lg font-label-sm text-xs uppercase font-bold text-white inline-flex items-center gap-1.5 whitespace-nowrap">
                <span class="material-symbols-outlined text-[16px]">refresh</span>
                <span>Konsultasi Ulang</span>
            </a>
        </div>
    </div>

    {{-- Rekomendasi Utama --}}
    @if($primary)
        <section class="es-print-hero glass-card rounded-2xl p-6 sm:p-8 lg:p-10 border-l-4 border-l-metallic-start mb-12" data-reveal>
            <div class="es-print-hero-inner flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="flex-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-metallic-start/15 text-metallic-start border border-metallic-start/30 font-label-sm text-xs uppercase font-bold mb-4">
                        <span class="material-symbols-outlined text-[16px]">workspace_premium</span>
                        <span>Rekomendasi Utama</span>
                    </div>
                    <h2 class="font-headline-xl text-3xl sm:text-4xl font-bold text-primary mb-2">
                        {{ $primary['name'] }}
                    </h2>
                    <p class="text-sm sm:text-base font-semibold text-metallic-start mb-3">
                        Karakteristik: {{ $primary['characteristics'] }}
                    </p>
                    <p class="text-sm sm:text-body-md text-on-surface-variant leading-relaxed max-w-3xl">
                        {{ $primary['description'] }}
                    </p>
                </div>

                <div class="es-print-score-box shrink-0 flex flex-col items-center justify-center p-6 rounded-2xl bg-surface-container-high/80 border border-outline-variant/40 min-w-[190px]">
                    <span class="font-display-lg text-4xl sm:text-5xl font-extrabold text-metallic-start leading-none">
                        {{ number_format($primary['percentage'], 1) }}%
                    </span>
                    <span class="font-label-sm text-[11px] uppercase tracking-widest text-outline mt-2.5">
                        Tingkat Kecocokan
                    </span>
                </div>
            </div>
        </section>

        {{-- Unit Showroom Tersedia untuk Rekomendasi Utama --}}
        @php $primaryCars = $carsByType[$primary['car_type_id']] ?? collect(); @endphp
        <section class="es-print-section mb-14" data-reveal>
            <div class="es-print-section-head flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest">Stok Aktif Showroom</span>
                    <h2 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mt-1">
                        Unit {{ $primary['name'] }} yang Tersedia di Elegance Motors
                    </h2>
                </div>
                <a href="{{ route('cars.index', ['status' => 'available']) }}" class="no-print font-label-sm text-xs text-metallic-start uppercase inline-flex items-center gap-1.5 hover:gap-2.5 transition-all">
                    <span>Lihat Semua Katalog</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            @if($primaryCars->isNotEmpty())
                <div class="es-print-car-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($primaryCars as $car)
                        <div class="es-print-car-wrap h-full">
                            <article class="es-print-car-card tilt-card group glass-card rounded-2xl border border-outline-variant/30 overflow-hidden h-full flex flex-col p-4 sm:p-5">
                                <a href="{{ route('cars.show', $car->slug) }}" class="es-print-car-media relative h-52 overflow-hidden rounded-xl block mb-4">
                                    <img
                                        src="{{ $car->primary_image_url }}"
                                        alt="{{ $car->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="tilt-media w-full h-full object-cover">
                                    <div class="no-print absolute top-3 left-3 flex flex-wrap gap-1.5">
                                        <span class="bg-surface-container-high/90 backdrop-blur px-2.5 py-1 rounded font-label-sm text-[11px] uppercase text-primary">
                                            {{ $car->brand->name ?? 'Showroom' }}
                                        </span>
                                        <span class="bg-metallic-start px-2.5 py-1 rounded font-label-sm text-[11px] uppercase text-white">
                                            {{ $car->year }}
                                        </span>
                                    </div>
                                </a>
                                <div class="es-print-car-body px-1 flex flex-col flex-1">
                                    <div class="hidden print:block font-label-sm text-[10px] uppercase text-outline mb-0.5">
                                        {{ $car->brand->name ?? 'Showroom' }} &bull; Tahun {{ $car->year }}
                                    </div>
                                    <a href="{{ route('cars.show', $car->slug) }}" class="font-headline-md text-xl font-bold text-primary group-hover:text-metallic-start transition-colors mb-1">
                                        {{ $car->name }}
                                    </a>
                                    <div class="font-headline-md text-lg font-bold text-metallic-start mb-1.5">
                                        {{ $car->price_formatted }}
                                    </div>
                                    <div class="font-label-sm text-[11px] text-outline mb-2.5">
                                        {{ $car->computed_short_specs }}
                                    </div>
                                    <p class="es-print-car-desc text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-5 flex-1">
                                        {{ Str::limit($car->description, 120) }}
                                    </p>

                                    <div class="no-print grid grid-cols-2 gap-2.5 pt-3 border-t border-outline-variant/25">
                                        <a href="{{ route('cars.show', $car->slug) }}"
                                            class="metallic-cta py-2.5 px-3 rounded-lg font-label-sm text-[11px] uppercase font-bold text-white text-center inline-flex items-center justify-center gap-1">
                                            <span>Detail Unit</span>
                                            <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                                        </a>
                                        <a href="{{ route('contact.index') }}"
                                            class="py-2.5 px-3 rounded-lg border border-outline-variant hover:bg-surface-container-high font-label-sm text-[11px] uppercase font-bold text-primary text-center transition-colors">
                                            Test Drive
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="glass-panel rounded-xl p-8 text-center">
                    <p class="text-sm sm:text-base text-on-surface-variant mb-4">
                        Stok unit untuk kategori <strong>{{ $primary['name'] }}</strong> sedang dalam pembaruan di showroom. Silakan jelajahi katalog kami atau hubungi Concierge untuk pre-order unit.
                    </p>
                    <div class="no-print flex flex-wrap justify-center gap-3">
                        <a href="{{ route('cars.index') }}" class="metallic-cta px-6 py-3 rounded-lg font-label-sm text-xs uppercase font-bold text-white">Lihat Katalog Lain</a>
                        <a href="{{ route('contact.index') }}" class="px-6 py-3 rounded-lg border border-outline-variant text-primary font-label-sm text-xs uppercase font-bold">Hubungi Concierge</a>
                    </div>
                </div>
            @endif
        </section>
    @else
        <div class="glass-card rounded-2xl p-8 border-l-4 border-l-red-500 mb-12">
            <h2 class="font-headline-md text-2xl font-bold text-primary mb-2">Belum Ditemukan Kategori yang Sesuai</h2>
            <p class="text-sm sm:text-base text-on-surface-variant mb-6">
                Kombinasi preferensi Anda belum menemukan kecocokan kategori yang optimal. Silakan sesuaikan kembali pilihan Anda atau hubungi tim spesialis showroom Elegance Motors.
            </p>
            <a href="{{ route('es.reset') }}" class="no-print metallic-cta px-6 py-3 rounded-lg font-label-sm text-xs uppercase font-bold text-white inline-block">
                Ulangi Konsultasi
            </a>
        </div>
    @endif

    {{-- Rekomendasi Alternatif --}}
    @if(count($alternatives) > 0)
        <section class="es-print-section mb-14" data-reveal>
            <div class="es-print-section-head mb-6">
                <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest">Opsi Pembanding</span>
                <h2 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mt-1">Rekomendasi Kategori Alternatif</h2>
            </div>

            <div class="space-y-6">
                @foreach($alternatives as $alt)
                    <div class="es-print-alt-card glass-panel rounded-2xl p-5 sm:p-7">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-3">
                            <div>
                                <span class="font-label-sm text-[10px] uppercase px-2.5 py-1 rounded bg-surface-container-high text-outline">
                                    Kategori Alternatif
                                </span>
                                <h3 class="font-headline-md text-xl sm:text-2xl font-bold text-primary mt-2">{{ $alt['name'] }}</h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">{{ $alt['characteristics'] }}</p>
                            </div>
                            <div class="text-right">
                                <div class="font-headline-md text-2xl sm:text-3xl font-bold text-primary">
                                    {{ number_format($alt['percentage'], 1) }}%
                                </div>
                                <div class="font-label-sm text-[10px] uppercase text-outline">Kecocokan</div>
                            </div>
                        </div>

                        <div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden mb-6">
                            <div class="h-full rounded-full bg-metallic-start/80" style="width: {{ min(100, $alt['percentage']) }}%;"></div>
                        </div>

                        @php $altCars = $carsByType[$alt['car_type_id']] ?? collect(); @endphp
                        @if($altCars->isNotEmpty())
                            <div class="es-print-alt-car-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($altCars as $car)
                                    <a href="{{ route('cars.show', $car->slug) }}"
                                       class="es-print-alt-car-item tilt-card group rounded-xl glass-card border border-outline-variant/30 overflow-hidden flex flex-col p-3">
                                        <div class="es-print-alt-car-media relative h-40 overflow-hidden rounded-lg">
                                            <img src="{{ $car->primary_image_url }}" alt="{{ $car->name }}"
                                                 loading="lazy"
                                                 decoding="async"
                                                 class="tilt-media w-full h-full object-cover">
                                            <span class="no-print absolute top-2.5 left-2.5 bg-black/65 text-white font-label-sm text-[10px] uppercase px-2 py-0.5 rounded">
                                                {{ $car->brand->name ?? 'Showroom' }} &bull; {{ $car->year }}
                                            </span>
                                        </div>
                                        <div class="es-print-alt-car-body pt-3 px-1">
                                            <div class="hidden print:block font-label-sm text-[10px] uppercase text-outline">
                                                {{ $car->brand->name ?? 'Showroom' }} &bull; {{ $car->year }}
                                            </div>
                                            <h4 class="font-headline-md text-base font-bold text-primary group-hover:text-metallic-start transition-colors truncate">
                                                {{ $car->name }}
                                            </h4>
                                            <div class="text-sm font-bold text-metallic-start mt-1">{{ $car->price_formatted }}</div>
                                            <div class="font-label-sm text-[10px] text-outline mt-1 truncate">{{ $car->computed_short_specs }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Perbandingan Semua Kategori & Ringkasan Jawaban --}}
    <div class="es-print-summary-grid grid grid-cols-1 lg:grid-cols-2 gap-6" data-reveal>
        <section class="es-print-summary-card glass-panel rounded-2xl p-6 sm:p-8">
            <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest">Perbandingan Kategori</span>
            <h2 class="font-headline-md text-xl font-bold text-primary mt-1 mb-6">Skor Kecocokan Seluruh Segmen</h2>
            <div class="space-y-4">
                @foreach($allHypotheses as $hyp)
                    @php $isTop = $primary && $hyp['code'] === $primary['code']; @endphp
                    <div>
                        <div class="flex items-center justify-between gap-2 text-sm mb-1.5">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="font-bold text-primary truncate">{{ $hyp['name'] }}</span>
                                @if($isTop)
                                    <span class="font-label-sm text-[10px] uppercase px-2 py-0.5 rounded-full bg-metallic-start text-white shrink-0">Utama</span>
                                @elseif($hyp['percentage'] > 0)
                                    <span class="font-label-sm text-[10px] uppercase px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant shrink-0">Alternatif</span>
                                @endif
                            </div>
                            <span class="font-label-sm text-xs font-bold {{ $isTop ? 'text-metallic-start' : 'text-primary' }}">
                                {{ number_format($hyp['percentage'], 1) }}%
                            </span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden">
                            <div class="h-full rounded-full {{ $isTop ? 'bg-metallic-start' : 'bg-outline' }}"
                                 style="width: {{ min(100, $hyp['percentage']) }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="es-print-summary-card glass-panel rounded-2xl p-6 sm:p-8">
            <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest">Ringkasan Profil</span>
            <h2 class="font-headline-md text-xl font-bold text-primary mt-1 mb-6">Preferensi Kebutuhan Anda</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-outline-variant/30 font-label-sm text-[11px] uppercase text-outline">
                            <th class="pb-2.5 pr-3">Kategori</th>
                            <th class="pb-2.5 px-3">Kebutuhan</th>
                            <th class="pb-2.5 pl-3 text-right">Keyakinan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/20">
                        @foreach($consultation->answers as $answer)
                            <tr>
                                <td class="py-3 pr-3 font-semibold text-primary whitespace-nowrap">{{ $answer->fact->category }}</td>
                                <td class="py-3 px-3 text-on-surface-variant">{{ $answer->fact->label }}</td>
                                <td class="py-3 pl-3 text-right whitespace-nowrap">
                                    <span class="font-label-sm text-[11px] px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary">
                                        {{ trim(preg_replace('/\s*\(CF[^)]*\)/i', '', $answer->cf_label)) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
@endsection
