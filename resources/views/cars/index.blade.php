@extends('layouts.front')
@section('title', 'Katalog Mobil — Elegance MOTORS')
@section('content')
<main class="pt-28 md:pt-32 pb-16 md:pb-24 lg:pb-section-gap relative z-10">
    <!-- Hero -->
    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto mb-10 md:mb-16" data-reveal>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h1 class="font-display-lg text-4xl sm:text-5xl lg:text-display-lg font-extrabold uppercase italic tracking-tighter mb-3 sm:mb-4">
                    Katalog <span class="text-metallic-start">Unit</span>
                </h1>
                <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant max-w-2xl">
                    Performa terkurasi dan kenyamanan kelas atas. Jelajahi koleksi kendaraan pilihan terbaik dari showroom kami di Yogyakarta.
                </p>
            </div>
            <div class="flex items-center gap-3 sm:gap-4 text-label-sm font-label-sm bg-surface-container-low/80 border border-outline-variant/20 rounded-xl px-4 py-3 self-start md:self-auto">
                <span class="text-on-surface-variant">UNIT TERSEDIA:</span>
                <span class="text-primary text-2xl sm:text-headline-md font-bold">{{ $cars->total() }}</span>
            </div>
        </div>
    </section>

    <!-- Filters -->
    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto mb-10 md:mb-12" data-reveal>
        <div class="flex flex-col lg:flex-row lg:items-center gap-5 lg:gap-6 p-4 sm:p-6 glass-panel rounded-xl">
            <div class="flex flex-col gap-2.5 flex-1">
                <span class="font-label-sm text-[11px] text-outline uppercase tracking-widest">Pilihan Merek</span>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('cars.index', array_filter(['status' => request('status')])) }}"
                        class="px-3.5 sm:px-4 py-2 {{ !request('brand') ? 'bg-primary text-on-primary font-bold' : 'bg-surface-container-high hover:bg-surface-container-highest text-on-surface-variant' }} rounded-lg text-xs font-label-sm transition-colors">
                        Semua Merek
                    </a>
                    @foreach($brands as $brand)
                    <a href="{{ route('cars.index', array_filter(['brand' => $brand->id, 'status' => request('status')])) }}"
                        class="px-3.5 sm:px-4 py-2 {{ request('brand') == $brand->id ? 'bg-primary text-on-primary font-bold' : 'bg-surface-container-high hover:bg-surface-container-highest text-on-surface-variant' }} rounded-lg text-xs font-label-sm transition-colors">
                        {{ $brand->name }}
                    </a>
                    @endforeach
                </div>
            </div>
            <div class="h-px w-full lg:h-12 lg:w-px bg-outline-variant/30"></div>
            <div class="flex flex-col gap-2.5 shrink-0">
                <span class="font-label-sm text-[11px] text-outline uppercase tracking-widest">Status</span>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('cars.index', array_filter(['brand' => request('brand')])) }}"
                        class="px-3.5 sm:px-4 py-2 {{ !request('status') ? 'bg-primary text-on-primary font-bold' : 'bg-surface-container-high hover:bg-surface-container-highest text-on-surface-variant' }} rounded-lg text-xs font-label-sm transition-colors">
                        Semua
                    </a>
                    <a href="{{ route('cars.index', array_filter(['brand' => request('brand'), 'status' => 'available'])) }}"
                        class="px-3.5 sm:px-4 py-2 {{ request('status') == 'available' ? 'bg-primary text-on-primary font-bold' : 'bg-surface-container-high hover:bg-surface-container-highest text-on-surface-variant' }} rounded-lg text-xs font-label-sm transition-colors">
                        Tersedia
                    </a>
                    <a href="{{ route('cars.index', array_filter(['brand' => request('brand'), 'status' => 'sold'])) }}"
                        class="px-3.5 sm:px-4 py-2 {{ request('status') == 'sold' ? 'bg-primary text-on-primary font-bold' : 'bg-surface-container-high hover:bg-surface-container-highest text-on-surface-variant' }} rounded-lg text-xs font-label-sm transition-colors">
                        Terjual
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Grid Inventory -->
    <section class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto">
        @if($cars->isEmpty())
        <div class="glass-panel rounded-xl p-10 sm:p-16 text-center text-on-surface-variant">
            Tidak ada mobil yang sesuai dengan filter ini.
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-gutter">
            @foreach($cars as $car)
            <div data-reveal data-reveal-delay="{{ ($loop->index % 3) * 70 }}" class="h-full">
                <div class="tilt-card group relative overflow-hidden glass-card rounded-2xl border border-outline-variant/30 h-full flex flex-col p-4 sm:p-5">
                    <a href="{{ route('cars.show', $car->slug) }}" class="relative h-52 sm:h-56 lg:h-60 overflow-hidden rounded-xl z-10 block mb-4">
                        <img
                            class="tilt-media w-full h-full object-cover"
                            loading="lazy"
                            decoding="async"
                            alt="{{ $car->name }}"
                            src="{{ $car->primary_image_url }}" />
                        <div class="absolute top-3 left-3 sm:top-4 sm:left-4 flex flex-wrap gap-2">
                            <span class="bg-surface-container-high/85 backdrop-blur-md px-3 py-1 text-[11px] font-label-sm uppercase rounded">{{ $car->brand->name }}</span>
                            @if($car->status === 'sold')
                            <span class="bg-metallic-start px-3 py-1 text-[11px] font-label-sm text-white uppercase rounded">Terjual</span>
                            @endif
                        </div>
                    </a>
                    <div class="px-1 sm:px-2 pb-1 flex flex-col flex-grow relative z-10">
                        <div class="flex justify-between items-start gap-3 mb-2">
                            <a href="{{ route('cars.show', $car->slug) }}" class="font-headline-md text-xl sm:text-2xl font-semibold tracking-tight uppercase text-primary group-hover:text-metallic-start transition-colors">
                                {{ $car->name }}
                            </a>
                            <span class="text-metallic-start font-bold font-label-sm text-sm shrink-0 mt-1">{{ $car->year }}</span>
                        </div>
                        <p class="text-on-surface-variant mb-5 sm:mb-6 text-sm sm:text-body-md font-body-md">{{ Str::limit($car->description, 65) }}</p>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-6 sm:mb-7">
                            <div class="flex flex-col bg-surface-container/70 rounded-lg p-2.5 sm:p-3 border border-outline-variant/30 dark:border-white/5">
                                <span class="text-outline font-label-sm text-[10px] uppercase tracking-wider">Transmisi</span>
                                <span class="font-body-md text-sm font-semibold mt-0.5 text-primary">{{ $car->transmission ?? '—' }}</span>
                            </div>
                            <div class="flex flex-col bg-surface-container/70 rounded-lg p-2.5 sm:p-3 border border-outline-variant/30 dark:border-white/5">
                                <span class="text-outline font-label-sm text-[10px] uppercase tracking-wider">Kilometer</span>
                                <span class="font-body-md text-sm font-semibold mt-0.5 text-primary">{{ $car->mileage ? number_format($car->mileage,0,',','.') . ' km' : '—' }}</span>
                            </div>
                        </div>
                        <div class="mt-auto pt-4 border-t border-outline-variant/30 dark:border-white/5 flex items-center justify-between gap-3">
                            <div class="flex flex-col min-w-0">
                                <span class="text-outline font-label-sm text-[10px] uppercase">Harga Mulai</span>
                                <span class="text-primary font-bold text-lg sm:text-xl lg:text-2xl truncate">
                                    {{ $car->price_formatted }}
                                </span>
                            </div>

                            <a href="{{ route('cars.show', $car->slug) }}"
                                aria-label="Lihat detail {{ $car->name }}"
                                class="material-symbols-outlined text-primary bg-surface-container-highest p-2.5 sm:p-3 rounded-full group-hover:bg-metallic-start group-hover:text-white transition-colors shrink-0">
                                arrow_forward
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($cars->hasPages())
        <div class="mt-12 md:mt-16 flex justify-center overflow-x-auto [&_a]:text-on-surface-variant [&_span]:text-on-surface-variant">
            {{ $cars->withQueryString()->links() }}
        </div>
        @endif
        @endif
    </section>
</main>
@endsection
