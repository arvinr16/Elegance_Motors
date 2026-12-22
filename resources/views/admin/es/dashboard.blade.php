@extends('admin.layouts.app')
@section('title', 'Ringkasan Sistem Pakar')
@section('page-title', 'Sistem Pakar Pemilihan Mobil (Certainty Factor)')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Sistem Pakar / Ringkasan</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Kontrol Penuh Basis Pengetahuan Sistem Pakar</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">
            Kelola segmen tipe mobil, fakta pertanyaan wizard, aturan inferensi &amp; bobot CF Pakar, serta audit riwayat konsultasi pelanggan secara kustom.
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('es.landing') }}" target="_blank" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
            <span>Lihat Halaman Publik</span>
        </a>
        <form action="{{ route('admin.es.reset-baseline') }}" method="POST"
              onsubmit="return confirm('Pulihkan 5 segmen mobil, 10 fakta, dan 32 aturan ke basis pengetahuan standar? Data mobil showroom dan riwayat konsultasi tidak akan dihapus.');">
            @csrf
            <button type="submit" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Reset Basis Standar</button>
        </form>
        <a href="{{ route('admin.es.rules.create') }}" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[17px]">add</span>
            <span>Tambah Aturan CF</span>
        </a>
    </div>
</div>

{{-- KPI Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
    <a href="{{ route('admin.es.car-types.index') }}" class="admin-card p-5 sm:p-6 block group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-lg bg-metallic-start/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-metallic-start text-[22px]">category</span>
            </div>
            <span class="font-mono text-xs text-outline">Hipotesis</span>
        </div>
        <div class="text-2xl sm:text-3xl font-display font-bold text-primary mb-1">{{ $totalCarTypes }}</div>
        <div class="text-xs text-on-surface-var group-hover:text-metallic-start transition-colors">Segmen Tipe Mobil &rarr;</div>
    </a>

    <a href="{{ route('admin.es.facts.index') }}" class="admin-card p-5 sm:p-6 block group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-lg bg-sky-500/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-sky-500 text-[22px]">quiz</span>
            </div>
            <span class="font-mono text-xs text-outline">Gejala / Fakta</span>
        </div>
        <div class="text-2xl sm:text-3xl font-display font-bold text-primary mb-1">{{ $totalFacts }}</div>
        <div class="text-xs text-on-surface-var group-hover:text-metallic-start transition-colors">Pertanyaan Wizard (4 Langkah) &rarr;</div>
    </a>

    <a href="{{ route('admin.es.rules.index') }}" class="admin-card p-5 sm:p-6 block group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-emerald-500 text-[22px]">account_tree</span>
            </div>
            <span class="font-mono text-xs text-outline">{{ $activeRules }} Aktif</span>
        </div>
        <div class="text-2xl sm:text-3xl font-display font-bold text-primary mb-1">{{ $totalRules }}</div>
        <div class="text-xs text-on-surface-var group-hover:text-metallic-start transition-colors">Aturan Inferensi CF Pakar &rarr;</div>
    </a>

    <a href="{{ route('admin.es.consultations.index') }}" class="admin-card p-5 sm:p-6 block group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-11 h-11 rounded-lg bg-amber-500/10 flex items-center justify-center">
                <span class="material-symbols-outlined text-amber-500 text-[22px]">history</span>
            </div>
            <span class="font-mono text-xs text-outline">Pelanggan</span>
        </div>
        <div class="text-2xl sm:text-3xl font-display font-bold text-primary mb-1">{{ $totalConsultations }}</div>
        <div class="text-xs text-on-surface-var group-hover:text-metallic-start transition-colors">Riwayat Konsultasi Tersimpan &rarr;</div>
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
    {{-- Segmen Mobil & Keterhubungan Showroom --}}
    <div class="xl:col-span-2 admin-card p-5 sm:p-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <h2 class="font-display font-semibold text-lg text-primary">Segmen Tipe Mobil &amp; Cakupan Aturan</h2>
                <p class="text-xs text-on-surface-var mt-0.5">Setiap segmen terhubung langsung ke stok unit showroom dan aturan Certainty Factor.</p>
            </div>
            <a href="{{ route('admin.es.car-types.index') }}" class="text-xs text-metallic-start hover:text-primary font-semibold shrink-0">Kelola Segmen &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[540px]">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Segmen Mobil</th>
                        <th class="text-center">Aturan CF</th>
                        <th class="text-center">Unit Tersedia</th>
                        <th class="text-center">Hasil Teratas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carTypes as $type)
                        <tr>
                            <td class="font-mono text-xs font-bold">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $type->badge_color ?? '#e23644' }}"></span>
                                    {{ $type->code }}
                                </span>
                            </td>
                            <td>
                                <div class="font-semibold text-primary">{{ $type->name }}</div>
                                <div class="text-xs text-outline">{{ $type->characteristics }}</div>
                            </td>
                            <td class="text-center font-mono text-xs font-bold text-primary">{{ $type->rules_count }}</td>
                            <td class="text-center">
                                <span class="badge-available font-mono text-[10px] px-2.5 py-0.5 rounded-full">
                                    {{ $type->available_cars_count }} / {{ $type->cars_count }} unit
                                </span>
                            </td>
                            <td class="text-center font-mono text-xs text-on-surface-var">{{ $type->consultations_count }}x</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-outline text-sm">Belum ada segmen tipe mobil.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sebaran Fakta Per Langkah Wizard --}}
    <div class="admin-card p-5 sm:p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-2 mb-4">
                <h2 class="font-display font-semibold text-lg text-primary">Struktur Pertanyaan Wizard</h2>
                <a href="{{ route('admin.es.facts.index') }}" class="text-xs text-metallic-start hover:text-primary font-semibold">Kelola &rarr;</a>
            </div>
            <p class="text-xs text-on-surface-var mb-5">
                Menambah atau mengubah fakta pada langkah 1–4 otomatis langsung tampil pada halaman konsultasi pelanggan.
            </p>

            @php
                $steps = [
                    1 => ['title' => 'Langkah 1 — Budget', 'mode' => 'Pilihan Tunggal (Radio)'],
                    2 => ['title' => 'Langkah 2 — Penumpang', 'mode' => 'Pilihan Tunggal (Radio)'],
                    3 => ['title' => 'Langkah 3 — Tujuan', 'mode' => 'Multi Pilihan (Checkbox)'],
                    4 => ['title' => 'Langkah 4 — Prioritas', 'mode' => 'Opsional / Multi Pilihan'],
                ];
            @endphp

            <div class="space-y-3">
                @foreach($steps as $num => $meta)
                    <div class="p-3.5 rounded-lg bg-surface-container-mid border border-outline-variant/30 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-primary truncate">{{ $meta['title'] }}</div>
                            <div class="text-[11px] text-outline">{{ $meta['mode'] }}</div>
                        </div>
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-full bg-metallic-start/10 text-metallic-start shrink-0">
                            {{ $factsByStep[$num] ?? 0 }} Fakta
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-outline-variant/30 flex gap-2">
            <a href="{{ route('admin.es.facts.create') }}" class="btn-metallic w-full py-2.5 text-xs text-center">+ Tambah Fakta Baru</a>
        </div>
    </div>
