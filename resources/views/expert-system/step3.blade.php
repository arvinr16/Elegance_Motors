@extends('layouts.front')
@section('title', 'Langkah 3: Tujuan Penggunaan — Sistem Pakar Elegance MOTORS')

@section('content')
<main class="relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 px-5 sm:px-8">
    <div class="max-w-3xl mx-auto">
        @include('expert-system.partials.progress', [
            'currentStep' => $currentStep,
            'progress' => $progress,
            'stepTitle' => 'Tujuan Penggunaan',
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
                Langkah 3 dari 5 &bull; Dapat Memilih Lebih dari Satu
            </span>
            <h1 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                Untuk apa mobil ini akan digunakan?
            </h1>
            <p class="text-sm sm:text-body-md text-on-surface-variant mb-8">
                Centang satu atau beberapa kebutuhan penggunaan sesuai aktivitas Anda, lalu tentukan tingkat keyakinannya pada masing-masing pilihan.
            </p>

            <form action="{{ route('es.step3.store') }}" method="POST" class="space-y-8">
                @csrf

                <div class="space-y-3.5">
                    @foreach($facts as $fact)
                        @php
                            $oldFacts = old('facts', array_keys($selectedFacts));
                            $isChecked = in_array($fact->code, $oldFacts, true);
                            $currentCf = old("cf_values.{$fact->code}", $selectedFacts[$fact->code] ?? '0.8');
                        @endphp
                        <div data-check-card="{{ $fact->code }}"
                            class="rounded-xl p-4 sm:p-5 border transition-all
                            {{ $isChecked ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                            <label class="flex items-start gap-3.5 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="facts[]"
                                    value="{{ $fact->code }}"
                                    data-fact-checkbox="{{ $fact->code }}"
                                    class="mt-1 w-4 h-4 rounded text-metallic-start border-outline-variant focus:ring-metallic-start"
                                    {{ $isChecked ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-headline-md text-base sm:text-lg font-bold text-primary">{{ $fact->label }}</span>
                                        <span class="font-label-sm text-[10px] px-2 py-0.5 rounded bg-surface-container-high text-outline">{{ $fact->code }}</span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $fact->description }}</p>
                                </div>
                            </label>

                            <div data-cf-wrap="{{ $fact->code }}"
                                class="{{ $isChecked ? 'flex' : 'hidden' }} flex-col sm:flex-row sm:items-center justify-between gap-2.5 mt-4 pt-3.5 border-t border-outline-variant/30 pl-0 sm:pl-7">
                                <label for="cf_{{ $fact->code }}" class="text-xs sm:text-sm font-semibold text-primary">
                                    Tingkat keyakinan kebutuhan ini:
                                </label>
                                <select
                                    name="cf_values[{{ $fact->code }}]"
                                    id="cf_{{ $fact->code }}"
                                    class="w-full sm:w-56 bg-surface-container-low border border-outline-variant rounded-lg text-sm text-primary py-2 px-3 focus:border-metallic-start focus:ring-1 focus:ring-metallic-start">
                                    @foreach($cfOptions as $val => $label)
                                        <option value="{{ $val }}" {{ (string) $currentCf === (string) $val ? 'selected' : '' }}>
                                            {{ $label }} (CF {{ $val }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <a href="{{ route('es.step2') }}" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Kembali ke Langkah 2
                    </a>
                    <button type="submit" class="metallic-cta px-8 py-3.5 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center">
                        Lanjut ke Langkah 4 &rarr;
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

        document.querySelectorAll('[data-fact-checkbox]').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                var code = checkbox.getAttribute('data-fact-checkbox');
                var card = document.querySelector('[data-check-card="' + code + '"]');
                var wrap = document.querySelector('[data-cf-wrap="' + code + '"]');
                if (checkbox.checked) {
                    card.classList.remove.apply(card.classList, idleCardClasses);
                    card.classList.add.apply(card.classList, activeCardClasses);
                    wrap.classList.remove('hidden');
                    wrap.classList.add('flex');
                } else {
                    card.classList.remove.apply(card.classList, activeCardClasses);
                    card.classList.add.apply(card.classList, idleCardClasses);
                    wrap.classList.add('hidden');
                    wrap.classList.remove('flex');
                }
            });
        });
    })();
</script>
@endpush
