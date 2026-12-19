@extends('layouts.front')
@section('title', 'Articles — Elegance MOTORS')
@section('content')
<main class="relative z-10 pt-28 md:pt-32 pb-16 md:pb-24 lg:pb-section-gap">
    <header class="max-w-container-max mx-auto px-5 sm:px-8 lg:px-margin-desktop mb-10 md:mb-16" data-reveal>
        <div class="flex flex-col gap-3 sm:gap-4">
            <span class="font-label-sm text-label-sm text-metallic-start tracking-[0.2em] uppercase">Insight &amp; Journal</span>
            <h1 class="font-headline-xl text-3xl sm:text-5xl lg:text-display-lg font-extrabold max-w-3xl leading-[1.1] text-primary">
                AUTOMOTIVE <br />EXCELLENCE
                <span class="text-outline">ARCHIVE</span>
            </h1>
            <p class="font-body-lg text-base sm:text-body-lg text-on-surface-variant max-w-2xl mt-2 sm:mt-4 leading-relaxed">
                Konten editorial eksklusif seputar perawatan, ulasan teknis, dan
                panduan gaya hidup premium untuk komunitas otomotif elite Indonesia.
            </p>
        </div>
    </header>

    <section class="max-w-container-max mx-auto px-5 sm:px-8 lg:px-margin-desktop">
        @if($articles->isEmpty())
        <div class="glass-panel rounded-xl p-10 sm:p-16 text-center text-on-surface-variant">
            Belum ada artikel yang dipublikasikan.
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-gutter">
            @foreach($articles as $index => $article)
            <article class="{{ $index === 0 ? 'md:col-span-12 lg:col-span-8' : 'md:col-span-6 lg:col-span-4' }} group"
                data-reveal data-reveal-delay="{{ ($index % 3) * 70 }}">
                <a href="{{ route('articles.show', $article->slug) }}"
                    class="tilt-card h-full bg-surface-container-low border border-outline-variant/20 hover:border-metallic-start/30 rounded-xl overflow-hidden flex flex-col cursor-pointer">
                    <div class="relative {{ $index === 0 ? 'h-56 sm:h-72 lg:h-[400px]' : 'h-52 sm:h-[240px]' }} overflow-hidden">
                        <img
                            alt="{{ $article->title }}"
                            loading="lazy"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            src="{{ Storage::url($article->image) }}" />
                        <div class="absolute top-4 left-4 sm:top-6 sm:left-6 flex gap-2">
                            <span class="font-label-sm text-[11px] sm:text-label-sm bg-surface-container-highest/90 px-3 py-1 rounded text-primary border border-outline-variant/30 backdrop-blur-md">
                                {{ strtoupper($article->category->name) }}
                            </span>
                        </div>
                    </div>
                    <div class="{{ $index === 0 ? 'p-5 sm:p-8' : 'p-5 sm:p-6' }} flex flex-col flex-grow">
                        <div class="flex items-center gap-4 mb-3 sm:mb-4 font-label-sm text-[11px] sm:text-label-sm text-outline">
                            <span>{{ $article->created_at->translatedFormat('d F Y') }}</span>
                        </div>
                        <h2 class="{{ $index === 0 ? 'font-headline-md text-xl sm:text-2xl lg:text-headline-md' : 'font-headline-md text-lg sm:text-[22px]' }} font-semibold text-primary mb-3 sm:mb-4 group-hover:text-metallic-start transition-colors leading-snug">
                            {{ $article->title }}
                        </h2>
                        <p class="text-on-surface-variant text-sm sm:text-body-md leading-relaxed {{ $index === 0 ? 'mb-6 flex-grow' : 'line-clamp-3' }}">
                            {{ Str::limit(strip_tags($article->content), $index === 0 ? 180 : 110) }}
                        </p>
                        @if($index === 0)
                        <div class="flex items-center text-primary text-xs sm:text-sm font-bold tracking-wider group-hover:translate-x-2 transition-transform">
                            READ ARTICLE
                            <span class="material-symbols-outlined ml-2 text-[18px]">arrow_forward</span>
                        </div>
                        @endif
                    </div>
                </a>
            </article>
            @endforeach
        </div>

        @if($articles->hasPages())
        <div class="mt-12 md:mt-16 flex justify-center overflow-x-auto [&_a]:text-on-surface-variant [&_span]:text-on-surface-variant">
            {{ $articles->links() }}
        </div>
        @endif
        @endif
    </section>
</main>
@endsection
