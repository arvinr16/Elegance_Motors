@extends('layouts.front')
@section('title', $car->name . ' — Elegance MOTORS')

@section('content')
<main class="relative z-10 pt-20">
    <!-- Hero Gallery Carousel -->
    <section class="px-margin-mobile md:px-margin-desktop py-12 max-w-container-max mx-auto">
        <div class="flex flex-col lg:flex-row gap-gutter">
            <!-- Gallery Carousel -->
            <div class="lg:w-2/3">
                @if($car->images->count() > 0)
                <!-- Main Image Display -->
                <div class="relative group rounded-xl overflow-hidden glass-card aspect-video mb-4"
                    data-total="{{ $car->images->count() }}">
                    @foreach($car->images as $index => $img)
                    <img id="gallery-img-{{ $index }}"
                        src="{{ $img->image_url }}"
                        alt="{{ $car->name }} - Foto {{ $index + 1 }}"
                        class="w-full h-full object-cover absolute inset-0 transition-opacity duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                        data-index="{{ $index }}">
                    @endforeach

                    <!-- Navigation Arrows -->
                    @if($car->images->count() > 1)
                    <button id="prevBtn" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-black/50 backdrop-blur-md text-white flex items-center justify-center hover:bg-metallic-start transition-all opacity-0 group-hover:opacity-100 z-10">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button id="nextBtn" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-black/50 backdrop-blur-md text-white flex items-center justify-center hover:bg-metallic-start transition-all opacity-0 group-hover:opacity-100 z-10">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                    @endif

                    <!-- Badges -->
                    <div class="absolute bottom-6 left-6 flex gap-3 z-10">
                        <span class="bg-surface-container-highest/80 backdrop-blur px-3 py-1 rounded-lg font-label-sm text-label-sm text-primary uppercase">{{ $car->brand->name }}</span>
                        <span class="{{ $car->status === 'available' ? 'bg-metallic-start' : 'bg-surface-container-highest' }} px-3 py-1 rounded-lg font-label-sm text-label-sm text-white uppercase">
                            {{ $car->status_label }}
                        </span>
                    </div>

                    <!-- Counter -->
                    @if($car->images->count() > 1)
                    <div class="absolute bottom-6 right-6 bg-black/50 backdrop-blur px-3 py-1 rounded-lg font-mono text-xs text-white z-10">
                        <span id="currentSlide">1</span> / {{ $car->images->count() }}
                    </div>
                    @endif
                </div>

                <!-- Thumbnail Strip -->
                @if($car->images->count() > 1)
                <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-thin">
                    @foreach($car->images as $index => $img)
                    <button data-slide-index="{{ $index }}"
                        id="thumb-{{ $index }}"
                        class="flex-shrink-0 w-24 h-16 rounded-lg overflow-hidden border-2 transition-all {{ $index === 0 ? 'border-metallic-start ring-2 ring-metallic-start/30' : 'border-transparent opacity-60 hover:opacity-100' }}">
                        <img src="{{ $img->image_url }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
                @else
                <!-- Fallback jika tidak ada galeri -->
                <div class="relative group rounded-xl overflow-hidden glass-card aspect-video mb-4">
                    <img src="{{ $car->primary_image_url }}" alt="{{ $car->name }}" class="w-full h-full object-cover">
                </div>
                @endif
            </div>

            <!-- Specs & Action -->
            <div class="lg:w-1/3 flex flex-col gap-6">
                <div class="glass-card p-8 rounded-xl border-l-4 border-l-metallic-start tilt-card">
                    <h1 class="font-headline-md text-headline-md text-primary mb-2">{{ $car->name }}</h1>
                    <p class="font-body-lg text-body-lg text-on-surface-variant mb-6">{{ $car->brand->name }} · {{ $car->year }}</p>
                    <div class="space-y-6">
                        <div class="flex justify-between items-end border-b border-outline-variant/30 pb-4">
                            <span class="font-label-sm text-label-sm text-outline uppercase tracking-widest">Harga</span>
                            <span class="font-headline-md text-headline-md text-primary font-bold">{{ $car->price_formatted }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-surface-container-high p-4 rounded-lg">
                                <span class="material-symbols-outlined text-metallic-start mb-2">directions_car</span>
                                <p class="text-on-surface-variant font-label-sm text-label-sm uppercase">Tahun</p>
                                <p class="text-primary font-bold">{{ $car->year }}</p>
                            </div>
                            <div class="bg-surface-container-high p-4 rounded-lg">
                                <span class="material-symbols-outlined text-metallic-start mb-2">settings</span>
                                <p class="text-on-surface-variant font-label-sm text-label-sm uppercase">Transmisi</p>
                                <p class="text-primary font-bold">{{ $car->transmission ?? 'N/A' }}</p>
                            </div>
                            <div class="bg-surface-container-high p-4 rounded-lg">
                                <span class="material-symbols-outlined text-metallic-start mb-2">speed</span>
                                <p class="text-on-surface-variant font-label-sm text-label-sm uppercase">Kilometer</p>
                                <p class="text-primary font-bold">{{ $car->mileage ? number_format($car->mileage,0,',','.') . ' km' : 'N/A' }}</p>
                            </div>
                            <div class="bg-surface-container-high p-4 rounded-lg">
                                <span class="material-symbols-outlined text-metallic-start mb-2">photo_camera</span>
                                <p class="text-on-surface-variant font-label-sm text-label-sm uppercase">Foto</p>
                                <p class="text-primary font-bold">{{ $car->images->count() }} foto</p>
                            </div>
                        </div>
                        <a href="{{ route('contact.index') }}" class="metallic-button w-full py-5 rounded-lg text-white font-bold flex items-center justify-center gap-3">
                            <span class="material-symbols-outlined">event_available</span>
                            BOOK TEST DRIVE
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Description -->
    <section class="px-margin-mobile md:px-margin-desktop py-section-gap max-w-container-max mx-auto">
        <h2 class="font-headline-xl text-headline-xl text-primary text-center mb-16 text-glow">Tentang Mobil Ini</h2>
        <div class="glass-card p-10 rounded-2xl tilt-card max-w-4xl mx-auto">
            <p class="text-on-surface-variant font-body-lg text-body-lg leading-relaxed whitespace-pre-line">{{ $car->description }}</p>
        </div>
    </section>

    <!-- Inquiry CTA -->
    <section class="bg-surface-container-low py-section-gap border-y border-outline-variant/20">
        <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto text-center">
            <h2 class="font-headline-xl text-headline-xl text-primary mb-6">Tertarik dengan {{ $car->name }}?</h2>
            <p class="text-on-surface-variant font-body-lg text-body-lg mb-10 max-w-xl mx-auto">
                Spesialis kami siap membantu Anda dengan penawaran khusus, pembiayaan, dan jadwal test drive pribadi.
            </p>
            <a href="{{ route('contact.index') }}" class="metallic-button px-12 py-5 rounded-lg text-white font-bold tracking-widest uppercase inline-block">
                Hubungi Kami Sekarang
            </a>
        </div>
    </section>
</main>

<script>
    // Ambil data dari HTML attributes (ANTI ERROR!)
    var galleryContainer = document.querySelector('.glass-card.aspect-video');
    var totalSlides = galleryContainer ? parseInt(galleryContainer.getAttribute('data-total')) : 0;
    var currentIdx = 0;

    function goToSlide(index) {
        // Hide semua gambar
        var allImages = document.querySelectorAll('[id^="gallery-img-"]');
        for (var i = 0; i < allImages.length; i++) {
            allImages[i].classList.remove('opacity-100');
            allImages[i].classList.add('opacity-0');
        }

        // Reset semua thumbnail
        var allThumbs = document.querySelectorAll('[id^="thumb-"]');
        for (var i = 0; i < allThumbs.length; i++) {
            allThumbs[i].classList.remove('border-metallic-start', 'ring-2', 'ring-metallic-start/30');
            allThumbs[i].classList.add('border-transparent', 'opacity-60');
        }

        // Tampilkan gambar yang dipilih
        var targetImg = document.getElementById('gallery-img-' + index);
        var targetThumb = document.getElementById('thumb-' + index);

        if (targetImg) {
            targetImg.classList.remove('opacity-0');
            targetImg.classList.add('opacity-100');
        }
        if (targetThumb) {
            targetThumb.classList.remove('border-transparent', 'opacity-60');
            targetThumb.classList.add('border-metallic-start', 'ring-2', 'ring-metallic-start/30');
        }

        currentIdx = index;
        var counter = document.getElementById('currentSlide');
        if (counter) counter.textContent = (index + 1).toString();
    }

    function changeSlide(dir) {
        var next = currentIdx + dir;
        if (next < 0) next = totalSlides - 1;
        if (next >= totalSlides) next = 0;
        goToSlide(next);
    }

    // Event Listeners untuk tombol panah
    var prevBtn = document.getElementById('prevBtn');
    var nextBtn = document.getElementById('nextBtn');
    if (prevBtn) prevBtn.addEventListener('click', function() {
        changeSlide(-1);
    });
    if (nextBtn) nextBtn.addEventListener('click', function() {
        changeSlide(1);
    });

    // Event Listeners untuk thumbnail
    var thumbButtons = document.querySelectorAll('[data-slide-index]');
    for (var i = 0; i < thumbButtons.length; i++) {
        thumbButtons[i].addEventListener('click', function() {
            var idx = parseInt(this.getAttribute('data-slide-index'));
            goToSlide(idx);
        });
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') changeSlide(-1);
        if (e.key === 'ArrowRight') changeSlide(1);
    });

    // Auto-play (geser otomatis setiap 5 detik)
    var autoPlay = setInterval(function() {
        changeSlide(1);
    }, 5000);
    var mainImage = document.querySelector('.glass-card.aspect-video');
    if (mainImage) {
        mainImage.addEventListener('mouseenter', function() {
            clearInterval(autoPlay);
        });
        mainImage.addEventListener('mouseleave', function() {
            autoPlay = setInterval(function() {
                changeSlide(1);
            }, 5000);
        });
    }
</script>
@endsection