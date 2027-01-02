@extends('admin.layouts.app')
@section('title', 'Ringkasan SPK — ' . $selectedPeriod->name)
@section('page-title', 'Ringkasan SPK Periode (TOPSIS)')

@section('content')
{{-- Bar Pemilih Periode & Manajemen Cepat --}}
@include('dss.partials.period-bar', [
    'targetRoute' => 'dss.dashboard',
    'extraParams' => [],
])

{{-- Executive Hero Banner untuk Periode Terpilih --}}
<section class="admin-card p-6 sm:p-8 mb-6 border-l-4 border-l-metallic-start relative overflow-hidden">
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-center relative z-10">
        <div class="xl:col-span-7">
            <div class="flex flex-wrap items-center gap-2 font-mono text-[11px] uppercase tracking-widest text-metallic-start mb-2">
                <span>Ringkasan SPK Periode</span>
                <span>&bull;</span>
                <span>{{ $selectedPeriod->name }}</span>
                <span>&bull;</span>
                <span class="{{ $selectedPeriod->isActive() ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                    {{ $selectedPeriod->status_label }}
                </span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-primary mb-2">
                Keputusan Mitra Asuransi — <span class="text-metallic-start">{{ $selectedPeriod->name }}</span>
            </h1>
            <p class="text-sm text-on-surface-var leading-relaxed mb-5 max-w-2xl">
                {{ $selectedPeriod->notes ?: 'Evaluasi objektif berbasis referensi OJK & performa layanan purna jual untuk menentukan perusahaan asuransi rekanan terbaik — menyeimbangkan profit komisi kemitraan dan reputasi layanan klaim pelanggan.' }}
            </p>
            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]">domain</span>
                    <span>Pilih di Master Asuransi</span>
                </a>
                <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'topsis']) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]">tune</span>
                    <span>Kustom Racikan</span>
                </a>
                <a href="{{ route('dss.reports.export-csv', ['period' => $selectedPeriod->id]) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]">download</span>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('dss.reports.print', ['period' => $selectedPeriod->id]) }}" target="_blank" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]">print</span>
                    <span>Cetak A4</span>
                </a>
            </div>
        </div>

        @if ($topPartner)
            <div class="xl:col-span-5">
                <div class="p-5 sm:p-6 rounded-xl bg-surface-container-mid border border-metallic-start/30">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="font-mono text-[10px] uppercase tracking-wider px-2.5 py-1 rounded-full bg-metallic-start text-white font-bold">
                            Juara #1 &bull; {{ $selectedPeriod->name }}
                        </span>
                        <span class="font-mono text-xs text-outline">Kode {{ $topPartner['code'] }}</span>
                    </div>
                    <div class="font-display text-xl sm:text-2xl font-bold text-primary mb-1">
                        {{ $topPartner['name'] }}
                    </div>
                    <p class="text-xs text-on-surface-var mb-4 leading-relaxed">
                        {{ $topPartner['tier_summary'] }}
                    </p>
                    <div class="pt-3 border-t border-outline-variant/30 flex items-end justify-between gap-4">
                        <div>
                            <div class="font-mono text-[10px] uppercase text-outline">Nilai Preferensi (V)</div>
                            <div class="font-display text-3xl font-bold text-metallic-start leading-tight">
                                {{ number_format($topPartner['preference'], 3) }}
                            </div>
                        </div>
                        <div class="text-right font-mono text-xs text-on-surface-var">
                            <div>D⁺: {{ number_format($topPartner['d_plus'], 4) }}</div>
                            <div>D⁻: {{ number_format($topPartner['d_minus'], 4) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="xl:col-span-5">
                <div class="p-5 sm:p-6 rounded-xl bg-surface-container-mid border border-outline-variant/40 text-center">
                    <span class="material-symbols-outlined text-3xl text-outline mb-2 block">inventory_2</span>
                    <div class="font-display font-bold text-primary mb-1">Racikan Periode Masih Kosong</div>
                    <p class="text-xs text-on-surface-var mb-4">Pilih perusahaan asuransi langsung dari Master Asuransi (nilai otomatis terisi) atau tambah penilaian manual.</p>
                    <div class="flex flex-wrap justify-center gap-2">
                        <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="btn-metallic px-4 py-2 text-xs inline-block">
                            Pilih dari Master Asuransi
                        </a>
                        <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-ghost px-4 py-2 text-xs font-semibold inline-block">
                            Penilaian Manual
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- KPI Summary Strip untuk Periode Terpilih --}}
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 mb-6">
    <div class="admin-card p-5">
        <div class="font-mono text-[11px] uppercase text-outline mb-1.5">Peringkat #1 &amp; Rata-Rata V</div>
        <div class="font-display text-xl font-bold text-primary truncate">{{ $topPartner['name'] ?? '—' }}</div>
        <div class="text-xs text-on-surface-var mt-1">
            V #1 = <strong class="text-metallic-start font-mono">{{ $topPartner ? number_format($topPartner['preference'], 3) : '0.000' }}</strong>
            &bull; Rata-rata = <strong class="text-primary font-mono">{{ number_format($avgPreference, 3) }}</strong>
        </div>
    </div>

    <div class="admin-card p-5">
        <div class="font-mono text-[11px] uppercase text-outline mb-1.5">Alternatif Asuransi</div>
        <div class="font-display text-2xl font-bold text-primary">
            {{ $activeAlternatives }} <span class="text-sm font-normal text-outline">/ {{ $totalAlternatives }}</span>
        </div>
        <div class="text-xs text-on-surface-var mt-1">Aktif dihitung pada periode {{ $selectedPeriod->name }}</div>
    </div>

    <div class="admin-card p-5">
        <div class="font-mono text-[11px] uppercase text-outline mb-1.5">Kriteria &amp; Total Bobot</div>
        <div class="font-display text-2xl font-bold text-primary">{{ $result['criteria']->count() }} Kriteria</div>
        <div class="text-xs text-on-surface-var mt-1">
            Total Bobot = <strong class="{{ abs(($result['total_weight'] ?? 0) - 1.0) <= 0.01 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">{{ number_format(($result['total_weight'] ?? 0) * 100, 1) }}%</strong>
        </div>
    </div>

    <div class="admin-card p-5">
        <div class="font-mono text-[11px] uppercase text-outline mb-1.5">Mitra Resmi Terpilih</div>
        <div class="font-display text-2xl font-bold {{ $selectedPeriod->isActive() ? 'text-emerald-600 dark:text-emerald-400' : 'text-primary' }}">
            {{ $officialPartnersCount }} Mitra
        </div>
        <div class="text-xs text-on-surface-var mt-1">
            {{ $selectedPeriod->isActive() ? 'Tampil aktif di Web Profile publik' : 'Tersimpan sebagai histori (periode tidak aktif)' }}
        </div>
    </div>
