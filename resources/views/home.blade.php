@extends('layouts.front')
@section('title', 'Elegance MOTORS — Keunggulan Otomotif')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[85vh] lg:min-h-screen flex items-center pt-28 pb-16 lg:pt-24 lg:pb-12 px-5 sm:px-8 lg:px-margin-desktop overflow-hidden">
    <div class="max-w-container-max mx-auto w-full grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-gutter items-center z-10">
        <div data-reveal>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-surface-container-high border border-outline-variant/60 rounded-full mb-6">
                <span class="w-2 h-2 rounded-full bg-metallic-start animate-pulse"></span>
                <span class="font-label-sm text-[11px] sm:text-label-sm text-on-surface-variant uppercase">Pilihan Kolektor &amp; Pengemudi Terbaik {{ date('Y') }}</span>
            </div>
            <h1 class="font-display-lg text-[42px] sm:text-6xl lg:text-display-lg font-extrabold tracking-tight mb-4 text-primary leading-[1.08]">
                Semangat<br /><span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-outline">Membara.</span>
            </h1>
            <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant max-w-lg mb-8 sm:mb-10 leading-relaxed">
                Rasakan puncak karya otomotif Jepang dan internasional. Koleksi mobil terkurasi yang dipersiapkan khusus bagi kolektor dan pengemudi di Indonesia.
            </p>
            <div class="flex flex-col sm:flex-row sm:items-stretch gap-3.5 sm:gap-4">
                <a href="{{ route('cars.index') }}" class="metallic-cta px-7 sm:px-8 py-4 rounded-lg border border-transparent font-label-sm text-label-sm uppercase tracking-widest text-white font-bold text-center inline-flex items-center justify-center whitespace-nowrap">
                    Jelajahi Koleksi
                </a>
                <a href="{{ route('es.landing') }}" class="px-7 sm:px-8 py-4 rounded-lg border border-outline-variant hover:bg-surface-container-high hover:border-metallic-start/50 transition-colors font-label-sm text-label-sm uppercase tracking-widest text-primary font-bold text-center inline-flex items-center justify-center gap-2 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[18px] leading-none text-metallic-start">tune</span>
                    <span>Konsultasi Sistem Pakar</span>
                </a>
            </div>
        </div>
        <div class="relative group flex justify-center lg:justify-end" data-reveal data-reveal-delay="120">
            <div class="absolute -inset-4 bg-metallic-start/15 blur-3xl rounded-full opacity-50 group-hover:opacity-75 transition-opacity pointer-events-none"></div>
            @if($featuredCar)
            <a href="{{ route('cars.show', $featuredCar->slug) }}" class="tilt-card glass-card rounded-2xl overflow-hidden border border-outline-variant/30 p-3 sm:p-4 relative z-10 block w-full max-w-md lg:max-w-lg">
                <div class="relative rounded-xl overflow-hidden aspect-[16/10]">
                    <img
                        alt="{{ $featuredCar->name }}"
                        class="tilt-media w-full h-full object-cover"
                        src="{{ $featuredCar->primary_image_url }}" />
                </div>
            </a>
            @endif
        </div>
    </div>
</section>

<!-- Featured Cars -->
<section class="relative z-10 py-16 md:py-24 lg:py-section-gap px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-10 md:mb-16" data-reveal>
        <div>
            <h2 class="font-headline-xl text-3xl sm:text-4xl lg:text-headline-xl font-bold text-primary mb-3 sm:mb-4">
                Koleksi Pilihan
            </h2>
            <p class="font-body-md text-sm sm:text-body-md text-on-surface-variant max-w-md">
                Unit pilihan yang melalui inspeksi menyeluruh dan siap melaju di jalanan Indonesia.
            </p>
        </div>
        <a class="font-label-sm text-label-sm text-metallic-start inline-flex items-center gap-2 hover:gap-3.5 transition-all shrink-0"
            href="{{ route('cars.index') }}">
            LIHAT SEMUA UNIT
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </div>

    @if($latestCars->isEmpty())
    <div class="glass-panel rounded-xl p-10 sm:p-12 text-center text-on-surface-variant">
        Belum ada mobil yang ditambahkan.
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-gutter">
        @foreach($latestCars as $car)
        <div data-reveal data-reveal-delay="{{ ($loop->index % 3) * 80 }}" class="h-full">
            <a href="{{ route('cars.show', $car->slug) }}"
                class="tilt-card group relative overflow-hidden glass-card rounded-2xl p-5 sm:p-6 h-full flex flex-col border border-outline-variant/30">
                <div class="relative h-52 sm:h-56 overflow-hidden rounded-xl mb-4">
                    <img
                        alt="{{ $car->name }}"
                        loading="lazy"
                        decoding="async"
                        class="tilt-media w-full h-full object-cover"
                        src="{{ $car->primary_image_url }}" />
                    <div class="absolute top-3 left-3">
                        <span class="bg-surface-container-high/85 backdrop-blur-md px-3 py-1 text-label-sm font-label-sm uppercase rounded">
                            {{ $car->brand->name }}
                        </span>
                    </div>
                </div>
                <h3 class="font-headline-md text-lg sm:text-[22px] font-semibold text-primary mb-1 group-hover:text-metallic-start transition-colors">
                    {{ $car->name }}
                </h3>
                <p class="text-on-surface-variant text-xs sm:text-sm mb-4">{{ $car->year }} &middot; {{ $car->transmission }}</p>
                <div class="mt-auto pt-3 border-t border-outline-variant/30 dark:border-white/5 flex items-center justify-between gap-3">
                    <span class="text-primary font-bold text-lg sm:text-2xl truncate">{{ $car->price_formatted }}</span>
                    <span class="material-symbols-outlined text-primary bg-surface-container-highest p-2.5 sm:p-3 rounded-full group-hover:bg-metallic-start group-hover:text-white transition-colors shrink-0">
                        arrow_forward
                    </span>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @endif