</div>

{{-- Konsultasi Terbaru --}}
<div class="admin-card p-5 sm:p-6">
    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h2 class="font-display font-semibold text-lg text-primary">Konsultasi Pelanggan Terbaru</h2>
            <p class="text-xs text-on-surface-var mt-0.5">Klik "Audit CF" untuk memeriksa rincian aturan dan perhitungan Certainty Factor secara lengkap.</p>
        </div>
        <a href="{{ route('admin.es.consultations.index') }}" class="text-xs text-metallic-start hover:text-primary font-semibold shrink-0">Lihat Semua &rarr;</a>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[640px]">
            <thead>
                <tr>
                    <th>Kode Sesi</th>
                    <th>Pelanggan</th>
                    <th>Rekomendasi Utama</th>
                    <th class="text-center">Kecocokan</th>
                    <th>Waktu</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentConsultations as $item)
                    <tr>
                        <td class="font-mono text-xs font-bold text-primary whitespace-nowrap">{{ $item->session_code }}</td>
                        <td>
                            <div class="font-medium text-primary">{{ $item->customer_name }}</div>
                            @if($item->customer_phone)
                                <div class="font-mono text-[11px] text-outline">{{ $item->customer_phone }}</div>
                            @endif
                        </td>
                        <td class="font-semibold text-primary">{{ $item->topCarType?->name ?? '—' }}</td>
                        <td class="text-center">
                            <span class="badge-available font-mono text-[11px] px-2.5 py-0.5 rounded-full font-bold">
                                {{ number_format($item->top_cf_percentage, 1) }}%
                            </span>
                        </td>
                        <td class="font-mono text-xs text-outline whitespace-nowrap">
                            {{ $item->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.es.consultations.show', $item) }}" class="btn-edit">Audit CF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-outline text-sm">Belum ada riwayat konsultasi pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
