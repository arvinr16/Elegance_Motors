@extends('layouts.front')
@section('title', 'Menyiapkan Rekomendasi Mobil — Elegance MOTORS')

@push('styles')
<style>
    .es-shimmer-text {
        display: inline-block;
        background-image: linear-gradient(
            110deg,
            rgba(20, 20, 24, 0.34) 0%,
            rgba(20, 20, 24, 0.34) 36%,
            rgba(220, 38, 56, 0.95) 47%,
            rgba(20, 20, 24, 0.98) 51%,
            rgba(20, 20, 24, 0.34) 64%,
            rgba(20, 20, 24, 0.34) 100%
        );
        background-size: 260% 100%;
        background-position: 120% 0;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: esShimmerSweep 1.65s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    html.dark .es-shimmer-text {
        background-image: linear-gradient(
            110deg,
            rgba(228, 226, 227, 0.28) 0%,
            rgba(228, 226, 227, 0.28) 36%,
            rgba(255, 255, 255, 1) 49%,
            rgba(226, 54, 68, 0.92) 55%,
            rgba(228, 226, 227, 0.28) 66%,
            rgba(228, 226, 227, 0.28) 100%
        );
    }
    .es-shimmer-line {
        position: relative;
        overflow: hidden;
        background: rgb(var(--c-outline-variant) / 0.35);
    }
    .es-shimmer-line::after {
        content: "";
        position: absolute;
        inset: 0;
        width: 48%;
        background: linear-gradient(90deg, transparent, rgb(var(--c-metallic-start) / 0.95), transparent);
        transform: translate3d(-120%, 0, 0);
        animation: esShimmerBar 1.65s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    @keyframes esShimmerSweep {
        0% { background-position: 120% 0; }
        100% { background-position: -120% 0; }
    }
    @keyframes esShimmerBar {
        0% { transform: translate3d(-120%, 0, 0); }
        100% { transform: translate3d(260%, 0, 0); }
    }
    @media (prefers-reduced-motion: reduce) {
        .es-shimmer-text {
            animation: none;
            background: none;
            color: rgb(var(--c-primary));
        }
        .es-shimmer-line::after { animation: none; }
    }
</style>
@endpush

@section('content')
<main class="relative z-10 min-h-[80vh] flex items-center justify-center pt-24 pb-16 px-5">
    <div class="w-full max-w-md">
        <div class="glass-card rounded-3xl px-8 py-10 sm:px-12 sm:py-12 text-center shadow-2xl border border-outline-variant/40">
            <span class="font-label-sm text-[10px] text-metallic-start uppercase tracking-[0.26em] block mb-4">
                Elegance Car Advisor
            </span>
            <h1 class="mb-4">
                <span class="es-shimmer-text font-headline-md text-3xl sm:text-4xl font-extrabold tracking-tight select-none">
                    Thinking...
                </span>
            </h1>
            <div class="es-shimmer-line h-[2px] w-36 mx-auto rounded-full mb-5"></div>
            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                Mencocokkan preferensi Anda dengan koleksi unit terbaik yang tersedia di showroom kami.
            </p>

            <form action="{{ route('es.execute') }}" method="POST" id="executeCfForm" class="mt-5">
                @csrf
                <noscript>
                    <button type="submit" class="metallic-cta px-8 py-3.5 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold">
                        Lihat Hasil Rekomendasi
                    </button>
                </noscript>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        setTimeout(function () {
            var f = document.getElementById('executeCfForm');
            if (f) f.submit();
        }, reduceMotion ? 150 : 1150);
    })();
</script>
@endpush
