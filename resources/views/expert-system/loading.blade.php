@extends('layouts.front')
@section('title', 'Menyiapkan Rekomendasi Mobil — Elegance MOTORS')

@push('styles')
<style>
    .win-round-spinner {
        width: 72px;
        height: 72px;
        animation: winRotate 1.8s linear infinite;
    }
    .win-round-spinner .track {
        stroke: rgba(226, 54, 68, 0.16);
    }
    .win-round-spinner .arc {
        stroke: #e23644;
        stroke-linecap: round;
        animation: winDash 1.4s ease-in-out infinite;
    }
    @keyframes winRotate {
        100% { transform: rotate(360deg); }
    }
    @keyframes winDash {
        0% { stroke-dasharray: 1, 180; stroke-dashoffset: 0; }
        50% { stroke-dasharray: 100, 180; stroke-dashoffset: -35px; }
        100% { stroke-dasharray: 100, 180; stroke-dashoffset: -138px; }
    }
</style>
@endpush

@section('content')
<main class="relative z-10 min-h-[80vh] flex items-center justify-center pt-24 pb-16 px-5">
    <div class="w-full max-w-md">
        <div class="glass-card rounded-3xl p-8 sm:p-10 text-center shadow-2xl">
            <div class="flex justify-center mb-6">
                <svg class="win-round-spinner" viewBox="0 0 50 50" aria-hidden="true">
                    <circle class="track" cx="25" cy="25" r="20" fill="none" stroke-width="4"></circle>
                    <circle class="arc" cx="25" cy="25" r="20" fill="none" stroke-width="4"></circle>
                </svg>
            </div>

            <span class="font-label-sm text-xs text-metallic-start uppercase tracking-[0.2em] block mb-2">
                Elegance Motors Concierge
            </span>
            <h1 class="font-headline-md text-xl sm:text-2xl font-bold text-primary mb-2">
                Menyiapkan Rekomendasi Mobil...
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                Mencocokkan kebutuhan Anda dengan koleksi unit terbaik yang tersedia di showroom kami.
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
    setTimeout(function () {
        var f = document.getElementById('executeCfForm');
        if (f) f.submit();
    }, 650);
</script>
@endpush
