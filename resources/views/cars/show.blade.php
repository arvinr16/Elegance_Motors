@extends('layouts.front')
@section('title', $car->name . ' — Elegance MOTORS')

@section('content')
@php
    $galleryUrls = $car->images->count() > 0
        ? $car->images->map(fn ($img) => $img->image_url)->values()->all()
        : [$car->primary_image_url];
    $photoTotal = count($galleryUrls);
@endphp

<main class="relative z-10 pt-20 sm:pt-24">
    <section class="px-5 sm:px-8 lg:px-margin-desktop pt-6 sm:pt-8 pb-10 md:pb-16 max-w-container-max mx-auto">
        <div class="mb-4 sm:mb-5">
            <a href="{{ route('cars.index') }}" class="inline-flex items-center gap-2 font-label-sm text-xs text-outline hover:text-primary transition-colors uppercase tracking-wider">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                Kembali ke Katalog Mobil
            </a>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-start gap-6 lg:gap-gutter">
            <div class="lg:w-2/3">
                <div id="carGalleryStage"
                    class="relative group rounded-xl overflow-hidden glass-card aspect-video select-none touch-pan-y cursor-zoom-in"
                    data-total="{{ $photoTotal }}"
                    role="button"
                    tabindex="0"
                    aria-label="Lihat foto {{ $car->name }} layar penuh">

                    @foreach($galleryUrls as $index => $url)
                    <img id="gallery-img-{{ $index }}"
                        src="{{ $url }}"
                        alt="{{ $car->name }} - Foto {{ $index + 1 }}"
                        class="w-full h-full object-cover absolute inset-0 transition-opacity duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                        data-index="{{ $index }}">
                    @endforeach

                    <button type="button" id="openFullscreenBtn"
                        aria-label="Lihat layar penuh"
                        title="Lihat layar penuh"
                        class="absolute top-3 right-3 sm:top-4 sm:right-4 z-20 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-black/60 hover:bg-metallic-start backdrop-blur-md text-white font-label-sm text-[11px] uppercase tracking-wider transition-colors">
                        <span class="material-symbols-outlined text-[17px]">fullscreen</span>
                        <span class="hidden sm:inline">Layar Penuh</span>
                    </button>

                    @if($photoTotal > 1)
                    <button type="button" id="prevBtn" aria-label="Foto sebelumnya"
                        class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/55 backdrop-blur-md text-white flex items-center justify-center hover:bg-metallic-start transition-all opacity-90 md:opacity-0 md:group-hover:opacity-100 z-20">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button type="button" id="nextBtn" aria-label="Foto berikutnya"
                        class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/55 backdrop-blur-md text-white flex items-center justify-center hover:bg-metallic-start transition-all opacity-90 md:opacity-0 md:group-hover:opacity-100 z-20">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                    @endif

                    <div class="absolute bottom-3 left-3 sm:bottom-5 sm:left-5 flex flex-wrap gap-2 z-10 pointer-events-none">
                        <span class="bg-surface-container-highest/85 backdrop-blur px-2.5 sm:px-3 py-1 rounded-lg font-label-sm text-[11px] sm:text-label-sm text-primary uppercase">{{ $car->brand->name }}</span>
                        @if($car->carType)
                        <span class="bg-black/70 backdrop-blur px-2.5 sm:px-3 py-1 rounded-lg font-label-sm text-[11px] sm:text-label-sm text-white uppercase">{{ $car->carType->name }}</span>
                        @endif
                        <span class="{{ $car->status === 'available' ? 'bg-metallic-start' : 'bg-surface-container-highest' }} px-2.5 sm:px-3 py-1 rounded-lg font-label-sm text-[11px] sm:text-label-sm text-white uppercase">
                            {{ $car->status_label }}
                        </span>
                    </div>

                    @if($photoTotal > 1)
                    <div class="absolute bottom-3 right-3 sm:bottom-5 sm:right-5 bg-black/60 backdrop-blur px-2.5 sm:px-3 py-1 rounded-lg font-label-sm text-xs text-white z-10 pointer-events-none">
                        <span id="currentSlide">1</span> / {{ $photoTotal }}
                    </div>
                    @endif
                </div>

                @if($photoTotal > 1)
                <div id="carThumbStrip" class="flex gap-2.5 sm:gap-3 overflow-x-auto pt-3 pb-1 no-scrollbar">
                    @foreach($galleryUrls as $index => $url)
                    <button type="button" data-slide-index="{{ $index }}"
                        id="thumb-{{ $index }}"
                        aria-label="Pilih foto {{ $index + 1 }}"
                        class="flex-shrink-0 w-20 h-14 sm:w-24 sm:h-16 rounded-lg overflow-hidden border-2 transition-all {{ $index === 0 ? 'border-metallic-start ring-2 ring-metallic-start/30 opacity-100' : 'border-transparent opacity-60 hover:opacity-100' }}">
                        <img src="{{ $url }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif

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
                                <p class="text-primary font-bold text-sm sm:text-base mt-0.5">{{ $car->transmission }}</p>
                            </div>
                            <div class="bg-surface-container-high p-3.5 sm:p-4 rounded-lg border border-outline-variant/30 dark:border-white/5">
                                <span class="material-symbols-outlined text-metallic-start mb-1.5 text-[20px] block">speed</span>
                                <p class="text-on-surface-variant font-label-sm text-[10px] sm:text-label-sm uppercase">Kilometer</p>
                                <p class="text-primary font-bold text-sm sm:text-base mt-0.5">{{ $car->mileage !== null ? number_format($car->mileage, 0, ',', '.') . ' km' : 'N/A' }}</p>
                            </div>
                            <div class="bg-surface-container-high p-3.5 sm:p-4 rounded-lg border border-outline-variant/30 dark:border-white/5">
                                <span class="material-symbols-outlined text-metallic-start mb-1.5 text-[20px] block">photo_camera</span>
                                <p class="text-on-surface-variant font-label-sm text-[10px] sm:text-label-sm uppercase">Galeri</p>
                                <p class="text-primary font-bold text-sm sm:text-base mt-0.5">{{ $photoTotal }} foto</p>
                            </div>
                        </div>
                        <a href="{{ route('contact.index') }}" class="metallic-button w-full py-4 sm:py-5 rounded-lg text-white text-sm font-bold tracking-wider flex items-center justify-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px]">event_available</span>
                            JADWALKAN TEST DRIVE
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('components.official-insurance-partners', ['officialPartners' => $officialPartners ?? []])

    <section class="bg-surface-container-low/90 py-16 md:py-24 lg:py-section-gap border-y border-outline-variant/20" data-reveal>
        <div class="px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto text-center">
            <h2 class="font-headline-xl text-2xl sm:text-4xl lg:text-headline-xl font-bold text-primary mb-4 sm:mb-6">Tertarik dengan {{ $car->name }}?</h2>
            <p class="text-on-surface-variant font-body-lg text-base sm:text-body-lg mb-8 sm:mb-10 max-w-xl mx-auto">
                Tim konsultan showroom kami siap membantu kebutuhan pembelian, sesi kunjungan privat, dan penjadwalan test drive Anda.
            </p>
            <a href="{{ route('contact.index') }}" class="metallic-button w-full sm:w-auto px-10 sm:px-12 py-4 sm:py-5 rounded-lg text-white text-sm font-bold tracking-widest uppercase inline-block">
                Hubungi Concierge Kami
            </a>
        </div>
    </section>
