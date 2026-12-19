@extends('layouts.front')
@section('title', 'Langkah 1: Budget — Sistem Pakar Elegance MOTORS')

@section('content')
<main class="relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 px-5 sm:px-8">
    <div class="max-w-3xl mx-auto">
        @include('expert-system.partials.progress', [
            'currentStep' => $currentStep,
            'progress' => $progress,
            'stepTitle' => 'Rentang Budget',
        ])

        @if(session('warning'))
            <div class="mb-6 p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-700 dark:text-amber-300 text-sm flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[20px]">warning</span>
                <span>{{ session('warning') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <div>&bull; {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="glass-card rounded-2xl p-6 sm:p-8 lg:p-10" data-reveal>
            <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">
                Langkah 1 dari 5 &bull; Anggaran Pembelian
            </span>
            <h1 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                Berapa kisaran budget pembelian mobil Anda?
            </h1>
            <p class="text-sm sm:text-body-md text-on-surface-variant mb-8">
                Pilih rentang anggaran yang paling sesuai dengan rencana Anda, lalu tentukan tingkat keyakinan terhadap pilihan tersebut.
            </p>

            <form action="{{ route('es.step1.store') }}" method="POST" id="step1Form" class="space-y-8">
                @csrf

                <div class="space-y-3.5" role="radiogroup" aria-label="Pilihan Budget">
                    @foreach($facts as $fact)
                        @php $isChecked = old('fact_code', $selectedFact) === $fact->code; @endphp
                        <label data-radio-card
                            class="block rounded-xl p-4 sm:p-5 border cursor-pointer transition-all
                            {{ $isChecked ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                            <div class="flex items-start gap-3.5">
                                <input
                                    type="radio"
                                    name="fact_code"
                                    value="{{ $fact->code }}"
                                    class="mt-1 w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                    {{ $isChecked ? 'checked' : '' }}
                                    required>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-headline-md text-base sm:text-lg font-bold text-primary">{{ $fact->label }}</span>
                                        <span class="font-label-sm text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-outline">{{ $fact->code }}</span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $fact->description }}</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="rounded-xl p-5 bg-surface-container/60 border border-outline-variant/30">
                    <div class="text-sm font-bold text-primary mb-3">
                        Seberapa yakin Anda dengan kisaran budget di atas?
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($cfOptions as $val => $label)
                            @php $isCfChecked = (string) old('cf_user', $selectedCf) === (string) $val; @endphp
                            <label data-cf-card
                                class="flex items-center justify-between gap-2 p-3 rounded-lg border cursor-pointer transition-all
                                {{ $isCfChecked ? 'border-metallic-start bg-metallic-start/10 text-primary font-bold' : 'border-outline-variant/40 bg-surface-container-low/70 text-on-surface-variant hover:border-metallic-start/40' }}">
                                <span class="flex items-center gap-2.5">
                                    <input
                                        type="radio"
                                        name="cf_user"
                                        value="{{ $val }}"
                                        class="w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                        {{ $isCfChecked ? 'checked' : '' }}
                                        required>
                                    <span class="text-sm">{{ $label }}</span>
                                </span>
                                <span class="font-label-sm text-[11px] text-outline">CF {{ $val }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <a href="{{ route('es.landing') }}" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Beranda Konsultasi
                    </a>
                    <button type="submit" class="metallic-cta px-8 py-3.5 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center">
                        Lanjut ke Langkah 2 &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        var activeCardClasses = ['border-metallic-start', 'bg-metallic-start/10', 'ring-1', 'ring-metallic-start/40'];
        var idleCardClasses = ['border-outline-variant/40', 'bg-surface-container-low/60'];

        document.querySelectorAll('[data-radio-card] input[type="radio"]').forEach(function (input) {
            input.addEventListener('change', function () {
                document.querySelectorAll('[data-radio-card]').forEach(function (c) {
                    c.classList.remove.apply(c.classList, activeCardClasses);
                    c.classList.add.apply(c.classList, idleCardClasses);
                });
                var card = input.closest('[data-radio-card]');
                card.classList.remove.apply(card.classList, idleCardClasses);
                card.classList.add.apply(card.classList, activeCardClasses);
            });
        });

        document.querySelectorAll('[data-cf-card] input[type="radio"]').forEach(function (input) {
            input.addEventListener('change', function () {
                document.querySelectorAll('[data-cf-card]').forEach(function (c) {
                    c.classList.remove('border-metallic-start', 'bg-metallic-start/10', 'text-primary', 'font-bold');
                    c.classList.add('border-outline-variant/40', 'bg-surface-container-low/70', 'text-on-surface-variant');
                });
                var card = input.closest('[data-cf-card]');
                card.classList.remove('border-outline-variant/40', 'bg-surface-container-low/70', 'text-on-surface-variant');
                card.classList.add('border-metallic-start', 'bg-metallic-start/10', 'text-primary', 'font-bold');
            });
        });
    })();
</script>
@endpush