</section>

<!-- Sistem Pakar Banner -->
<section class="relative z-10 pb-16 md:pb-24 px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto" data-reveal>
    <div class="tilt-card glass-card rounded-2xl p-6 sm:p-10 lg:p-12 border border-metallic-start/30 relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-metallic-start/15 rounded-full blur-[90px] pointer-events-none"></div>
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
            <div class="max-w-2xl">
                <span class="font-label-sm text-xs text-metallic-start uppercase tracking-[0.2em] block mb-2">
                    Sistem Pakar Showroom &bull; Konsultasi Personal
                </span>
                <h2 class="font-headline-xl text-2xl sm:text-3xl lg:text-4xl font-bold text-primary mb-3">
                    Masih Bingung Memilih Mobil yang Paling Cocok?
                </h2>
                <p class="text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                    Gunakan layanan <strong class="text-primary">Sistem Pakar Elegance Motors</strong>. Hanya dalam 5 langkah singkat mengenai anggaran, kapasitas penumpang, dan tujuan penggunaan, kami langsung merekomendasikan tipe serta unit mobil yang tersedia di showroom kami.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                <a href="{{ route('es.reset') }}" class="metallic-cta px-8 py-4 rounded-lg font-label-sm text-xs uppercase tracking-widest text-white font-bold text-center inline-flex items-center justify-center gap-2">
                    <span>Mulai Konsultasi</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
                <a href="{{ route('es.landing') }}" class="px-6 py-4 rounded-lg border border-outline-variant hover:bg-surface-container-high font-label-sm text-xs uppercase tracking-widest text-primary font-bold text-center transition-colors">
                    Pelajari Fitur
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Showroom Experience -->
<section class="relative z-10 py-16 md:py-24 lg:py-section-gap bg-surface-container-low/90 border-y border-outline-variant/30 dark:border-white/5 overflow-hidden">
    <div class="max-w-container-max mx-auto px-5 sm:px-8 lg:px-margin-desktop grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
        <div class="order-2 lg:order-1 relative" data-reveal>
            <div class="grid grid-cols-2 gap-4 sm:gap-5 items-start">
                <div class="tilt-card group relative rounded-2xl w-full h-56 sm:h-72 lg:h-[360px] overflow-hidden glass-card border border-outline-variant/30 shadow-lg dark:shadow-2xl">
                    <img
                        src="{{ asset('images/showroom/magelang-flagship.jpg') }}"
                        alt="Galeri Utama Jl. Magelang Yogyakarta"
                        loading="lazy"
                        decoding="async"
                        class="tilt-media w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent flex flex-col justify-end p-4 sm:p-5">
                        <span class="font-label-sm text-[10px] uppercase tracking-widest text-metallic-start font-bold">Jl. Magelang &bull; Yogyakarta</span>
                        <span class="font-headline-md text-sm sm:text-lg font-bold text-white mt-0.5">Galeri Utama Jl. Magelang</span>
                    </div>
                </div>
                <div class="tilt-card group relative rounded-2xl w-full h-56 sm:h-72 lg:h-[360px] overflow-hidden glass-card border border-outline-variant/30 shadow-lg dark:shadow-2xl sm:mt-6">
                    <img
                        src="{{ asset('images/showroom/private-concierge.jpg') }}"
                        alt="Cabang Ring Road Utara &amp; Konsierge Privat"
                        loading="lazy"
                        decoding="async"
                        class="tilt-media w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent flex flex-col justify-end p-4 sm:p-5">
                        <span class="font-label-sm text-[10px] uppercase tracking-widest text-metallic-start font-bold">Ring Road Utara &bull; Cabang</span>
                        <span class="font-headline-md text-sm sm:text-lg font-bold text-white mt-0.5">Layanan Konsierge Privat</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="order-1 lg:order-2" data-reveal data-reveal-delay="100">
            <h2 class="font-headline-xl text-3xl sm:text-4xl lg:text-headline-xl font-bold text-primary mb-5 sm:mb-6 leading-tight">
                Pengalaman<br />Showroom Yogyakarta.
            </h2>
            <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant mb-8 leading-relaxed">
                Berbasis di Jl. Magelang serta didukung cabang kami di Ring Road Utara, Yogyakarta, galeri Elegance Motors bukan sekadar showroom biasa. Ini adalah ruang khusus bagi para pencinta otomotif di mana ketelitian teknis berpadu dengan keramahan layanan privat khas Yogyakarta.
            </p>
            <div class="space-y-5 sm:space-y-6 mb-8 sm:mb-10">
                <div class="flex gap-4 items-start">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 flex-shrink-0 flex items-center justify-center bg-surface-container-highest rounded-full border border-outline-variant/60">
                        <span class="material-symbols-outlined text-metallic-start">verified</span>
                    </div>
                    <div>
                        <h4 class="font-body-lg text-base sm:text-body-lg font-bold text-primary">Riwayat &amp; Inspeksi Tersertifikasi</h4>
                        <p class="font-body-md text-sm sm:text-body-md text-on-surface-variant">
                            Setiap kendaraan melewati pemeriksaan mekanis dan struktur 200 titik secara menyeluruh.
                        </p>
                    </div>
                </div>
                <div class="flex gap-4 items-start">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 flex-shrink-0 flex items-center justify-center bg-surface-container-highest rounded-full border border-outline-variant/60">
                        <span class="material-symbols-outlined text-metallic-start">auto_fix</span>
                    </div>
                    <div>
                        <h4 class="font-body-lg text-base sm:text-body-lg font-bold text-primary">Perawatan Purna Jual Khusus</h4>
                        <p class="font-body-md text-sm sm:text-body-md text-on-surface-variant">
                            Fasilitas perawatan khusus dengan suku cadang resmi dan teknisi terlatih standar pabrikan.
                        </p>
                    </div>
                </div>
            </div>
            <a href="{{ route('contact.index') }}" class="metallic-cta w-full sm:w-auto px-10 py-4 rounded-lg font-label-sm text-label-sm uppercase tracking-widest text-white font-bold inline-block text-center">
                Jadwalkan Kunjungan
            </a>
        </div>
    </div>