</main>

<!-- Fullscreen Lightbox Modal (Desktop & Mobile) -->
<div id="carLightbox"
     class="fixed inset-0 z-[260] hidden flex-col bg-black/95 backdrop-blur-md select-none"
     role="dialog"
     aria-modal="true"
     aria-label="Galeri layar penuh {{ $car->name }}">

    <div class="flex items-center justify-between gap-4 px-4 sm:px-7 py-3.5 sm:py-4 border-b border-white/10 text-white shrink-0">
        <div class="min-w-0">
            <div class="font-headline-md text-sm sm:text-base font-bold truncate">{{ $car->name }}</div>
            <div class="font-label-sm text-[11px] text-white/65">
                Foto <span id="lightboxCurrent">1</span> dari {{ $photoTotal }}
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <button type="button" id="lightboxZoomBtn"
                aria-label="Perbesar atau perkecil foto"
                title="Perbesar / perkecil"
                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[21px]" id="lightboxZoomIcon">zoom_in</span>
            </button>
            <button type="button" id="lightboxCloseBtn"
                aria-label="Tutup tampilan layar penuh"
                title="Tutup (Esc)"
                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/10 hover:bg-metallic-start text-white flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>
    </div>

    <div id="lightboxBackdrop" class="relative flex-1 flex items-center justify-center overflow-auto p-3 sm:p-8">
        @if($photoTotal > 1)
        <button type="button" id="lightboxPrevBtn" aria-label="Foto sebelumnya"
            class="fixed left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/10 hover:bg-metallic-start text-white flex items-center justify-center backdrop-blur-md transition-colors">
            <span class="material-symbols-outlined text-[24px]">chevron_left</span>
        </button>
        @endif

        <img id="lightboxImage"
             src="{{ $galleryUrls[0] }}"
             alt="{{ $car->name }}"
             class="max-w-[95vw] max-h-[82vh] object-contain rounded-lg shadow-2xl transition-transform duration-200 cursor-zoom-in">

        @if($photoTotal > 1)
        <button type="button" id="lightboxNextBtn" aria-label="Foto berikutnya"
            class="fixed right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/10 hover:bg-metallic-start text-white flex items-center justify-center backdrop-blur-md transition-colors">
            <span class="material-symbols-outlined text-[24px]">chevron_right</span>
        </button>
        @endif
    </div>

    @if($photoTotal > 1)
    <div class="flex justify-center gap-2 px-4 py-3 border-t border-white/10 overflow-x-auto no-scrollbar shrink-0">
        @foreach($galleryUrls as $index => $url)
        <button type="button"
                data-lb-thumb="{{ $index }}"
                aria-label="Foto {{ $index + 1 }}"
                class="w-14 h-10 sm:w-16 sm:h-11 rounded-md overflow-hidden border-2 transition-all shrink-0 {{ $index === 0 ? 'border-metallic-start opacity-100' : 'border-transparent opacity-50 hover:opacity-90' }}">
            <img src="{{ $url }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover">
        </button>
        @endforeach
    </div>
    @endif
