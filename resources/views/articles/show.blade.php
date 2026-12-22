@extends('layouts.front')
@section('title', $article->title . ' — Elegance MOTORS')
@section('content')
<main class="relative z-10 pt-28 md:pt-32 pb-16 md:pb-24 lg:pb-section-gap">
    <article class="max-w-4xl mx-auto px-5 sm:px-8" data-reveal>
        <div class="mb-6 sm:mb-8">
            <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 font-label-sm text-xs text-outline hover:text-primary transition-colors uppercase tracking-wider mb-6">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                Semua Artikel
            </a>
            <div>
                <span class="font-label-sm text-label-sm text-metallic-start tracking-[0.2em] uppercase">
                    {{ $article->category->name }}
                </span>
            </div>
            <h1 class="font-headline-xl text-3xl sm:text-4xl lg:text-headline-xl font-bold text-primary mt-3 sm:mt-4 mb-4 sm:mb-6 leading-tight">
                {{ $article->title }}
            </h1>
            <div class="flex items-center gap-4 font-label-sm text-xs sm:text-label-sm text-outline">
                <span>{{ $article->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</span>
            </div>
        </div>

        <div class="relative rounded-xl overflow-hidden mb-8 sm:mb-12 aspect-video border border-outline-variant/20">
            <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}"
                class="w-full h-full object-cover" />
        </div>

        <div class="glass-panel rounded-2xl p-6 sm:p-10">
            <div class="prose dark:prose-invert max-w-none font-body-lg text-base sm:text-body-lg text-on-surface-variant leading-relaxed whitespace-pre-line">
                {{ $article->content }}
            </div>
        </div>
    </article>

    <!-- Related navigation -->
    <section class="max-w-4xl mx-auto px-5 sm:px-8 mt-12 sm:mt-16">
        <div class="flex justify-between items-center border-t border-outline-variant/20 pt-8">
            <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm sm:text-base text-primary font-bold hover:text-metallic-start transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
                Kembali ke Semua Artikel
            </a>
        </div>
    </section>
</main>
@endsection
