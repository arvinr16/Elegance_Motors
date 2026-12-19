@extends('layouts.front')
@section('title', 'Langkah 5: Review Jawaban — Sistem Pakar Elegance MOTORS')

@section('content')
<main class="relative z-10 pt-24 sm:pt-28 pb-16 md:pb-24 px-5 sm:px-8">
    <div class="max-w-3xl mx-auto">
        @include('expert-system.partials.progress', [
            'currentStep' => $currentStep,
            'progress' => $progress,
            'stepTitle' => 'Konfirmasi & Review Jawaban',
        ])

        <div class="glass-card rounded-2xl p-6 sm:p-8 lg:p-10" data-reveal>
            <span class="font-label-sm text-xs text-metallic-start uppercase tracking-widest block mb-2">
                Langkah 5 dari 5 &bull; Konfirmasi Akhir
            </span>
            <h1 class="font-headline-md text-2xl sm:text-3xl font-bold text-primary mb-2">
                Periksa Kembali Pilihan Anda
            </h1>
            <p class="text-sm sm:text-body-md text-on-surface-variant mb-6">
                Pastikan seluruh kriteria kebutuhan di bawah ini sudah sesuai sebelum mesin Certainty Factor menyiapkan rekomendasi unit showroom untuk Anda.
            </p>

            <div class="rounded-xl border border-outline-variant/30 overflow-hidden mb-8">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[480px]">
                        <thead>
                            <tr class="bg-surface-container-high/70 border-b border-outline-variant/30 font-label-sm text-[11px] uppercase text-outline">
                                <th class="py-3 px-4">Kategori</th>
                                <th class="py-3 px-4">Pilihan Anda</th>
                                <th class="py-3 px-4">Keyakinan</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/20 text-sm">
                            @foreach($reviewItems as $item)
                                @php
                                    $editRoute = match($item['fact']->step_number) {
                                        1 => route('es.step1'),
                                        2 => route('es.step2'),
                                        3 => route('es.step3'),
                                        default => route('es.step4'),
                                    };
                                @endphp
                                <tr class="hover:bg-surface-container/40 transition-colors">
                                    <td class="py-3.5 px-4 font-semibold text-primary whitespace-nowrap">
                                        {{ $item['fact']->category }}
                                    </td>
                                    <td class="py-3.5 px-4 text-on-surface-variant">
                                        <span class="font-label-sm text-[10px] text-outline mr-1.5">[{{ $item['fact']->code }}]</span>
                                        {{ $item['fact']->label }}
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-label-sm bg-metallic-start/10 text-metallic-start border border-metallic-start/20">
                                            {{ $item['cf_label'] }} ({{ number_format((float) $item['cf_user'], 1) }})
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <a href="{{ $editRoute }}" class="font-label-sm text-xs text-metallic-start hover:underline uppercase font-bold">
                                            Ubah
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <form action="{{ route('es.review.store') }}" method="POST" class="space-y-8">
                @csrf

                <div class="rounded-xl p-5 sm:p-6 bg-surface-container/60 border border-outline-variant/30">
                    <h3 class="font-headline-md text-base sm:text-lg font-bold text-primary mb-1">Data Pelanggan (Opsional)</h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-4">
                        Isi nama dan nomor WhatsApp jika Anda ingin memudahkan pencarian arsip hasil konsultasi ini di kemudian hari.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="font-label-sm text-[11px] text-outline uppercase block mb-1.5">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                name="customer_name"
                                id="customer_name"
                                placeholder="Contoh: Budi Santoso"
                                value="{{ old('customer_name', $customerName) }}"
                                class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-2.5 px-3.5 text-sm">
                        </div>
                        <div>
                            <label for="customer_phone" class="font-label-sm text-[11px] text-outline uppercase block mb-1.5">
                                No. WhatsApp / Telepon
                            </label>
                            <input
                                type="text"
                                name="customer_phone"
                                id="customer_phone"
                                placeholder="Contoh: 081234567890"
                                value="{{ old('customer_phone', $customerPhone) }}"
                                class="w-full bg-surface-container-low border border-outline-variant focus:border-metallic-start focus:ring-1 focus:ring-metallic-start rounded-lg text-primary py-2.5 px-3.5 text-sm">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <a href="{{ route('es.step4') }}" class="px-6 py-3.5 rounded-lg border border-outline-variant hover:bg-surface-container-high text-primary text-xs font-label-sm uppercase tracking-wider font-bold text-center transition-colors">
                        &larr; Kembali ke Langkah 4
                    </a>
                    <button type="submit" class="metallic-cta px-8 py-4 rounded-lg text-xs font-label-sm uppercase tracking-widest text-white font-bold text-center inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">auto_awesome</span>
                        <span>Hitung &amp; Lihat Rekomendasi Mobil</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