</section>

@include('components.official-insurance-partners', ['officialPartners' => $officialPartners ?? []])

<!-- Latest Articles Preview -->
@if($latestArticles->isNotEmpty())
<section class="relative z-10 py-16 md:py-24 lg:py-section-gap px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-10 md:mb-16" data-reveal>
        <h2 class="font-headline-xl text-3xl sm:text-4xl lg:text-headline-xl font-bold text-primary">Artikel &amp; Wawasan Terbaru</h2>
        <a href="{{ route('articles.index') }}" class="font-label-sm text-label-sm text-metallic-start inline-flex items-center gap-2 hover:gap-3.5 transition-all shrink-0">
            BACA SELENGKAPNYA
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-gutter">
        @foreach($latestArticles as $article)
        <div data-reveal data-reveal-delay="{{ ($loop->index % 3) * 80 }}" class="h-full">
            <a href="{{ route('articles.show', $article->slug) }}"
                class="tilt-card group glass-card rounded-2xl overflow-hidden border border-outline-variant/30 h-full flex flex-col">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}" loading="lazy"
                        class="tilt-media w-full h-full object-cover" />
                </div>
                <div class="p-5 sm:p-6">
                    <span class="font-label-sm text-[11px] sm:text-label-sm text-metallic-start uppercase">{{ $article->category->name }}</span>
                    <h3 class="font-headline-md text-lg sm:text-[20px] font-semibold text-primary mt-2 group-hover:text-metallic-start transition-colors line-clamp-2">
                        {{ $article->title }}
                    </h3>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>
@endif
@endsection
