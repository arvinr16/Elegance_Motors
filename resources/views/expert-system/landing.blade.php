@extends('layouts.front')
@section('title', 'Sistem Pakar Konsultasi Mobil — Elegance MOTORS')

@section('content')
<main class="relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 lg:pb-section-gap">
    {{-- Hero Section --}}
    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto mb-16 md:mb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7" data-reveal>
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-surface-container-high border border-outline-variant/60 rounded-full mb-6">
                    <span class="w-2 h-2 rounded-full bg-metallic-start animate-pulse"></span>
                    <span class="font-label-sm text-[11px] sm:text-label-sm text-on-surface-variant uppercase">
                        Konsultan Mobil Personal &bull; Rekomendasi Terukur
                    </span>
                </div>

                <h1 class="font-display-lg text-3xl sm:text-5xl lg:text-[58px] font-extrabold tracking-tight text-primary leading-[1.1] mb-5">
                    Temukan Mobil <span class="text-metallic-start">Paling Tepat</span> Sesuai Profil Anda.
                </h1>

                <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant max-w-2xl mb-8 leading-relaxed">
                    Jawab 5 langkah singkat mengenai anggaran, kapasitas kabin, tujuan penggunaan, dan prioritas efisiensi. Sistem Pakar Elegance Motors akan menghitung tingkat kecocokan dan langsung merekomendasikan unit nyata yang tersedia di showroom kami.
                </p>

                <div class="flex flex-col sm:flex-row gap-3.5 sm:gap-4 mb-10">
                    <a href="{{ route('es.reset') }}" class="metallic-cta px-8 sm:px-10 py-4 rounded-lg font-label-sm text-label-sm uppercase tracking-widest text-white font-bold text-center inline-flex items-center justify-center gap-2">
                        <span>Mulai Konsultasi Sekarang</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                    <a href="{{ route('es.history') }}" class="px-7 sm:px-8 py-4 rounded-lg border border-outline-variant hover:bg-surface-container-high transition-colors font-label-sm text-label-sm uppercase tracking-widest text-primary font-bold text-center inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">history</span>
                        <span>Riwayat Konsultasi</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                    <div class="glass-panel rounded-xl p-4">
                        <div class="font-headline-md text-2xl font-bold text-primary">{{ $carTypes->count() }}</div>
                        <div class="font-label-sm text-[10px] uppercase text-outline mt-1">Kategori Mobil</div>
                    </div>
                    <div class="glass-panel rounded-xl p-4">
                        <div class="font-headline-md text-2xl font-bold text-metallic-start">{{ $totalCars }}</div>
                        <div class="font-label-sm text-[10px] uppercase text-outline mt-1">Unit Tersedia</div>
                    </div>
                    <div class="glass-panel rounded-xl p-4">
                        <div class="font-headline-md text-2xl font-bold text-primary">100%</div>
                        <div class="font-label-sm text-[10px] uppercase text-outline mt-1">Unit Terkurasi</div>
                    </div>
                    <div class="glass-panel rounded-xl p-4">
                        <div class="font-headline-md text-2xl font-bold text-primary">5 Step</div>
                        <div class="font-label-sm text-[10px] uppercase text-outline mt-1">Gratis &amp; Objektif</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5" data-reveal data-reveal-delay="100">
                <div class="tilt-card glass-card rounded-2xl overflow-hidden border border-outline-variant/30 p-5 sm:p-6">
                    <div class="relative rounded-xl overflow-hidden aspect-[16/10] mb-5">
                        <img
                            src="{{ $featuredCar ? $featuredCar->primary_image_url : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1000&q=80' }}"
                            alt="Showroom Elegance Motors"
                            class="tilt-media w-full h-full object-cover">
                        <div class="absolute top-3 left-3 bg-black/65 backdrop-blur-md text-white font-label-sm text-[11px] uppercase px-3 py-1 rounded-lg">
                            Elegance Personal Advisor
                        </div>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-headline-md text-lg sm:text-xl font-bold text-primary">Rekomendasi Utama &amp; Alternatif</h3>
                            <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
                                Langsung terhubung dengan stok unit aktif di katalog Elegance Motors untuk jadwal test drive.
                            </p>
                        </div>
                        <span class="shrink-0 bg-metallic-start/15 text-metallic-start border border-metallic-start/30 font-label-sm text-xs font-bold px-3 py-1.5 rounded-lg">
                            Akurat
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Keunggulan Layanan --}}
    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto mb-16 md:mb-24">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14" data-reveal>
            <span class="font-label-sm text-label-sm text-metallic-start uppercase tracking-[0.2em]">Kenapa Konsultasi di Sini?</span>
            <h2 class="font-headline-xl text-2xl sm:text-4xl font-bold text-primary mt-3 mb-3">Pemilihan Mobil Lebih Tepat &amp; Terarah</h2>
            <p class="text-sm sm:text-body-md text-on-surface-variant">
                Membantu Anda membandingkan pilihan secara objektif dan terukur sebelum memutuskan test drive di showroom.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-gutter">
            <div class="tilt-card glass-panel rounded-xl p-6 sm:p-8" data-reveal>
                <span class="inline-block font-label-sm text-[11px] uppercase tracking-wider px-3 py-1 rounded-full bg-metallic-start/10 text-metallic-start border border-metallic-start/20 mb-4">
                    01 &bull; Sesuai Kebutuhan
                </span>
                <h3 class="font-headline-md text-xl font-bold text-primary mb-2.5">Menyesuaikan Prioritas Anda</h3>
                <p class="text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                    Pilih satu atau lebih tujuan penggunaan kendaraan serta sesuaikan tingkat prioritas sesuai kebutuhan harian Anda.
                </p>
            </div>

            <div class="tilt-card glass-panel rounded-xl p-6 sm:p-8" data-reveal data-reveal-delay="80">
                <span class="inline-block font-label-sm text-[11px] uppercase tracking-wider px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20 mb-4">
                    02 &bull; Transparan
                </span>
                <h3 class="font-headline-md text-xl font-bold text-primary mb-2.5">Rekomendasi Utama &amp; Alternatif</h3>
                <p class="text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                    Selain tipe mobil terbaik, sistem juga menampilkan kategori pembanding lengkap dengan persentase tingkat kecocokan.
                </p>
            </div>

            <div class="tilt-card glass-panel rounded-xl p-6 sm:p-8" data-reveal data-reveal-delay="160">
                <span class="inline-block font-label-sm text-[11px] uppercase tracking-wider px-3 py-1 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 mb-4">
                    03 &bull; Stok Real-Time
                </span>
                <h3 class="font-headline-md text-xl font-bold text-primary mb-2.5">Terhubung Katalog Showroom</h3>
                <p class="text-sm sm:text-body-md text-on-surface-variant leading-relaxed">
                    Hasil konsultasi langsung merekomendasikan unit mobil nyata yang berstatus tersedia di Elegance Motors beserta halaman detailnya.
                </p>
            </div>
        </div>
    </section>

    {{-- 5 Kategori Mobil --}}
    <section class="py-16 md:py-20 bg-surface-container-low/85 border-y border-outline-variant/30 dark:border-white/5 mb-16 md:mb-24">
        <div class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 md:mb-12" data-reveal>
                <div>
                    <span class="font-label-sm text-label-sm text-metallic-start uppercase tracking-[0.2em]">Koleksi Segmen Showroom</span>
                    <h2 class="font-headline-xl text-2xl sm:text-4xl font-bold text-primary mt-2">Kategori Mobil di Elegance Motors</h2>
                </div>
                <a href="{{ route('cars.index') }}" class="font-label-sm text-xs text-metallic-start inline-flex items-center gap-2 hover:gap-3 transition-all uppercase">
                    Lihat Seluruh Inventory
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5">
                @foreach($carTypes as $type)
                    <div class="tilt-card glass-panel rounded-xl p-5 flex flex-col justify-between hover:border-metallic-start/40" data-reveal data-reveal-delay="{{ $loop->index * 60 }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="w-8 h-8 rounded-lg bg-surface-container-high text-metallic-start inline-flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[18px]">directions_car</span>
                                </span>
                                <span class="font-label-sm text-[11px] px-2.5 py-1 rounded-full bg-metallic-start/10 text-metallic-start font-bold">
                                    {{ $type->available_cars_count }} Unit
                                </span>
                            </div>
                            <h3 class="font-headline-md text-lg font-bold text-primary mb-2">{{ $type->name }}</h3>
                            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-4">{{ $type->characteristics }}</p>
                        </div>
                        <div class="pt-3 border-t border-outline-variant/25 font-label-sm text-[10px] uppercase tracking-wider text-outline">
                            Tersedia di Showroom
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Alur 5 Langkah --}}
    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12" data-reveal>
            <span class="font-label-sm text-label-sm text-metallic-start uppercase tracking-[0.2em]">Alur Konsultasi</span>
            <h2 class="font-headline-xl text-2xl sm:text-4xl font-bold text-primary mt-2">5 Langkah Mudah Menemukan Mobil Ideal</h2>
        </div>

        @php
            $flowSteps = [
                ['num' => '01', 'icon' => 'payments', 'title' => 'Budget', 'desc' => 'Tentukan kisaran anggaran pembelian mobil Anda.'],
                ['num' => '02', 'icon' => 'groups', 'title' => 'Penumpang', 'desc' => 'Pilih kapasitas kabin sesuai kebutuhan harian atau keluarga.'],
                ['num' => '03', 'icon' => 'route', 'title' => 'Tujuan', 'desc' => 'Pilih satu atau lebih tujuan penggunaan kendaraan.'],
                ['num' => '04', 'icon' => 'local_gas_station', 'title' => 'Prioritas', 'desc' => 'Tentukan apakah efisiensi bahan bakar menjadi prioritas.'],
                ['num' => '05', 'icon' => 'verified', 'title' => 'Rekomendasi', 'desc' => 'Tinjau jawaban Anda dan lihat rekomendasi unit showroom.'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5 mb-10">
            @foreach($flowSteps as $item)
                <div data-reveal data-reveal-delay="{{ $loop->index * 60 }}" class="h-full">
                    <div class="tilt-card glass-card rounded-2xl p-5 border border-outline-variant/30 text-center h-full">
                        <div class="w-11 h-11 mx-auto rounded-full bg-metallic-start/10 border border-metallic-start/25 flex items-center justify-center text-metallic-start mb-3">
                            <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                        </div>
                        <div class="font-label-sm text-[10px] text-outline uppercase tracking-widest mb-1">Langkah {{ $item['num'] }}</div>
                        <h3 class="font-headline-md text-base font-bold text-primary mb-1.5">{{ $item['title'] }}</h3>
                        <p class="text-xs text-on-surface-variant leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center" data-reveal>
            <a href="{{ route('es.reset') }}" class="metallic-cta w-full sm:w-auto px-10 py-4 rounded-lg font-label-sm text-label-sm uppercase tracking-widest text-white font-bold inline-flex items-center justify-center gap-2">
                <span>Mulai Konsultasi Mobil Sekarang</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    </section>
</main>
@endsection
