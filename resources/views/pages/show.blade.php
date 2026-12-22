@extends('layouts.front')
@section('title', $page->title . ' — Elegance MOTORS')

@section('content')
<main class="relative z-10 pt-16 sm:pt-20">
    <!-- Hero -->
    <section class="relative h-[42vh] sm:h-[55vh] min-h-[280px] sm:min-h-[380px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            @if($page->image)
                <div class="absolute inset-0 bg-gradient-to-b from-black/45 via-black/50 to-surface-dim z-10"></div>
                <img class="w-full h-full object-cover opacity-75 dark:opacity-50"
                     src="{{ Storage::url($page->image) }}"
                     alt="{{ $page->title }}">
            @else
                <div class="absolute inset-0 bg-gradient-to-b from-surface-container-high/70 via-surface-dim/80 to-surface-dim z-10"></div>
                <div class="w-full h-full bg-gradient-to-br from-surface-container-high to-surface-dim"></div>
            @endif
        </div>
        <div class="relative z-20 px-5 sm:px-8 lg:px-margin-desktop max-w-container-max w-full text-center" data-reveal>
            <h1 class="font-display-lg text-4xl sm:text-5xl lg:text-display-lg font-extrabold {{ $page->image ? 'text-white' : 'text-primary' }} mb-4 sm:mb-6 text-glow leading-tight uppercase">
                {{ $page->title }}
            </h1>
        </div>
    </section>

    <!-- Content -->
    <section class="py-12 md:py-20 lg:py-section-gap px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto" data-reveal>
        <div class="tilt-card glass-panel p-6 sm:p-10 lg:p-16 rounded-xl max-w-4xl mx-auto">
            <div class="prose dark:prose-invert max-w-none font-body-lg text-base sm:text-body-lg text-on-surface-variant leading-relaxed whitespace-pre-line">
                {{ $page->content }}
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="pb-16 md:pb-24 lg:pb-section-gap pt-4 px-5 sm:px-8 lg:px-margin-desktop max-w-container-max mx-auto" data-reveal>
        <div class="bg-surface-container-low dark:bg-surface-container p-8 sm:p-12 lg:p-16 rounded-2xl sm:rounded-3xl border border-outline-variant/40 dark:border-outline-variant/20 shadow-sm dark:shadow-none relative overflow-hidden text-center">
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-metallic-start/15 rounded-full blur-[90px] pointer-events-none"></div>
            <h2 class="font-headline-xl text-2xl sm:text-4xl lg:text-headline-xl font-bold text-primary mb-4 sm:mb-6 relative z-10">
                SIAP MERASAKAN LAYANAN ELEGANCE?
            </h2>
            <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant max-w-xl mx-auto mb-8 sm:mb-10 relative z-10">
                Bergabunglah dengan lingkaran eksklusif pemilik kami.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 sm:gap-6 relative z-10">
                <a href="{{ route('contact.index') }}"
                    class="metallic-cta px-8 sm:px-12 py-4 sm:py-5 text-white font-bold uppercase tracking-widest text-label-sm rounded-lg text-center">
                    Jadwalkan Konsultasi Privat
                </a>
                <a href="{{ route('cars.index') }}"
                    class="border border-outline px-8 sm:px-12 py-4 sm:py-5 text-primary font-bold uppercase tracking-widest text-label-sm rounded-lg hover:bg-surface-container-high transition-colors text-center">
                    Lihat Koleksi Mobil
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
