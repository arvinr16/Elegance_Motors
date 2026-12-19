@extends('layouts.front')
@section('title', 'Langkah 4: Prioritas Khusus — Sistem Pakar Elegance MOTORS')

@section('content')
<main class="relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 px-5 sm:px-8">
    <div class="max-w-3xl mx-auto">
        @include('expert-system.partials.progress', [
            'currentStep' => $currentStep,
            'progress' => $progress,
            'stepTitle' => 'Prioritas Khusus',
        ])

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <div>&bull; {{ $error }}</div>
                @endforeach
            </div>
        @endif

        @php
            $priorityFact = $facts->first();
            $currentChoice = old('include_f10', $usePriority ? 'yes' : 'no');
        @endphp

        <div class="glass-card rounded-2xl p-6 sm:p-8 lg:p-10" data-reveal>
            <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">
                Langkah 4 dari 5 &bull; Prioritas Tambahan
            </span>
            <h1 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                Apakah efisiensi bahan bakar (Irit BBM) menjadi prioritas penting bagi Anda?
            </h1>
            <p class="text-sm sm:text-body-md text-on-surface-variant mb-8">
                Pilihan ini membantu sistem menyesuaikan rekomendasi bagi Anda yang mengutamakan biaya operasional harian yang hemat.
            </p>

            <form action="{{ route('es.step4.store') }}" method="POST" class="space-y-8">
                @csrf

                <div class="space-y-3.5" role="radiogroup" aria-label="Prioritas Irit BBM">
                    <label data-priority-card="yes"
                        class="block rounded-xl p-4 sm:p-5 border cursor-pointer transition-all
                        {{ $currentChoice === 'yes' ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                        <div class="flex items-start gap-3.5">
                            <input
                                type="radio"
                                name="include_f10"
                                value="yes"
                                class="mt-1 w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                {{ $currentChoice === 'yes' ? 'checked' : '' }}
                                required>
                            <div class="flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-headline-md text-base sm:text-lg font-bold text-primary">
                                        Ya, {{ $priorityFact->label ?? 'Irit BBM' }} menjadi prioritas saya
                                    </span>
                                    <span class="font-label-sm text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-outline">F10</span>
                                </div>
                                <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
                                    {{ $priorityFact->description ?? 'Mengutamakan efisiensi konsumsi bahan bakar untuk penggunaan harian.' }}
                                </p>
                            </div>
                        </div>
                    </label>

                    <label data-priority-card="no"
                        class="block rounded-xl p-4 sm:p-5 border cursor-pointer transition-all
                        {{ $currentChoice === 'no' ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                        <div class="flex items-start gap-3.5">
                            <input
                                type="radio"
                                name="include_f10"
                                value="no"
                                class="mt-1 w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                {{ $currentChoice === 'no' ? 'checked' : '' }}
                                required>
                            <div class="flex-1">
                                <div class="font-headline-md text-base sm:text-lg font-bold text-primary">
                                    Tidak wajib / Lewati prioritas Irit BBM
                                </div>
                                <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
                                    Saya lebih mengutamakan faktor lain seperti performa mesin, kenyamanan kabin, atau kapasitas angkut.
                                </p>
                            </div>
                        </div>
                    </label>
                </div>

                <div id="priorityCfBox" class="{{ $currentChoice === 'yes' ? 'block' : 'hidden' }} rounded-xl p-5 bg-surface-container/60 border border-outline-variant/30">
                    <div class="text-sm font-bold text-primary mb-3">
                        Seberapa penting prioritas Irit BBM bagi Anda?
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
                                        {{ $isCfChecked ? 'checked' : '' }}>
                                    <span class="text-sm">{{ $label }}</span>
                                </span>
                                <span class="font-label-sm text-[11px] text-outline">CF {{ $val }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <a href="{{ route('es.step3') }}" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Kembali ke Langkah 3
                    </a>
                    <button type="submit" class="metallic-cta px-8 py-3.5 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center">
                        Lanjut ke Review Jawaban &rarr;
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
        var cfBox = document.getElementById('priorityCfBox');
        var activeCardClasses = ['border-metallic-start', 'bg-metallic-start/10', 'ring-1', 'ring-metallic-start/40'];
        var idleCardClasses = ['border-outline-variant/40', 'bg-surface-container-low/60'];

        document.querySelectorAll('[data-priority-card] input[type="radio"]').forEach(function (input) {
            input.addEventListener('change', function () {
                document.querySelectorAll('[data-priority-card]').forEach(function (c) {
                    c.classList.remove.apply(c.classList, activeCardClasses);
                    c.classList.add.apply(c.classList, idleCardClasses);
                });
                var card = input.closest('[data-priority-card]');
                card.classList.remove.apply(card.classList, idleCardClasses);
                card.classList.add.apply(card.classList, activeCardClasses);

                if (input.value === 'yes') {
                    cfBox.classList.remove('hidden');
                    cfBox.classList.add('block');
                } else {
                    cfBox.classList.add('hidden');
                    cfBox.classList.remove('block');
                }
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
