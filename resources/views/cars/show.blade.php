@extends('layouts.front')
@section('title', $car->name . ' — Elegance MOTORS')

@section('content')
<main class="relative z-10 pt-20 sm:pt-24">
    <!-- Hero Gallery & Product Description -->
    <section class="px-5 sm:px-8 lg:px-margin-desktop pt-6 sm:pt-8 pb-10 md:pb-16 max-w-container-max mx-auto">
        <div class="mb-4 sm:mb-5">
            <a href="{{ route('cars.index') }}" class="inline-flex items-center gap-2 font-label-sm text-xs text-outline hover:text-primary transition-colors uppercase tracking-wider">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                Kembali ke Inventory
            </a>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-start gap-6 lg:gap-gutter">
            <!-- Left Column: Gallery Carousel + Close Product Description -->
            <div class="lg:w-2/3">
                @if($car->images->count() > 0)
                <!-- Main Image Display -->
                <div id="carGalleryStage" class="relative group rounded-xl overflow-hidden glass-card aspect-video select-none touch-pan-y"
                    data-total="{{ $car->images->count() }}">
                    @foreach($car->images as $index => $img)
                    <img id="gallery-img-{{ $index }}"
                        src="{{ $img->image_url }}"
                        alt="{{ $car->name }} - Foto {{ $index + 1 }}"
                        class="w-full h-full object-cover absolute inset-0 transition-opacity duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                        data-index="{{ $index }}">
                    @endforeach

                    <!-- Navigation Arrows (Always accessible on touch/mobile, hover reveal on desktop) -->
                    @if($car->images->count() > 1)
                    <button type="button" id="prevBtn" aria-label="Foto sebelumnya"
                        class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/55 backdrop-blur-md text-white flex items-center justify-center hover:bg-metallic-start transition-all opacity-90 md:opacity-0 md:group-hover:opacity-100 z-10">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button type="button" id="nextBtn" aria-label="Foto berikutnya"
                        class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/55 backdrop-blur-md text-white flex items-center justify-center hover:bg-metallic-start transition-all opacity-90 md:opacity-0 md:group-hover:opacity-100 z-10">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                    @endif

                    <!-- Badges -->
                    <div class="absolute bottom-3 left-3 sm:bottom-5 sm:left-5 flex flex-wrap gap-2 z-10">
                        <span class="bg-surface-container-highest/85 backdrop-blur px-2.5 sm:px-3 py-1 rounded-lg font-label-sm text-[11px] sm:text-label-sm text-primary uppercase">{{ $car->brand->name }}</span>
                        @if($car->carType)
                        <span class="bg-black/70 backdrop-blur px-2.5 sm:px-3 py-1 rounded-lg font-label-sm text-[11px] sm:text-label-sm text-white uppercase">{{ $car->carType->name }}</span>
                        @endif
                        <span class="{{ $car->status === 'available' ? 'bg-metallic-start' : 'bg-surface-container-highest' }} px-2.5 sm:px-3 py-1 rounded-lg font-label-sm text-[11px] sm:text-label-sm text-white uppercase">
                            {{ $car->status_label }}
                        </span>
                    </div>

                    <!-- Counter -->
                    @if($car->images->count() > 1)
                    <div class="absolute bottom-3 right-3 sm:bottom-5 sm:right-5 bg-black/60 backdrop-blur px-2.5 sm:px-3 py-1 rounded-lg font-label-sm text-xs text-white z-10">
                        <span id="currentSlide">1</span> / {{ $car->images->count() }}
                    </div>
                    @endif
                </div>

                <!-- Thumbnail Strip -->
                @if($car->images->count() > 1)
                <div class="flex gap-2.5 sm:gap-3 overflow-x-auto pt-3 pb-1 no-scrollbar">
                    @foreach($car->images as $index => $img)
                    <button type="button" data-slide-index="{{ $index }}"
                        id="thumb-{{ $index }}"
                        aria-label="Pilih foto {{ $index + 1 }}"
                        class="flex-shrink-0 w-20 h-14 sm:w-24 sm:h-16 rounded-lg overflow-hidden border-2 transition-all {{ $index === 0 ? 'border-metallic-start ring-2 ring-metallic-start/30 opacity-100' : 'border-transparent opacity-60 hover:opacity-100' }}">
                        <img src="{{ $img->image_url }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
                @else
                <!-- Fallback jika tidak ada galeri -->
                <div class="relative group rounded-xl overflow-hidden glass-card aspect-video">
                    <img src="{{ $car->primary_image_url }}" alt="{{ $car->name }}" class="w-full h-full object-cover">
                </div>
                @endif

                <!-- Product Description (Placed Directly Close Underneath Unit Photos) -->
                <div class="glass-card p-5 sm:p-7 rounded-xl mt-4 sm:mt-5" data-reveal>
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3.5 mb-4 border-b border-outline-variant/30">
                        <div>
                            <span class="font-label-sm text-[11px] text-metallic-start uppercase tracking-widest block">Deskripsi Unit</span>
                            <h2 class="font-headline-md text-xl sm:text-2xl font-bold text-primary mt-0.5">Tentang Mobil Ini</h2>
                        </div>
                        @if($car->fuel_type || $car->seats || $car->engine_capacity)
                        <div class="flex flex-wrap gap-1.5">
                            @if($car->engine_capacity)
                            <span class="font-label-sm text-[11px] px-2.5 py-1 rounded-md bg-surface-container-high text-on-surface-variant">{{ $car->engine_capacity }}</span>
                            @endif
                            @if($car->fuel_type)
                            <span class="font-label-sm text-[11px] px-2.5 py-1 rounded-md bg-surface-container-high text-on-surface-variant">{{ $car->fuel_type }}</span>
                            @endif
                            @if($car->seats)
                            <span class="font-label-sm text-[11px] px-2.5 py-1 rounded-md bg-surface-container-high text-on-surface-variant">{{ $car->seats }} Kursi</span>
                            @endif
                        </div>
                        @endif
                    </div>
                    <p class="text-on-surface-variant font-body-lg text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $car->description }}</p>
                </div>
            </div>

            <!-- Right Column: Specs & Action (Sticky on Desktop) -->
            <div class="lg:w-1/3 lg:sticky lg:top-24 flex flex-col gap-6">
                <div class="glass-card p-5 sm:p-7 lg:p-8 rounded-xl border-l-4 border-l-metallic-start tilt-card">
                    <h1 class="font-headline-md text-2xl sm:text-headline-md font-bold text-primary mb-1.5">{{ $car->name }}</h1>
                    <p class="font-body-lg text-sm sm:text-body-lg text-on-surface-variant mb-6">{{ $car->brand->name }} &middot; {{ $car->year }}</p>
                    <div class="space-y-5 sm:space-y-6">
                        <div class="flex flex-wrap justify-between items-baseline gap-2 border-b border-outline-variant/30 pb-4">
                            <span class="font-label-sm text-label-sm text-outline uppercase tracking-widest">Harga</span>
                            <span class="font-headline-md text-xl sm:text-2xl lg:text-[26px] text-primary font-bold">{{ $car->price_formatted }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div class="bg-surface-container-high p-3.5 sm:p-4 rounded-lg border border-outline-variant/30 dark:border-white/5">
                                <span class="material-symbols-outlined text-metallic-start mb-1.5 text-[20px] block">directions_car</span>
                                <p class="text-on-surface-variant font-label-sm text-[10px] sm:text-label-sm uppercase">Tahun</p>
                                <p class="text-primary font-bold text-sm sm:text-base mt-0.5">{{ $car->year }}</p>
                            </div>
                            <div class="bg-surface-container-high p-3.5 sm:p-4 rounded-lg border border-outline-variant/30 dark:border-white/5">
                                <span class="material-symbols-outlined text-metallic-start mb-1.5 text-[20px] block">settings</span>
                                <p class="text-on-surface-variant font-label-sm text-[10px] sm:text-label-sm uppercase">Transmisi</p>
                                <p class="text-primary font-bold text-sm sm:text-base mt-0.5">{{ $car->transmission ?? 'N/A' }}</p>
                            </div>
                            <div class="bg-surface-container-high p-3.5 sm:p-4 rounded-lg border border-outline-variant/30 dark:border-white/5">
                                <span class="material-symbols-outlined text-metallic-start mb-1.5 text-[20px] block">speed</span>
                                <p class="text-on-surface-variant font-label-sm text-[10px] sm:text-label-sm uppercase">Kilometer</p>
                                <p class="text-primary font-bold text-sm sm:text-base mt-0.5">{{ $car->mileage ? number_format($car->mileage,0,',','.') . ' km' : 'N/A' }}</p>
                            </div>
                            <div class="bg-surface-container-high p-3.5 sm:p-4 rounded-lg border border-outline-variant/30 dark:border-white/5">
                                <span class="material-symbols-outlined text-metallic-start mb-1.5 text-[20px] block">photo_camera</span>
                                <p class="text-on-surface-variant font-label-sm text-[10px] sm:text-label-sm uppercase">Foto</p>
                                <p class="text-primary font-bold text-sm sm:text-base mt-0.5">{{ $car->images->count() }} foto</p>
                            </div>
                        </div>
                        <a href="{{ route('contact.index') }}" class="metallic-button w-full py-4 sm:py-5 rounded-lg text-white text-sm font-bold tracking-wider flex items-center justify-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px]">event_available</span>
                            BOOK TEST DRIVE
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('components.official-insurance-partners', ['officialPartners' => $officialPartners ?? []])

    <!-- Inquiry CTA -->
    <section class="bg-surface-container-low/90 py-16 md:py-24 lg:py-section-gap border-y border-outline-variant/20" data-reveal>
        <div class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto text-center">
            <h2 class="font-headline-xl text-2xl sm:text-4xl lg:text-headline-xl font-bold text-primary mb-4 sm:mb-6">Tertarik dengan {{ $car->name }}?</h2>
            <p class="text-on-surface-variant font-body-lg text-base sm:text-body-lg mb-8 sm:mb-10 max-w-xl mx-auto">
                Spesialis kami siap membantu Anda dengan penawaran khusus, pembiayaan, dan jadwal test drive pribadi.
            </p>
            <a href="{{ route('contact.index') }}" class="metallic-button w-full sm:w-auto px-10 sm:px-12 py-4 sm:py-5 rounded-lg text-white text-sm font-bold tracking-widest uppercase inline-block">
                Hubungi Kami Sekarang
            </a>
        </div>
    </section>
</main>

<script>
    (function () {
        var galleryContainer = document.getElementById('carGalleryStage');
        var totalSlides = galleryContainer ? parseInt(galleryContainer.getAttribute('data-total'), 10) : 0;
        if (totalSlides <= 1) return;

        var currentIdx = 0;

        function goToSlide(index) {
            var allImages = document.querySelectorAll('[id^="gallery-img-"]');
            allImages.forEach(function (img) {
                img.classList.remove('opacity-100');
                img.classList.add('opacity-0', 'pointer-events-none');
            });

            var allThumbs = document.querySelectorAll('[id^="thumb-"]');
            allThumbs.forEach(function (thumb) {
                thumb.classList.remove('border-metallic-start', 'ring-2', 'ring-metallic-start/30', 'opacity-100');
                thumb.classList.add('border-transparent', 'opacity-60');
            });

            var targetImg = document.getElementById('gallery-img-' + index);
            var targetThumb = document.getElementById('thumb-' + index);

            if (targetImg) {
                targetImg.classList.remove('opacity-0', 'pointer-events-none');
                targetImg.classList.add('opacity-100');
            }
            if (targetThumb) {
                targetThumb.classList.remove('border-transparent', 'opacity-60');
                targetThumb.classList.add('border-metallic-start', 'ring-2', 'ring-metallic-start/30', 'opacity-100');
                targetThumb.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
            }

            currentIdx = index;
            var counter = document.getElementById('currentSlide');
            if (counter) counter.textContent = (index + 1).toString();
        }

        function changeSlide(dir) {
            var next = (currentIdx + dir + totalSlides) % totalSlides;
            goToSlide(next);
        }

        var prevBtn = document.getElementById('prevBtn');
        var nextBtn = document.getElementById('nextBtn');
        if (prevBtn) prevBtn.addEventListener('click', function () { changeSlide(-1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { changeSlide(1); });

        document.querySelectorAll('[data-slide-index]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                goToSlide(parseInt(this.getAttribute('data-slide-index'), 10));
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') changeSlide(-1);
            if (e.key === 'ArrowRight') changeSlide(1);
        });

        // Touch swipe support for mobile
        var touchStartX = 0;
        galleryContainer.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoPlay();
        }, { passive: true });

        galleryContainer.addEventListener('touchend', function (e) {
            var diff = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(diff) > 40) {
                changeSlide(diff < 0 ? 1 : -1);
            }
            startAutoPlay();
        }, { passive: true });

        var autoPlay = null;
        function startAutoPlay() {
            stopAutoPlay();
            autoPlay = setInterval(function () { changeSlide(1); }, 5000);
        }
        function stopAutoPlay() {
            if (autoPlay) clearInterval(autoPlay);
            autoPlay = null;
        }

        startAutoPlay();
        galleryContainer.addEventListener('mouseenter', stopAutoPlay);
        galleryContainer.addEventListener('mouseleave', startAutoPlay);
    })();
</script>
@endsection