</div>

<script>
    (function () {
        var photos = @json($galleryUrls);
        var totalSlides = photos.length;
        var galleryContainer = document.getElementById('carGalleryStage');
        var thumbStrip = document.getElementById('carThumbStrip');
        if (!galleryContainer || totalSlides === 0) return;

        var currentIdx = 0;
        var autoPlay = null;
        var isGalleryVisible = true;

        var lightbox = document.getElementById('carLightbox');
        var lightboxImg = document.getElementById('lightboxImage');
        var lightboxCurrent = document.getElementById('lightboxCurrent');
        var lightboxBackdrop = document.getElementById('lightboxBackdrop');
        var lightboxCloseBtn = document.getElementById('lightboxCloseBtn');
        var lightboxZoomBtn = document.getElementById('lightboxZoomBtn');
        var lightboxZoomIcon = document.getElementById('lightboxZoomIcon');
        var openFullscreenBtn = document.getElementById('openFullscreenBtn');
        var isZoomed = false;

        function setZoom(zoomState) {
            isZoomed = zoomState;
            if (!lightboxImg) return;
            if (isZoomed) {
                lightboxImg.classList.remove('cursor-zoom-in');
                lightboxImg.classList.add('cursor-zoom-out');
                lightboxImg.style.transform = 'scale(1.65)';
                if (lightboxZoomIcon) lightboxZoomIcon.textContent = 'zoom_out';
            } else {
                lightboxImg.classList.remove('cursor-zoom-out');
                lightboxImg.classList.add('cursor-zoom-in');
                lightboxImg.style.transform = 'scale(1)';
                if (lightboxZoomIcon) lightboxZoomIcon.textContent = 'zoom_in';
            }
        }

        function syncLightboxSlide(index) {
            if (!lightboxImg || !photos[index]) return;
            setZoom(false);
            lightboxImg.src = photos[index];
            if (lightboxCurrent) lightboxCurrent.textContent = String(index + 1);

            document.querySelectorAll('[data-lb-thumb]').forEach(function (thumb) {
                var tIdx = parseInt(thumb.getAttribute('data-lb-thumb'), 10);
                var active = tIdx === index;
                thumb.classList.toggle('border-metallic-start', active);
                thumb.classList.toggle('opacity-100', active);
                thumb.classList.toggle('border-transparent', !active);
                thumb.classList.toggle('opacity-50', !active);
            });
        }

        function goToSlide(index) {
            currentIdx = (index + totalSlides) % totalSlides;

            document.querySelectorAll('[id^="gallery-img-"]').forEach(function (img) {
                img.classList.remove('opacity-100');
                img.classList.add('opacity-0', 'pointer-events-none');
            });

            document.querySelectorAll('[id^="thumb-"]').forEach(function (thumb) {
                thumb.classList.remove('border-metallic-start', 'ring-2', 'ring-metallic-start/30', 'opacity-100');
                thumb.classList.add('border-transparent', 'opacity-60');
            });

            var targetImg = document.getElementById('gallery-img-' + currentIdx);
            var targetThumb = document.getElementById('thumb-' + currentIdx);

            if (targetImg) {
                targetImg.classList.remove('opacity-0', 'pointer-events-none');
                targetImg.classList.add('opacity-100');
            }
            if (targetThumb) {
                targetThumb.classList.remove('border-transparent', 'opacity-60');
                targetThumb.classList.add('border-metallic-start', 'ring-2', 'ring-metallic-start/30', 'opacity-100');

                // Geser strip thumbnail secara horizontal saja (jangan pakai scrollIntoView agar halaman tidak loncat ke atas)
                if (thumbStrip) {
                    var thumbLeft = targetThumb.offsetLeft - thumbStrip.offsetLeft;
                    var thumbRight = thumbLeft + targetThumb.offsetWidth;
                    if (thumbLeft < thumbStrip.scrollLeft) {
                        thumbStrip.scrollTo({ left: Math.max(0, thumbLeft - 12), behavior: 'smooth' });
                    } else if (thumbRight > thumbStrip.scrollLeft + thumbStrip.clientWidth) {
                        thumbStrip.scrollTo({ left: thumbRight - thumbStrip.clientWidth + 12, behavior: 'smooth' });
                    }
                }
            }

            var counter = document.getElementById('currentSlide');
            if (counter) counter.textContent = String(currentIdx + 1);

            syncLightboxSlide(currentIdx);
        }

        function changeSlide(dir) {
            if (totalSlides <= 1) return;
            goToSlide(currentIdx + dir);
        }

        function isLightboxOpen() {
            return lightbox && !lightbox.classList.contains('hidden');
        }

        function openLightbox() {
            if (!lightbox) return;
            stopAutoPlay();
            syncLightboxSlide(currentIdx);
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            if (!lightbox) return;
            setZoom(false);
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            document.body.style.overflow = '';
            startAutoPlay();
        }

        if (openFullscreenBtn) {
            openFullscreenBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                openLightbox();
            });
        }

        galleryContainer.addEventListener('click', function (e) {
            if (e.target.closest('#prevBtn') || e.target.closest('#nextBtn') || e.target.closest('#openFullscreenBtn')) {
                return;
            }
            openLightbox();
        });

        galleryContainer.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox();
            }
        });

        if (lightboxCloseBtn) lightboxCloseBtn.addEventListener('click', closeLightbox);
        if (lightboxZoomBtn) {
            lightboxZoomBtn.addEventListener('click', function () {
                setZoom(!isZoomed);
            });
        }
        if (lightboxImg) {
            lightboxImg.addEventListener('click', function (e) {
                e.stopPropagation();
                setZoom(!isZoomed);
            });
        }
        if (lightboxBackdrop) {
            lightboxBackdrop.addEventListener('click', function (e) {
                if (e.target === lightboxBackdrop) {
                    closeLightbox();
                }
            });
        }

        var prevBtn = document.getElementById('prevBtn');
        var nextBtn = document.getElementById('nextBtn');
        if (prevBtn) prevBtn.addEventListener('click', function (e) { e.stopPropagation(); changeSlide(-1); });
        if (nextBtn) nextBtn.addEventListener('click', function (e) { e.stopPropagation(); changeSlide(1); });

        var lbPrev = document.getElementById('lightboxPrevBtn');
        var lbNext = document.getElementById('lightboxNextBtn');
        if (lbPrev) lbPrev.addEventListener('click', function (e) { e.stopPropagation(); changeSlide(-1); });
        if (lbNext) lbNext.addEventListener('click', function (e) { e.stopPropagation(); changeSlide(1); });

        document.querySelectorAll('[data-slide-index]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                goToSlide(parseInt(this.getAttribute('data-slide-index'), 10));
            });
        });

        document.querySelectorAll('[data-lb-thumb]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                goToSlide(parseInt(this.getAttribute('data-lb-thumb'), 10));
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && isLightboxOpen()) {
                closeLightbox();
                return;
            }
            if (totalSlides > 1) {
                if (e.key === 'ArrowLeft') changeSlide(-1);
                if (e.key === 'ArrowRight') changeSlide(1);
            }
        });

        // Gestur swipe layar sentuh untuk mobile
        function attachSwipe(el, onOpenAllowed) {
            if (!el) return;
            var startX = 0;
            el.addEventListener('touchstart', function (e) {
                startX = e.changedTouches[0].screenX;
                if (onOpenAllowed) stopAutoPlay();
            }, { passive: true });

            el.addEventListener('touchend', function (e) {
                var diff = e.changedTouches[0].screenX - startX;
                if (totalSlides > 1 && Math.abs(diff) > 45) {
                    changeSlide(diff < 0 ? 1 : -1);
                }
                if (onOpenAllowed && !isLightboxOpen()) startAutoPlay();
            }, { passive: true });
        }

        attachSwipe(galleryContainer, true);
        attachSwipe(lightboxBackdrop, false);

        function startAutoPlay() {
            stopAutoPlay();
            if (totalSlides <= 1 || isLightboxOpen() || !isGalleryVisible) return;
            autoPlay = setInterval(function () {
                if (isGalleryVisible && !isLightboxOpen()) {
                    changeSlide(1);
                }
            }, 5000);
        }

        function stopAutoPlay() {
            if (autoPlay) clearInterval(autoPlay);
            autoPlay = null;
        }

        // Jeda autoplay otomatis jika galeri sedang tidak terlihat di layar
        if ('IntersectionObserver' in window) {
            var galleryObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    isGalleryVisible = entry.isIntersecting;
                    if (isGalleryVisible && !isLightboxOpen()) {
                        startAutoPlay();
                    } else {
                        stopAutoPlay();
                    }
                });
            }, { threshold: 0.15 });
            galleryObserver.observe(galleryContainer);
        }

        startAutoPlay();
        galleryContainer.addEventListener('mouseenter', stopAutoPlay);
        galleryContainer.addEventListener('mouseleave', function () {
            if (!isLightboxOpen() && isGalleryVisible) startAutoPlay();
        });
    })();
</script>
@endsection
