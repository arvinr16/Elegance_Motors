@extends('layouts.front')
@section('title', 'Konsultasi Pemilihan Mobil — Elegance MOTORS')

@push('styles')
<style>
    .es-step-panel {
        display: none;
        animation: esStepEnter 0.22s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .es-step-panel.is-active {
        display: block;
    }
    @keyframes esStepEnter {
        from { opacity: 0; transform: translate3d(0, 8px, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    /* Shimmer Text "Thinking..." dengan sapuan pita cahaya halus */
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
    @keyframes esOverlayEnter {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .es-overlay-show {
        animation: esOverlayEnter 0.24s ease-out both;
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
<main class="relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 px-5 sm:px-8">
    <div class="max-w-3xl mx-auto">

        {{-- Back link --}}
        <div class="mb-4 flex items-center justify-between">
            <a href="{{ route('es.landing') }}" class="inline-flex items-center gap-1.5 font-label-sm text-xs text-outline hover:text-primary transition-colors uppercase tracking-wider">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Beranda Konsultasi</span>
            </a>
            <a href="{{ route('es.history') }}" class="inline-flex items-center gap-1.5 font-label-sm text-xs text-outline hover:text-metallic-start transition-colors uppercase tracking-wider">
                <span class="material-symbols-outlined text-[16px]">history</span>
                <span>Riwayat</span>
            </a>
        </div>

        {{-- Instant Reactive Progress Bar --}}
        <div class="glass-panel rounded-2xl p-5 sm:p-6 mb-6" id="wizardProgressCard">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest" id="progressStepText">
                    Langkah 1 dari 5 — Rentang Budget
                </span>
                <span class="font-label-sm text-sm font-bold text-primary" id="progressPctText">20%</span>
            </div>

            <div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden mb-4">
                <div id="progressBarFill" class="h-full rounded-full transition-all duration-300"
                     style="width: 20%; background: var(--metallic-gradient);"></div>
            </div>

            <div class="grid grid-cols-5 gap-1.5 sm:gap-2.5">
                @php
                    $stepMeta = [
                        1 => ['num' => '01', 'label' => 'Budget'],
                        2 => ['num' => '02', 'label' => 'Penumpang'],
                        3 => ['num' => '03', 'label' => 'Tujuan'],
                        4 => ['num' => '04', 'label' => 'Prioritas'],
                        5 => ['num' => '05', 'label' => 'Review'],
                    ];
                @endphp
                @foreach($stepMeta as $num => $meta)
                    <button type="button" data-step-pill="{{ $num }}"
                            class="rounded-lg px-2 py-2 text-center border transition-colors cursor-pointer">
                        <div class="font-label-sm text-[10px] uppercase" data-pill-num>{{ $meta['num'] }}</div>
                        <div class="text-[11px] sm:text-xs truncate mt-0.5">{{ $meta['label'] }}</div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Validation Alert Box --}}
        <div id="wizardAlert" class="hidden mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px] shrink-0">error</span>
            <span id="wizardAlertMsg"></span>
        </div>

        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <div>&bull; {{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Unified Single-Submission Form (0ms step switching) --}}
        <form action="{{ route('es.submit-all') }}" method="POST" id="esUnifiedWizardForm">
            @csrf

            {{-- Step 1: Budget --}}
            <section class="es-step-panel is-active glass-card rounded-2xl p-6 sm:p-8 lg:p-10" data-panel="1">
                <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">
                    Langkah 1 dari 5 &bull; Anggaran Pembelian
                </span>
                <h1 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                    Berapa kisaran budget pembelian mobil Anda?
                </h1>
                <p class="text-sm sm:text-body-md text-on-surface-variant mb-7">
                    Pilih rentang anggaran yang paling sesuai dengan rencana Anda saat ini.
                </p>

                @php
                    $s1Selected = old('step1_fact', $draft['step1']['fact_code'] ?? null);
                    $s1Cf = (string) old('step1_cf', $draft['step1']['cf_user'] ?? '1.0');
                @endphp

                <div class="space-y-3 mb-7">
                    @foreach($step1Facts as $fact)
                        @php $checked = $s1Selected === $fact->code; @endphp
                        <label data-card-group="step1"
                               class="block rounded-xl p-4 sm:p-5 border cursor-pointer transition-colors {{ $checked ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                            <div class="flex items-start gap-3.5">
                                <input type="radio" name="step1_fact" value="{{ $fact->code }}"
                                       data-label="{{ $fact->label }}" data-category="{{ $fact->category }}"
                                       class="mt-1 w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                       {{ $checked ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <span class="font-headline-md text-base sm:text-lg font-bold text-primary block">{{ $fact->label }}</span>
                                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $fact->description }}</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="rounded-xl p-5 bg-surface-container/60 border border-outline-variant/30 mb-8">
                    <div class="text-sm font-bold text-primary mb-3">
                        Seberapa yakin Anda dengan kisaran budget di atas?
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($cfOptions as $val => $label)
                            @php $cfChecked = $s1Cf === (string) $val; @endphp
                            <label data-pill-group="step1_cf"
                                   class="flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer transition-colors {{ $cfChecked ? 'border-metallic-start bg-metallic-start/10 text-primary font-bold' : 'border-outline-variant/40 bg-surface-container-low/70 text-on-surface-variant hover:border-metallic-start/40' }}">
                                <input type="radio" name="step1_cf" value="{{ $val }}" data-cf-text="{{ $label }}"
                                       class="w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                       {{ $cfChecked ? 'checked' : '' }}>
                                <span class="text-sm">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                    <a href="{{ route('es.landing') }}" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Kembali
                    </a>
                    <button type="button" data-next-step="2" class="metallic-cta px-8 py-3.5 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center">
                        Lanjut ke Langkah 2 &rarr;
                    </button>
                </div>
            </section>

            {{-- Step 2: Kapasitas Penumpang --}}
            <section class="es-step-panel glass-card rounded-2xl p-6 sm:p-8 lg:p-10" data-panel="2">
                <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">
                    Langkah 2 dari 5 &bull; Kapasitas Kabin
                </span>
                <h2 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                    Berapa kapasitas penumpang yang biasanya Anda butuhkan?
                </h2>
                <p class="text-sm sm:text-body-md text-on-surface-variant mb-7">
                    Pilih kapasitas kabin sesuai jumlah anggota keluarga atau kebutuhan perjalanan Anda.
                </p>

                @php
                    $s2Selected = old('step2_fact', $draft['step2']['fact_code'] ?? null);
                    $s2Cf = (string) old('step2_cf', $draft['step2']['cf_user'] ?? '1.0');
                @endphp

                <div class="space-y-3 mb-7">
                    @foreach($step2Facts as $fact)
                        @php $checked = $s2Selected === $fact->code; @endphp
                        <label data-card-group="step2"
                               class="block rounded-xl p-4 sm:p-5 border cursor-pointer transition-colors {{ $checked ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                            <div class="flex items-start gap-3.5">
                                <input type="radio" name="step2_fact" value="{{ $fact->code }}"
                                       data-label="{{ $fact->label }}" data-category="{{ $fact->category }}"
                                       class="mt-1 w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                       {{ $checked ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <span class="font-headline-md text-base sm:text-lg font-bold text-primary block">{{ $fact->label }}</span>
                                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $fact->description }}</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="rounded-xl p-5 bg-surface-container/60 border border-outline-variant/30 mb-8">
                    <div class="text-sm font-bold text-primary mb-3">
                        Seberapa yakin Anda dengan kebutuhan kapasitas penumpang ini?
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($cfOptions as $val => $label)
                            @php $cfChecked = $s2Cf === (string) $val; @endphp
                            <label data-pill-group="step2_cf"
                                   class="flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer transition-colors {{ $cfChecked ? 'border-metallic-start bg-metallic-start/10 text-primary font-bold' : 'border-outline-variant/40 bg-surface-container-low/70 text-on-surface-variant hover:border-metallic-start/40' }}">
                                <input type="radio" name="step2_cf" value="{{ $val }}" data-cf-text="{{ $label }}"
                                       class="w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                       {{ $cfChecked ? 'checked' : '' }}>
                                <span class="text-sm">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                    <button type="button" data-prev-step="1" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Langkah 1
                    </button>
                    <button type="button" data-next-step="3" class="metallic-cta px-8 py-3.5 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center">
                        Lanjut ke Langkah 3 &rarr;
                    </button>
                </div>
            </section>

            {{-- Step 3: Tujuan Penggunaan --}}
            <section class="es-step-panel glass-card rounded-2xl p-6 sm:p-8 lg:p-10" data-panel="3">
                <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">
                    Langkah 3 dari 5 &bull; Dapat Memilih Lebih dari Satu
                </span>
                <h2 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                    Untuk apa mobil ini akan digunakan?
                </h2>
                <p class="text-sm sm:text-body-md text-on-surface-variant mb-7">
                    Centang satu atau beberapa kebutuhan penggunaan sesuai aktivitas sehari-hari Anda.
                </p>

                @php
                    $draftStep3 = $draft['step3'] ?? [];
                    $s3SelectedCodes = old('step3_facts', array_keys($draftStep3));
                @endphp

                <div class="space-y-3 mb-8">
                    @foreach($step3Facts as $fact)
                        @php
                            $isChecked = in_array($fact->code, $s3SelectedCodes, true);
                            $currentCf = (string) old("step3_cfs.{$fact->code}", $draftStep3[$fact->code] ?? '0.8');
                        @endphp
                        <div data-check-box="{{ $fact->code }}"
                             class="rounded-xl p-4 sm:p-5 border transition-colors {{ $isChecked ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                            <label class="flex items-start gap-3.5 cursor-pointer">
                                <input type="checkbox" name="step3_facts[]" value="{{ $fact->code }}"
                                       data-step3-check="{{ $fact->code }}"
                                       data-label="{{ $fact->label }}" data-category="{{ $fact->category }}"
                                       class="mt-1 w-4 h-4 rounded text-metallic-start border-outline-variant focus:ring-metallic-start"
                                       {{ $isChecked ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <span class="font-headline-md text-base sm:text-lg font-bold text-primary block">{{ $fact->label }}</span>
                                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $fact->description }}</p>
                                </div>
                            </label>

                            <div data-step3-cf-wrap="{{ $fact->code }}"
                                 class="{{ $isChecked ? 'flex' : 'hidden' }} flex-col sm:flex-row sm:items-center justify-between gap-2.5 mt-4 pt-3.5 border-t border-outline-variant/30 pl-0 sm:pl-7">
                                <label for="s3_cf_{{ $fact->code }}" class="text-xs sm:text-sm font-semibold text-primary">
                                    Seberapa sering / penting kebutuhan ini:
                                </label>
                                <select name="step3_cfs[{{ $fact->code }}]" id="s3_cf_{{ $fact->code }}"
                                        class="w-full sm:w-52 bg-surface-container-low border border-outline-variant rounded-lg text-sm text-primary py-2 px-3 focus:border-metallic-start focus:ring-1 focus:ring-metallic-start">
                                    @foreach($cfOptions as $val => $label)
                                        <option value="{{ $val }}" data-cf-text="{{ $label }}" {{ $currentCf === (string) $val ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                    <button type="button" data-prev-step="2" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Langkah 2
                    </button>
                    <button type="button" data-next-step="4" class="metallic-cta px-8 py-3.5 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center">
                        Lanjut ke Langkah 4 &rarr;
                    </button>
                </div>
            </section>

            {{-- Step 4: Prioritas Tambahan (Dinamis mengikuti fakta Step 4 dari Admin ES) --}}
            <section class="es-step-panel glass-card rounded-2xl p-6 sm:p-8 lg:p-10" data-panel="4">
                @php
                    $isMultiStep4 = $step4Facts->count() > 1;
                    $priorityFact = $step4Facts->first();
                    $priorityCode = $priorityFact->code ?? 'F10';
                    $draftStep4 = $draft['step4'] ?? [];
                    $s4Choice = old('include_f10', isset($draftStep4[$priorityCode]) ? 'yes' : 'no');
                    $s4Cf = (string) old('step4_cf', $draftStep4[$priorityCode] ?? '0.8');
                    $s4SelectedCodes = old('step4_facts', array_keys($draftStep4));
                @endphp

                <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">
                    Langkah 4 dari 5 &bull; Prioritas Tambahan
                </span>

                @if(!$isMultiStep4 && $priorityFact)
                    <h2 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                        Apakah {{ $priorityFact->label }} menjadi prioritas penting bagi Anda?
                    </h2>
                    <p class="text-sm sm:text-body-md text-on-surface-variant mb-7">
                        {{ $priorityFact->description ?: 'Membantu kami menyesuaikan rekomendasi kendaraan sesuai prioritas tambahan Anda.' }}
                    </p>

                    <input type="hidden" name="step4_fact" value="{{ $priorityCode }}">

                    <div class="space-y-3 mb-7">
                        <label data-card-group="step4"
                               class="block rounded-xl p-4 sm:p-5 border cursor-pointer transition-colors {{ $s4Choice === 'yes' ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                            <div class="flex items-start gap-3.5">
                                <input type="radio" name="include_f10" value="yes"
                                       data-f10-label="{{ $priorityFact->label }}"
                                       data-f10-category="{{ $priorityFact->category }}"
                                       class="mt-1 w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                       {{ $s4Choice === 'yes' ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <span class="font-headline-md text-base sm:text-lg font-bold text-primary block">
                                        Ya, {{ $priorityFact->label }} menjadi prioritas saya
                                    </span>
                                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
                                        {{ $priorityFact->description ?? 'Mengutamakan prioritas ini untuk rekomendasi kendaraan Anda.' }}
                                    </p>
                                </div>
                            </div>
                        </label>

                        <label data-card-group="step4"
                               class="block rounded-xl p-4 sm:p-5 border cursor-pointer transition-colors {{ $s4Choice === 'no' ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                            <div class="flex items-start gap-3.5">
                                <input type="radio" name="include_f10" value="no"
                                       class="mt-1 w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                       {{ $s4Choice === 'no' ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <span class="font-headline-md text-base sm:text-lg font-bold text-primary block">
                                        Tidak wajib / Fleksibel
                                    </span>
                                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
                                        Saya lebih mengutamakan performa mesin, kenyamanan kabin eksekutif, atau daya angkut.
                                    </p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div id="step4CfWrap" class="{{ $s4Choice === 'yes' ? 'block' : 'hidden' }} rounded-xl p-5 bg-surface-container/60 border border-outline-variant/30 mb-8">
                        <div class="text-sm font-bold text-primary mb-3">
                            Seberapa penting {{ $priorityFact->label }} bagi Anda?
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($cfOptions as $val => $label)
                                @php $cfChecked = $s4Cf === (string) $val; @endphp
                                <label data-pill-group="step4_cf"
                                       class="flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer transition-colors {{ $cfChecked ? 'border-metallic-start bg-metallic-start/10 text-primary font-bold' : 'border-outline-variant/40 bg-surface-container-low/70 text-on-surface-variant hover:border-metallic-start/40' }}">
                                    <input type="radio" name="step4_cf" value="{{ $val }}" data-cf-text="{{ $label }}"
                                           class="w-4 h-4 text-metallic-start border-outline-variant focus:ring-metallic-start"
                                           {{ $cfChecked ? 'checked' : '' }}>
                                    <span class="text-sm">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @elseif($isMultiStep4)
                    <h2 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                        Apakah ada prioritas tambahan yang Anda utamakan?
                    </h2>
                    <p class="text-sm sm:text-body-md text-on-surface-variant mb-7">
                        Opsional — centang satu atau beberapa prioritas tambahan di bawah ini, atau langsung lanjutkan jika fleksibel.
                    </p>

                    <div class="space-y-3 mb-8">
                        @foreach($step4Facts as $fact)
                            @php
                                $isChecked = in_array($fact->code, $s4SelectedCodes, true);
                                $currentCf = (string) old("step4_cfs.{$fact->code}", $draftStep4[$fact->code] ?? '0.8');
                            @endphp
                            <div data-check-box-s4="{{ $fact->code }}"
                                 class="rounded-xl p-4 sm:p-5 border transition-colors {{ $isChecked ? 'border-metallic-start bg-metallic-start/10 ring-1 ring-metallic-start/40' : 'border-outline-variant/40 bg-surface-container-low/60 hover:border-metallic-start/40' }}">
                                <label class="flex items-start gap-3.5 cursor-pointer">
                                    <input type="checkbox" name="step4_facts[]" value="{{ $fact->code }}"
                                           data-step4-check="{{ $fact->code }}"
                                           data-label="{{ $fact->label }}" data-category="{{ $fact->category }}"
                                           class="mt-1 w-4 h-4 rounded text-metallic-start border-outline-variant focus:ring-metallic-start"
                                           {{ $isChecked ? 'checked' : '' }}>
                                    <div class="flex-1">
                                        <span class="font-headline-md text-base sm:text-lg font-bold text-primary block">{{ $fact->label }}</span>
                                        @if($fact->description)
                                            <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $fact->description }}</p>
                                        @endif
                                    </div>
                                </label>

                                <div data-step4-cf-wrap="{{ $fact->code }}"
                                     class="{{ $isChecked ? 'flex' : 'hidden' }} flex-col sm:flex-row sm:items-center justify-between gap-2.5 mt-4 pt-3.5 border-t border-outline-variant/30 pl-0 sm:pl-7">
                                    <label for="s4_cf_{{ $fact->code }}" class="text-xs sm:text-sm font-semibold text-primary">
                                        Seberapa penting prioritas ini:
                                    </label>
                                    <select name="step4_cfs[{{ $fact->code }}]" id="s4_cf_{{ $fact->code }}"
                                            class="w-full sm:w-52 bg-surface-container-low border border-outline-variant rounded-lg text-sm text-primary py-2 px-3 focus:border-metallic-start focus:ring-1 focus:ring-metallic-start">
                                        @foreach($cfOptions as $val => $label)
                                            <option value="{{ $val }}" data-cf-text="{{ $label }}" {{ $currentCf === (string) $val ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-on-surface-variant mb-8">Tidak ada prioritas tambahan yang dikonfigurasi. Anda dapat langsung meninjau jawaban.</p>
                @endif

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                    <button type="button" data-prev-step="3" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Langkah 3
                    </button>
                    <button type="button" data-next-step="5" class="metallic-cta px-8 py-3.5 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center">
                        Tinjau Jawaban &rarr;
                    </button>
                </div>
            </section>

            {{-- Step 5: Review & Submit --}}
            <section class="es-step-panel glass-card rounded-2xl p-6 sm:p-8 lg:p-10" data-panel="5">
                <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">
                    Langkah 5 dari 5 &bull; Konfirmasi Akhir
                </span>
                <h2 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                    Periksa Kembali Pilihan Anda
                </h2>
                <p class="text-sm sm:text-body-md text-on-surface-variant mb-6">
                    Pastikan seluruh preferensi kebutuhan Anda sudah sesuai sebelum kami menampilkan rekomendasi unit showroom terbaik.
                </p>

                <div class="rounded-xl border border-outline-variant/30 overflow-hidden mb-7">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[440px]">
                            <thead>
                                <tr class="bg-surface-container-high/70 border-b border-outline-variant/30 font-label-sm text-[11px] uppercase text-outline">
                                    <th class="py-3 px-4">Aspek</th>
                                    <th class="py-3 px-4">Pilihan Anda</th>
                                    <th class="py-3 px-4">Keyakinan</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="liveReviewTableBody" class="divide-y divide-outline-variant/20 text-sm">
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-xl p-5 sm:p-6 bg-surface-container/60 border border-outline-variant/30 mb-8">
                    <h3 class="font-headline-md text-base sm:text-lg font-bold text-primary mb-1">Data Pelanggan (Opsional)</h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-4">
                        Isi nama dan nomor WhatsApp untuk memudahkan pencarian kembali hasil konsultasi Anda di halaman Riwayat.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="font-label-sm text-[11px] text-outline uppercase block mb-1.5">
                                Nama Lengkap
                            </label>
                            <input type="text" name="customer_name" id="customer_name"
                                   placeholder="Contoh: Budi Santoso"
                                   value="{{ old('customer_name', $draft['customer_name'] ?? '') }}"
                                   class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-2.5 px-3.5 text-sm">
                        </div>
                        <div>
                            <label for="customer_phone" class="font-label-sm text-[11px] text-outline uppercase block mb-1.5">
                                No. WhatsApp / Telepon
                            </label>
                            <input type="text" name="customer_phone" id="customer_phone"
                                   placeholder="Contoh: 081234567890"
                                   value="{{ old('customer_phone', $draft['customer_phone'] ?? '') }}"
                                   class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-2.5 px-3.5 text-sm">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                    <button type="button" data-prev-step="4" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Langkah 4
                    </button>
                    <button type="submit" id="btnSubmitWizard" class="metallic-cta px-8 py-4 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">directions_car</span>
                        <span>Lihat Rekomendasi Mobil</span>
                    </button>
                </div>
            </section>
        </form>
    </div>

    {{-- Shimmer Text "Thinking..." Loading Overlay on Submit --}}
    <div id="esLoadingOverlay" class="fixed inset-0 z-[200] hidden items-center justify-center bg-surface-dim/92 backdrop-blur-md px-5">
        <div class="glass-card rounded-3xl px-8 py-10 sm:px-12 sm:py-12 max-w-md w-full text-center shadow-2xl border border-outline-variant/40">
            <span class="font-label-sm text-[10px] uppercase tracking-[0.26em] text-metallic-start block mb-4">
                Elegance Car Advisor
            </span>
            <div class="mb-4">
                <span class="es-shimmer-text font-headline-md text-3xl sm:text-4xl font-extrabold tracking-tight select-none">
                    Thinking...
                </span>
            </div>
            <div class="es-shimmer-line h-[2px] w-36 mx-auto rounded-full mb-5"></div>
            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                Mencocokkan preferensi Anda dengan koleksi unit terbaik yang tersedia di showroom Elegance Motors.
            </p>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        var currentStep = {{ (int) ($initialStep ?? 1) }};
        var stepTitles = {
            1: 'Rentang Budget',
            2: 'Kapasitas Penumpang',
            3: 'Tujuan Penggunaan',
            4: 'Prioritas Efisiensi',
            5: 'Konfirmasi Pilihan'
        };
        var stepUrls = {
            1: '{{ route('es.step1') }}',
            2: '{{ route('es.step2') }}',
            3: '{{ route('es.step3') }}',
            4: '{{ route('es.step4') }}',
            5: '{{ route('es.review') }}'
        };

        var panels = document.querySelectorAll('[data-panel]');
        var pills = document.querySelectorAll('[data-step-pill]');
        var stepText = document.getElementById('progressStepText');
        var pctText = document.getElementById('progressPctText');
        var barFill = document.getElementById('progressBarFill');
        var alertBox = document.getElementById('wizardAlert');
        var alertMsg = document.getElementById('wizardAlertMsg');
        var form = document.getElementById('esUnifiedWizardForm');
        var overlay = document.getElementById('esLoadingOverlay');

        function showError(msg) {
            if (!alertBox || !alertMsg) return;
            alertMsg.textContent = msg;
            alertBox.classList.remove('hidden');
            alertBox.classList.add('flex');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function clearError() {
            if (!alertBox) return;
            alertBox.classList.add('hidden');
            alertBox.classList.remove('flex');
        }

        function validateUpTo(targetStep) {
            if (targetStep > 1) {
                var s1 = document.querySelector('input[name="step1_fact"]:checked');
                if (!s1) {
                    showError('Silakan pilih kisaran budget pembelian mobil Anda terlebih dahulu.');
                    return 1;
                }
            }
            if (targetStep > 2) {
                var s2 = document.querySelector('input[name="step2_fact"]:checked');
                if (!s2) {
                    showError('Silakan pilih kapasitas penumpang yang Anda butuhkan terlebih dahulu.');
                    return 2;
                }
            }
            if (targetStep > 3) {
                var s3 = document.querySelectorAll('input[name="step3_facts[]"]:checked');
                if (!s3 || s3.length === 0) {
                    showError('Pilih minimal satu tujuan penggunaan mobil pada Langkah 3.');
                    return 3;
                }
            }
            clearError();
            return targetStep;
        }

        function renderReviewTable() {
            var tbody = document.getElementById('liveReviewTableBody');
            if (!tbody) return;
            var rows = [];

            var s1 = document.querySelector('input[name="step1_fact"]:checked');
            var s1Cf = document.querySelector('input[name="step1_cf"]:checked');
            if (s1) {
                rows.push({
                    category: s1.getAttribute('data-category') || 'Budget',
                    label: s1.getAttribute('data-label') || '',
                    cf: s1Cf ? s1Cf.getAttribute('data-cf-text') : 'Sangat Yakin',
                    step: 1
                });
            }

            var s2 = document.querySelector('input[name="step2_fact"]:checked');
            var s2Cf = document.querySelector('input[name="step2_cf"]:checked');
            if (s2) {
                rows.push({
                    category: s2.getAttribute('data-category') || 'Penumpang',
                    label: s2.getAttribute('data-label') || '',
                    cf: s2Cf ? s2Cf.getAttribute('data-cf-text') : 'Sangat Yakin',
                    step: 2
                });
            }

            document.querySelectorAll('input[name="step3_facts[]"]:checked').forEach(function (cb) {
                var code = cb.value;
                var sel = document.getElementById('s3_cf_' + code);
                var cfTxt = sel && sel.options[sel.selectedIndex]
                    ? sel.options[sel.selectedIndex].getAttribute('data-cf-text')
                    : 'Cukup Yakin';
                rows.push({
                    category: cb.getAttribute('data-category') || 'Tujuan',
                    label: cb.getAttribute('data-label') || '',
                    cf: cfTxt,
                    step: 3
                });
            });

            var s4Checks = document.querySelectorAll('input[name="step4_facts[]"]:checked');
            if (s4Checks.length > 0) {
                s4Checks.forEach(function (cb) {
                    var code = cb.value;
                    var sel = document.getElementById('s4_cf_' + code);
                    var cfTxt = sel && sel.options[sel.selectedIndex]
                        ? sel.options[sel.selectedIndex].getAttribute('data-cf-text')
                        : 'Cukup Yakin';
                    rows.push({
                        category: cb.getAttribute('data-category') || 'Prioritas',
                        label: cb.getAttribute('data-label') || '',
                        cf: cfTxt,
                        step: 4
                    });
                });
            } else {
                var s4Yes = document.querySelector('input[name="include_f10"][value="yes"]:checked');
                if (s4Yes) {
                    var s4Cf = document.querySelector('input[name="step4_cf"]:checked');
                    rows.push({
                        category: s4Yes.getAttribute('data-f10-category') || 'Prioritas',
                        label: s4Yes.getAttribute('data-f10-label') || 'Irit BBM',
                        cf: s4Cf ? s4Cf.getAttribute('data-cf-text') : 'Cukup Yakin',
                        step: 4
                    });
                }
            }

            tbody.innerHTML = rows.map(function (r) {
                return '<tr class="hover:bg-surface-container/40 transition-colors">' +
                    '<td class="py-3.5 px-4 font-semibold text-primary whitespace-nowrap">' + r.category + '</td>' +
                    '<td class="py-3.5 px-4 text-on-surface-variant">' + r.label + '</td>' +
                    '<td class="py-3.5 px-4 whitespace-nowrap"><span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-label-sm bg-metallic-start/10 text-metallic-start border border-metallic-start/20">' + r.cf + '</span></td>' +
                    '<td class="py-3.5 px-4 text-right whitespace-nowrap"><button type="button" data-jump-step="' + r.step + '" class="font-label-sm text-xs text-metallic-start hover:underline uppercase font-bold">Ubah</button></td>' +
                    '</tr>';
            }).join('');

            tbody.querySelectorAll('[data-jump-step]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    goToStep(parseInt(btn.getAttribute('data-jump-step'), 10));
                });
            });
        }

        function updateProgressUI(step) {
            var pct = step * 20;
            if (stepText) stepText.textContent = 'Langkah ' + step + ' dari 5 — ' + (stepTitles[step] || '');
            if (pctText) pctText.textContent = pct + '%';
            if (barFill) barFill.style.width = pct + '%';

            pills.forEach(function (pill) {
                var num = parseInt(pill.getAttribute('data-step-pill'), 10);
                var numEl = pill.querySelector('[data-pill-num]');
                pill.className = 'rounded-lg px-2 py-2 text-center border transition-colors cursor-pointer ';
                if (num === step) {
                    pill.className += 'bg-metallic-start/15 border-metallic-start text-metallic-start font-bold';
                    if (numEl) numEl.textContent = '0' + num;
                } else if (num < step) {
                    pill.className += 'bg-emerald-500/10 border-emerald-500/30 text-emerald-600 dark:text-emerald-400 font-semibold';
                    if (numEl) numEl.textContent = '✓';
                } else {
                    pill.className += 'bg-surface-container/60 border-outline-variant/30 text-outline';
                    if (numEl) numEl.textContent = '0' + num;
                }
            });
        }

        function goToStep(targetStep) {
            var allowedStep = validateUpTo(targetStep);
            if (allowedStep !== targetStep) {
                targetStep = allowedStep;
            }

            currentStep = targetStep;
            panels.forEach(function (p) {
                var pNum = parseInt(p.getAttribute('data-panel'), 10);
                p.classList.toggle('is-active', pNum === currentStep);
            });

            if (currentStep === 5) {
                renderReviewTable();
            }

            updateProgressUI(currentStep);

            if (window.history && window.history.replaceState && stepUrls[currentStep]) {
                window.history.replaceState({}, '', stepUrls[currentStep]);
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Next / Prev / Step Pill buttons
        document.querySelectorAll('[data-next-step]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                goToStep(parseInt(btn.getAttribute('data-next-step'), 10));
            });
        });

        document.querySelectorAll('[data-prev-step]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                clearError();
                goToStep(parseInt(btn.getAttribute('data-prev-step'), 10));
            });
        });

        pills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                goToStep(parseInt(pill.getAttribute('data-step-pill'), 10));
            });
        });

        // Radio card visual state
        var activeCard = ['border-metallic-start', 'bg-metallic-start/10', 'ring-1', 'ring-metallic-start/40'];
        var idleCard = ['border-outline-variant/40', 'bg-surface-container-low/60'];

        ['step1', 'step2', 'step4'].forEach(function (group) {
            var cards = document.querySelectorAll('[data-card-group="' + group + '"]');
            cards.forEach(function (card) {
                var input = card.querySelector('input[type="radio"]');
                if (!input) return;
                input.addEventListener('change', function () {
                    clearError();
                    cards.forEach(function (c) {
                        c.classList.remove.apply(c.classList, activeCard);
                        c.classList.add.apply(c.classList, idleCard);
                    });
                    card.classList.remove.apply(card.classList, idleCard);
                    card.classList.add.apply(card.classList, activeCard);

                    if (group === 'step4') {
                        var wrap = document.getElementById('step4CfWrap');
                        if (wrap) {
                            wrap.classList.toggle('block', input.value === 'yes');
                            wrap.classList.toggle('hidden', input.value !== 'yes');
                        }
                    }
                });
            });
        });

        // Confidence pill visual state
        ['step1_cf', 'step2_cf', 'step4_cf'].forEach(function (group) {
            var labels = document.querySelectorAll('[data-pill-group="' + group + '"]');
            labels.forEach(function (lbl) {
                var input = lbl.querySelector('input[type="radio"]');
                if (!input) return;
                input.addEventListener('change', function () {
                    labels.forEach(function (l) {
                        l.classList.remove('border-metallic-start', 'bg-metallic-start/10', 'text-primary', 'font-bold');
                        l.classList.add('border-outline-variant/40', 'bg-surface-container-low/70', 'text-on-surface-variant');
                    });
                    lbl.classList.remove('border-outline-variant/40', 'bg-surface-container-low/70', 'text-on-surface-variant');
                    lbl.classList.add('border-metallic-start', 'bg-metallic-start/10', 'text-primary', 'font-bold');
                });
            });
        });

        // Step 3 multi-checkbox visual state
        document.querySelectorAll('[data-step3-check]').forEach(function (cb) {
            cb.addEventListener('change', function () {
                clearError();
                var code = cb.getAttribute('data-step3-check');
                var card = document.querySelector('[data-check-box="' + code + '"]');
                var wrap = document.querySelector('[data-step3-cf-wrap="' + code + '"]');
                if (cb.checked) {
                    card.classList.remove.apply(card.classList, idleCard);
                    card.classList.add.apply(card.classList, activeCard);
                    wrap.classList.remove('hidden');
                    wrap.classList.add('flex');
                } else {
                    card.classList.remove.apply(card.classList, activeCard);
                    card.classList.add.apply(card.classList, idleCard);
                    wrap.classList.add('hidden');
                    wrap.classList.remove('flex');
                }
            });
        });

        // Step 4 multi-checkbox visual state (aktif bila Admin menambah lebih dari 1 fakta di Step 4)
        document.querySelectorAll('[data-step4-check]').forEach(function (cb) {
            cb.addEventListener('change', function () {
                clearError();
                var code = cb.getAttribute('data-step4-check');
                var card = document.querySelector('[data-check-box-s4="' + code + '"]');
                var wrap = document.querySelector('[data-step4-cf-wrap="' + code + '"]');
                if (!card || !wrap) return;
                if (cb.checked) {
                    card.classList.remove.apply(card.classList, idleCard);
                    card.classList.add.apply(card.classList, activeCard);
                    wrap.classList.remove('hidden');
                    wrap.classList.add('flex');
                } else {
                    card.classList.remove.apply(card.classList, activeCard);
                    card.classList.add.apply(card.classList, idleCard);
                    wrap.classList.add('hidden');
                    wrap.classList.remove('flex');
                }
            });
        });

        // Tampilkan Shimmer Text "Thinking..." dengan durasi ideal sebelum submit ke server
        var isSubmittingWizard = false;
        if (form) {
            form.addEventListener('submit', function (e) {
                if (isSubmittingWizard) return;

                var valid = validateUpTo(5);
                if (valid !== 5) {
                    e.preventDefault();
                    goToStep(valid);
                    return;
                }

                e.preventDefault();
                isSubmittingWizard = true;

                var submitBtn = document.getElementById('btnSubmitWizard');
                if (submitBtn) submitBtn.disabled = true;

                if (overlay) {
                    overlay.classList.remove('hidden');
                    overlay.classList.add('flex', 'es-overlay-show');
                }

                var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                setTimeout(function () {
                    form.submit();
                }, reduceMotion ? 120 : 1050);
            });
        }

        // Initialize starting step
        goToStep(currentStep);
    })();
</script>
@endpush