</section>

@if (!$result['is_valid'])
    <div class="p-5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-800 dark:text-amber-300 text-sm mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <span>{{ $result['error'] }}</span>
        <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-metallic px-4 py-2 text-xs shrink-0 text-center">
            Tambah Asuransi di Periode Ini
        </a>
    </div>
@else
    {{-- Top 3 Podium Rekomendasi --}}
    <section class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="font-display text-lg sm:text-xl font-bold text-primary">Top 3 Mitra Asuransi — {{ $selectedPeriod->name }}</h2>
                <p class="text-xs sm:text-sm text-on-surface-var">Kandidat prioritas tertinggi berdasarkan racikan bobot &amp; penilaian periode ini.</p>
            </div>
            <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives']) }}" class="btn-ghost px-4 py-2 text-xs font-semibold w-fit">
                Kustom Alternatif Periode Ini
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            @foreach ($topThree as $idx => $item)
                @php
                    $rankLabel = match ($idx) {
                        0 => 'Peringkat #1 • Utama',
                        1 => 'Peringkat #2 • Runner-Up',
                        default => 'Peringkat #3 • Prioritas',
                    };
                @endphp
                <div class="admin-card p-5 sm:p-6 flex flex-col {{ $idx === 0 ? 'border-metallic-start/40 ring-1 ring-metallic-start/20' : '' }}">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="font-mono text-[10px] uppercase px-2.5 py-1 rounded-full font-bold {{ $idx === 0 ? 'bg-metallic-start text-white' : 'bg-surface-container-high text-primary' }}">
                            {{ $rankLabel }}
                        </span>
                        <span class="font-mono text-xs text-outline">{{ $item['code'] }}</span>
                    </div>

                    <h3 class="font-display text-lg font-bold text-primary mb-1.5">{{ $item['name'] }}</h3>
                    <p class="text-xs text-on-surface-var leading-relaxed mb-4 flex-1">
                        {{ $item['alternative']->short_description ?: $item['tier_summary'] }}
                    </p>

                    <div class="p-3.5 rounded-xl bg-surface-container-mid border border-outline-variant/30 mb-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-mono text-[11px] text-outline">Nilai Preferensi (V)</span>
                            <span class="font-display text-lg font-bold text-metallic-start">
                                {{ number_format($item['preference'], 3) }}
                            </span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-surface-container-highest overflow-hidden">
                            <div class="h-full rounded-full bg-metallic-start" style="width: {{ min(100, round($item['preference'] * 100, 1)) }}%;"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
                        @foreach ($result['criteria'] as $crit)
                            @php $sc = (int) ($item['scores'][$crit->id] ?? 0); @endphp
                            <div class="text-center p-2 rounded-lg bg-surface-container-mid border border-outline-variant/25">
                                <div class="font-mono text-[10px] text-outline">{{ $crit->code }}</div>
                                <div class="font-display text-sm font-bold text-primary">{{ $sc }}/5</div>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('dss.alternatives.toggle-partner', $item['alternative']) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full py-2.5 px-4 rounded-lg text-xs font-bold transition-colors {{ $item['is_official_partner'] ? 'btn-metallic text-white' : 'btn-ghost' }}">
                            {{ $item['is_official_partner'] ? '★ Terpilih: Mitra Resmi Periode Ini' : '+ Tetapkan Mitra Resmi' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Baris Grafik Statistik 1: Bar Preferensi + Radar Top 3 --}}
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-6">
        <div class="admin-card p-5 sm:p-6 xl:col-span-7">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                <h2 class="font-display text-base sm:text-lg font-bold text-primary">Grafik Nilai Preferensi (V) — {{ $selectedPeriod->name }}</h2>
                <span class="font-mono text-[10px] px-2.5 py-0.5 rounded bg-surface-container-mid text-outline">{{ count($result['rankings']) }} Alternatif</span>
            </div>
            <p class="text-xs text-on-surface-var mb-4">Semakin mendekati 1.000, semakin optimal bagi bisnis &amp; layanan purna jual showroom.</p>
            <div class="relative h-[380px] sm:h-[420px]">
                <canvas id="topsisBarChart"></canvas>
            </div>
        </div>

        <div class="admin-card p-5 sm:p-6 xl:col-span-5 flex flex-col">
            <h2 class="font-display text-base sm:text-lg font-bold text-primary">Komparasi Profil Top 3 Mitra</h2>
            <p class="text-xs text-on-surface-var mb-4">Perbandingan skor per kriteria (skala 1–5) pada periode {{ $selectedPeriod->name }}.</p>
            <div class="relative h-[280px] sm:h-[310px]">
                <canvas id="topsisRadarChart"></canvas>
            </div>
            <div class="flex flex-wrap gap-1.5 mt-4">
                @foreach ($result['criteria'] as $crit)
                    <span class="font-mono text-[10px] px-2.5 py-1 rounded bg-surface-container-mid border border-outline-variant/30 text-on-surface-var">
                        <strong class="text-primary">{{ $crit->code }}</strong>: {{ $crit->name }} ({{ number_format(($result['weights'][$crit->id] ?? $crit->weight) * 100, 0) }}%)
                    </span>
                @endforeach
            </div>
            <div class="mt-3 p-3 rounded-lg bg-metallic-start/10 border border-metallic-start/20 text-xs text-on-surface-var">
                <strong class="text-primary">Catatan Privasi B2B:</strong> Data komisi (<code>C3</code>) bersifat internal Admin/Owner dan otomatis disembunyikan dari tampilan publik Web Profile.
            </div>
        </div>
    </section>

    {{-- Baris Grafik Statistik 2: Distribusi Bobot & Kategori + Tren Antar Periode --}}
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-6">
        <div class="admin-card p-5 sm:p-6 xl:col-span-5 flex flex-col justify-between">
            <div>
                <h2 class="font-display text-base sm:text-lg font-bold text-primary">Komposisi Bobot &amp; Sebaran Rekomendasi</h2>
                <p class="text-xs text-on-surface-var mb-4">Proporsi bobot racikan periode {{ $selectedPeriod->name }} beserta distribusi kategori hasil.</p>
                <div class="relative h-[220px] mb-5">
                    <canvas id="weightDoughnutChart"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2.5 pt-3 border-t border-outline-variant/30">
                <div class="p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20">
                    <div class="font-mono text-[10px] text-emerald-700 dark:text-emerald-400 uppercase">Sangat Direkom.</div>
                    <div class="font-display text-xl font-bold text-primary mt-0.5">{{ $tierCounts['priority'] }}</div>
                </div>
                <div class="p-3 rounded-lg bg-sky-500/10 border border-sky-500/20">
                    <div class="font-mono text-[10px] text-sky-700 dark:text-sky-400 uppercase">Direkomendasikan</div>
                    <div class="font-display text-xl font-bold text-primary mt-0.5">{{ $tierCounts['recommended'] }}</div>
                </div>
                <div class="p-3 rounded-lg bg-amber-500/10 border border-amber-500/20">
                    <div class="font-mono text-[10px] text-amber-700 dark:text-amber-300 uppercase">Dipertimbangkan</div>
                    <div class="font-display text-xl font-bold text-primary mt-0.5">{{ $tierCounts['consider'] }}</div>
                </div>
                <div class="p-3 rounded-lg bg-red-500/10 border border-red-500/20">
                    <div class="font-mono text-[10px] text-red-700 dark:text-red-400 uppercase">Kurang Direkom.</div>
                    <div class="font-display text-xl font-bold text-primary mt-0.5">{{ $tierCounts['warning'] }}</div>
                </div>
            </div>
        </div>

        <div class="admin-card p-5 sm:p-6 xl:col-span-7 flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                <h2 class="font-display text-base sm:text-lg font-bold text-primary">Statistik Tren Keputusan Antar Periode</h2>
                <span class="font-mono text-[10px] px-2.5 py-0.5 rounded bg-surface-container-mid text-outline">{{ count($periodSummaries) }} Periode Tersimpan</span>
            </div>
            <p class="text-xs text-on-surface-var mb-4">Perbandingan skor preferensi tertinggi (Juara #1) dan rata-rata skor V dari waktu ke waktu.</p>
            <div class="relative flex-1 min-h-[260px] sm:min-h-[300px]">
                <canvas id="periodTrendChart"></canvas>
            </div>
        </div>
    </section>
@endif

{{-- Riwayat Seluruh Periode Keputusan Owner --}}
<section class="admin-card overflow-hidden mb-6">
    <div class="p-5 sm:p-6 border-b border-outline-variant/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-lg font-bold text-primary">Riwayat Periode Keputusan SPK Owner</h2>
            <p class="text-xs text-on-surface-var">Pilih periode mana saja (misal November 2026 vs Desember 2026) untuk melihat histori racikan, grafik, atau mengubah statusnya.</p>
        </div>
        <button type="button" onclick="openCreatePeriodModal()" class="btn-metallic px-4 py-2 text-xs inline-flex items-center gap-1.5 w-fit">
            <span class="material-symbols-outlined text-[16px]">add</span>
            <span>Tambah Periode Baru</span>
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[860px]">
            <thead>
                <tr>
                    <th>Periode Keputusan</th>
                    <th class="text-center">Status</th>
                    <th>Juara #1 Periode</th>
                    <th class="text-right">Skor V #1</th>
                    <th class="text-center">Alternatif</th>
                    <th>Mitra Resmi Terpilih</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($periodSummaries as $summary)
                    @php
                        $p = $summary['period'];
                        $isViewing = $p->id === $selectedPeriod->id;
                    @endphp
                    <tr class="{{ $isViewing ? 'bg-metallic-start/5' : '' }}">
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="font-display font-bold text-primary">{{ $p->name }}</span>
                                @if ($isViewing)
                                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Sedang Dilihat</span>
                                @endif
                            </div>
                            @if ($p->notes)
                                <div class="text-xs text-on-surface-var mt-0.5">{{ \Illuminate\Support\Str::limit($p->notes, 75) }}</div>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('dss.periods.toggle-status', $p) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        title="Klik untuk mengubah status Aktif / Tidak Aktif"
                                        class="font-mono text-[10px] px-3 py-1 rounded-full cursor-pointer font-bold transition-colors {{ $p->isActive() ? 'badge-available' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30 hover:bg-emerald-500/15 hover:text-emerald-600' }}">
                                    {{ $p->status_label }}
                                </button>
                            </form>
                        </td>
                        <td>
                            @if ($summary['top_name'])
                                <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold mr-1">{{ $summary['top_code'] }}</span>
                                <span class="font-semibold text-primary">{{ $summary['top_name'] }}</span>
                            @else
                                <span class="text-xs text-outline">Belum ada data</span>
                            @endif
                        </td>
                        <td class="text-right font-mono text-xs font-bold text-metallic-start">
                            {{ $summary['is_valid'] ? number_format($summary['top_preference'], 3) : '—' }}
                        </td>
                        <td class="text-center font-mono text-xs text-on-surface-var">
                            {{ $summary['active_alternatives_count'] }}/{{ $summary['total_alternatives_count'] }}
                        </td>
                        <td>
                            @if (!empty($summary['official_partner_names']))
                                <div class="flex flex-wrap gap-1">
                                    @foreach (array_slice($summary['official_partner_names'], 0, 3) as $partnerName)
                                        <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-mid border border-outline-variant/30 text-primary">
                                            {{ $partnerName }}
                                        </span>
                                    @endforeach
                                    @if (count($summary['official_partner_names']) > 3)
                                        <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-mid text-outline">
                                            +{{ count($summary['official_partner_names']) - 3 }}
                                        </span>
                                    @endif
                                </div>
                            @else
                                <span class="text-xs text-outline">Belum dipilih</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end flex-wrap gap-1.5">
                                @if (!$isViewing)
                                    <a href="{{ route('dss.dashboard', ['period' => $p->id]) }}" class="btn-edit">Lihat</a>
                                @endif
                                <a href="{{ route('dss.custom', ['period' => $p->id, 'tab' => 'topsis']) }}" class="btn-edit">Edit Data Periode</a>
                                <button type="button"
                                        onclick="openClonePeriodModal(this)"
                                        data-url="{{ route('dss.periods.clone', $p) }}"
                                        data-name="{{ $p->name }}"
                                        class="btn-edit cursor-pointer"
                                        title="Salin racikan periode ini ke periode baru">
                                    Duplikasi
                                </button>
                                <button type="button"
                                        onclick="openEditPeriodModal(this)"
                                        data-url="{{ route('dss.periods.update', $p) }}"
                                        data-name="{{ $p->name }}"
                                        data-year="{{ $p->year }}"
                                        data-month="{{ $p->month ?? '' }}"
                                        data-status="{{ $p->status }}"
                                        data-notes="{{ $p->notes ?? '' }}"
                                        class="btn-edit cursor-pointer">
                                    Edit Info Periode
                                </button>
                                @if (!$p->isActive() && $periods->count() > 1)
                                    <button type="button"
                                            class="btn-danger"
                                            data-url="{{ route('dss.periods.destroy', $p) }}"
                                            data-message='Yakin ingin menghapus periode "{{ $p->name }}" beserta seluruh racikan kriteria & alternatif asuransinya? Tindakan ini tidak dapat dibatalkan.'
                                            onclick="confirmDelete(this.dataset.url, this.dataset.message)">
                                        Hapus
                                    </button>
                                @else
                                    <button type="button"
                                            disabled
                                            title="{{ $p->isActive() ? 'Nonaktifkan periode terlebih dahulu sebelum menghapus' : 'Minimal harus tersisa 1 periode' }}"
                                            class="btn-edit opacity-45 cursor-not-allowed">
                                        Hapus
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- Tabel Peringkat Lengkap Seluruh Alternatif Periode Terpilih --}}
@if ($result['is_valid'])
    <section class="admin-card overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-lg font-bold text-primary">Peringkat Lengkap Alternatif — {{ $selectedPeriod->name }}</h2>
                <p class="text-xs text-on-surface-var">Urutan keputusan final berdasarkan perhitungan TOPSIS real-time periode ini.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'topsis']) }}" class="btn-ghost px-3.5 py-2 text-xs font-semibold">Audit 6 Tahap TOPSIS</a>
                <a href="{{ route('dss.reports.index', ['period' => $selectedPeriod->id]) }}" class="btn-metallic px-4 py-2 text-xs">Arsipkan Snapshot</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[920px]">
                <thead>
                    <tr>
                        <th class="text-center">Rank</th>
                        <th>Kode</th>
                        <th>Perusahaan Asuransi</th>
                        @foreach ($result['criteria'] as $crit)
                            <th class="text-center" title="{{ $crit->name }}">
                                {{ $crit->code }} ({{ number_format($result['weights'][$crit->id] * 100, 0) }}%)
                            </th>
                        @endforeach
                        <th class="text-right">D⁺</th>
                        <th class="text-right">D⁻</th>
                        <th>Nilai Preferensi (V)</th>
                        <th>Kategori</th>
                        <th class="text-center">Mitra Resmi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result['rankings'] as $row)
                        <tr>
                            <td class="text-center font-mono font-bold">
                                @if ($row['rank'] === 1)
                                    <span class="px-2.5 py-0.5 rounded-full bg-metallic-start text-white text-xs">#1</span>
                                @elseif ($row['rank'] <= 3)
                                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container-highest text-primary text-xs">#{{ $row['rank'] }}</span>
                                @else
                                    <span class="text-outline text-xs">#{{ $row['rank'] }}</span>
                                @endif
                            </td>
                            <td class="font-mono text-xs font-bold text-primary">{{ $row['code'] }}</td>
                            <td>
                                <div class="font-semibold text-primary">{{ $row['name'] }}</div>
                                @if ($row['alternative']->ojk_verified)
                                    <span class="inline-block font-mono text-[10px] px-2 py-0.5 rounded bg-sky-500/10 text-sky-600 dark:text-sky-400 border border-sky-500/20 mt-0.5">
                                        Terdaftar OJK
                                    </span>
                                @endif
                            </td>
                            @foreach ($result['criteria'] as $crit)
                                @php $score = (int) ($row['scores'][$crit->id] ?? 0); @endphp
                                <td class="text-center font-mono text-xs font-bold">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg {{ $score >= 4 ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : ($score === 3 ? 'bg-surface-container-high text-primary' : 'bg-red-500/15 text-red-600 dark:text-red-400') }}">
                                        {{ $score }}
                                    </span>
                                </td>
                            @endforeach
                            <td class="text-right font-mono text-xs text-outline">{{ number_format($row['d_plus'], 4) }}</td>
                            <td class="text-right font-mono text-xs text-outline">{{ number_format($row['d_minus'], 4) }}</td>
                            <td class="min-w-[150px]">
                                <div class="flex items-center justify-between text-xs font-mono mb-1">
                                    <span class="font-bold {{ $row['rank'] <= 3 ? 'text-metallic-start' : 'text-primary' }}">
                                        {{ number_format($row['preference'], 3) }}
                                    </span>
                                    <span class="text-outline">{{ number_format($row['preference'] * 100, 1) }}%</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-surface-container-highest overflow-hidden">
                                    <div class="h-full rounded-full {{ $row['rank'] === 1 ? 'bg-metallic-start' : ($row['preference'] >= 0.65 ? 'bg-emerald-500' : 'bg-outline') }}"
                                         style="width: {{ min(100, round($row['preference'] * 100, 1)) }}%;"></div>
                                </div>
                            </td>
                            <td>
                                <span class="{{ $row['preference'] >= 0.65 ? 'badge-available' : 'badge-sold' }} font-mono text-[10px] px-2.5 py-0.5 rounded-full">
                                    {{ $row['tier_label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('dss.alternatives.toggle-partner', $row['alternative']) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            title="Klik untuk mengubah status Mitra Resmi pada periode ini"
                                            class="font-mono text-[11px] px-3 py-1 rounded-full transition-colors cursor-pointer {{ $row['is_official_partner'] ? 'bg-metallic-start text-white font-bold' : 'bg-surface-container-high text-on-surface-var hover:text-primary' }}">
                                        {{ $row['is_official_partner'] ? '★ Mitra Resmi' : '☆ Kandidat' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif

{{-- Modal Buat & Edit Periode --}}
@include('dss.partials.period-modals', ['periodRedirectTo' => 'dashboard'])
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    (function () {
        if (typeof Chart === 'undefined') return;

        var rawBarLabels = @json($chartLabels);
        var rawBarScores = @json($chartScores);
        var rawBarColors = @json($chartColors);
        var rawRadarLabels = @json($radarLabels);
        var rawRadarDatasets = @json($radarDatasets);
        var rawWeightLabels = @json($weightChartLabels);
        var rawWeightValues = @json($weightChartValues);
        var rawWeightColors = @json($weightChartColors);
        var rawTrendLabels = @json($trendLabels);
        var rawTrendTopScores = @json($trendTopScores);
        var rawTrendAvgScores = @json($trendAvgScores);
        var rawTrendTopNames = @json($trendTopNames);

        var barChartInstance = null;
        var radarChartInstance = null;
        var weightChartInstance = null;
        var trendChartInstance = null;

        function buildCompactBarLabel(lbl) {
            var parts = lbl.split(' - ');
            var code = parts[0] || '';
            var name = (parts[1] || lbl).replace(/^Asuransi\s+/i, '');
            var shortName = name.length > 12 ? name.slice(0, 11) + '…' : name;
            return code + ' ' + shortName;
        }

        function buildRadarLabels(mobile) {
            return rawRadarLabels.map(function (lbl) {
                var parts = lbl.split(': ');
                var code = parts[0] || lbl;
                var title = parts[1] || '';
                if (mobile) return code;
                var words = title.split(' ');
                if (words.length <= 2) return [code, title];
                var mid = Math.ceil(words.length / 2);
                return [code + ': ' + words.slice(0, mid).join(' '), words.slice(mid).join(' ')];
            });
        }

        function renderCharts() {
            var isMobile = window.innerWidth < 640;
            var isDark = document.documentElement.classList.contains('dark');
            var textColor = isDark ? '#c6c6ca' : '#3f3f46';
            var gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(15,23,42,0.08)';

            if (barChartInstance) barChartInstance.destroy();
            if (radarChartInstance) radarChartInstance.destroy();
            if (weightChartInstance) weightChartInstance.destroy();
            if (trendChartInstance) trendChartInstance.destroy();

            var barCtx = document.getElementById('topsisBarChart');
            if (barCtx && rawBarLabels.length > 0) {
                barChartInstance = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: isMobile ? rawBarLabels.map(buildCompactBarLabel) : rawBarLabels,
                        datasets: [{
                            label: 'Nilai Preferensi (V)',
                            data: rawBarScores,
                            backgroundColor: rawBarColors,
                            borderRadius: 5,
                            barThickness: isMobile ? 11 : 16
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    title: function (items) { return rawBarLabels[items[0].dataIndex] || ''; },
                                    label: function (ctx) { return ' Skor Preferensi (V): ' + Number(ctx.raw).toFixed(3); }
                                }
                            }
                        },
                        scales: {
                            x: {
                                min: 0,
                                max: 1,
                                grid: { color: gridColor },
                                ticks: { color: textColor, font: { size: isMobile ? 10 : 11 } }
                            },
                            y: {
                                grid: { display: false },
                                ticks: { autoSkip: false, color: textColor, font: { size: isMobile ? 10 : 11.5 } }
                            }
                        }
                    }
                });
            }

            var radarCtx = document.getElementById('topsisRadarChart');
            if (radarCtx && rawRadarLabels.length >= 3) {
                radarChartInstance = new Chart(radarCtx, {
                    type: 'radar',
                    data: {
                        labels: buildRadarLabels(isMobile),
                        datasets: rawRadarDatasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            r: {
                                min: 0,
                                max: 5,
                                angleLines: { color: gridColor },
                                grid: { color: gridColor },
                                ticks: { stepSize: 1, backdropColor: 'transparent', color: textColor, font: { size: 9 } },
                                pointLabels: { color: textColor, font: { size: isMobile ? 10 : 11, weight: '600' } }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: textColor, usePointStyle: true, boxWidth: 8, font: { size: 11 } }
                            }
                        }
                    }
                });
            }

            var weightCtx = document.getElementById('weightDoughnutChart');
            if (weightCtx && rawWeightLabels.length > 0) {
                weightChartInstance = new Chart(weightCtx, {
                    type: 'doughnut',
                    data: {
                        labels: rawWeightLabels,
                        datasets: [{
                            data: rawWeightValues,
                            backgroundColor: rawWeightColors.slice(0, rawWeightLabels.length),
                            borderWidth: 2,
                            borderColor: isDark ? '#1b1b1e' : '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: textColor, usePointStyle: true, boxWidth: 8, font: { size: 10.5 } }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (ctx) { return ' Bobot: ' + Number(ctx.raw).toFixed(1) + '%'; }
                                }
                            }
                        }
                    }
                });
            }

            var trendCtx = document.getElementById('periodTrendChart');
            if (trendCtx && rawTrendLabels.length > 0) {
                trendChartInstance = new Chart(trendCtx, {
                    type: rawTrendLabels.length > 1 ? 'line' : 'bar',
                    data: {
                        labels: rawTrendLabels,
                        datasets: [
                            {
                                label: 'Skor V Juara #1',
                                data: rawTrendTopScores,
                                borderColor: '#e23644',
                                backgroundColor: 'rgba(226, 54, 68, 0.16)',
                                borderWidth: 2.5,
                                tension: 0.3,
                                fill: true,
                                pointRadius: 5,
                                pointBackgroundColor: '#e23644',
                                borderRadius: 6
                            },
                            {
                                label: 'Rata-rata Skor V',
                                data: rawTrendAvgScores,
                                borderColor: '#38bdf8',
                                backgroundColor: 'rgba(56, 189, 248, 0.12)',
                                borderWidth: 2,
                                borderDash: [5, 4],
                                tension: 0.3,
                                fill: false,
                                pointRadius: 4,
                                pointBackgroundColor: '#38bdf8',
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: textColor, usePointStyle: true, boxWidth: 8, font: { size: 11 } }
                            },
                            tooltip: {
                                callbacks: {
                                    afterLabel: function (ctx) {
                                        if (ctx.datasetIndex === 0 && rawTrendTopNames[ctx.dataIndex]) {
                                            return ' Juara #1: ' + rawTrendTopNames[ctx.dataIndex];
                                        }
                                        return '';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: textColor, font: { size: 11 } }
                            },
                            y: {
                                min: 0,
                                max: 1,
                                grid: { color: gridColor },
                                ticks: { color: textColor, font: { size: 11 } }
                            }
                        }
                    }
                });
            }
        }

        renderCharts();

        var resizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(renderCharts, 150);
        });

        var observer = new MutationObserver(function () { renderCharts(); });
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    })();
</script>
@endpush
