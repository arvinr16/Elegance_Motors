@extends('admin.layouts.app')
@section('title', 'Kustom Sistem Pendukung Keputusan — ' . $selectedPeriod->name)
@section('page-title', 'Kustom Sistem Pendukung Keputusan')

@section('content')
{{-- Bar Pemilih Periode (Seluruh 4 Modul di Bawah Otomatis Mengikuti Periode Ini) --}}
@include('dss.partials.period-bar', [
    'targetRoute' => 'dss.custom',
    'extraParams' => ['tab' => $activeTab],
])

{{-- Header & Navigasi 4 Modul Terpadu --}}
<section class="admin-card p-4 sm:p-5 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-4 pb-4 border-b border-outline-variant/30">
        <div>
            <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">
                Kustom SPK TOPSIS &bull; Periode {{ $selectedPeriod->name }}
            </div>
            <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
                Kustom Sistem Pendukung Keputusan
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-var mt-1">
                Seluruh pengaturan <strong>Matriks TOPSIS</strong>, <strong>Simulasi Bobot</strong>, <strong>Kriteria &amp; Bobot</strong>, dan <strong>Penilaian Asuransi</strong> terpusat dan tersinkronisasi untuk periode <strong class="text-primary">{{ $selectedPeriod->name }}</strong>.
            </p>
        </div>

        <div class="flex flex-wrap gap-2 shrink-0">
            <a href="{{ route('dss.master.index', ['period' => $selectedPeriod->id]) }}" class="btn-ghost px-4 py-2 text-xs font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">domain</span>
                <span>Master Asuransi</span>
            </a>
            <a href="{{ route('dss.dashboard', ['period' => $selectedPeriod->id]) }}" class="btn-ghost px-4 py-2 text-xs font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">analytics</span>
                <span>Ringkasan &amp; Grafik</span>
            </a>
            <a href="{{ route('dss.reports.print', ['period' => $selectedPeriod->id]) }}" target="_blank" class="btn-ghost px-4 py-2 text-xs font-semibold inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Cetak A4</span>
            </a>
        </div>
    </div>

    {{-- 4 Tab Terpadu --}}
    @php
        $tabs = [
            'topsis' => [
                'label' => 'Matriks TOPSIS',
                'icon' => 'calculate',
                'badge' => '6 Tahap',
            ],
            'simulation' => [
                'label' => 'Simulasi Bobot',
                'icon' => 'tune',
                'badge' => 'What-If',
            ],
            'criteria' => [
                'label' => 'Kriteria & Bobot',
                'icon' => 'rule',
                'badge' => $criteria->count() . ' Kriteria',
            ],
            'alternatives' => [
                'label' => 'Penilaian Asuransi',
                'icon' => 'fact_check',
                'badge' => $selectedPeriod->alternatives()->count() . ' Unit',
            ],
        ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5" role="tablist" aria-label="Modul Kustom SPK">
        @foreach ($tabs as $tabKey => $tabMeta)
            @php $isCurrent = $activeTab === $tabKey; @endphp
            <a href="{{ route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => $tabKey]) }}"
               role="tab"
               aria-selected="{{ $isCurrent ? 'true' : 'false' }}"
               class="flex items-center gap-3 p-3.5 rounded-xl border transition-all {{ $isCurrent ? 'bg-metallic-start text-white border-metallic-start shadow-md' : 'bg-surface-container-mid text-on-surface-var border-outline-variant/40 hover:border-metallic-start/50 hover:text-primary' }}">
                <span class="material-symbols-outlined text-[21px] shrink-0">{{ $tabMeta['icon'] }}</span>
                <div class="min-w-0 flex-1">
                    <div class="font-display font-bold text-xs sm:text-sm truncate {{ $isCurrent ? 'text-white' : 'text-primary' }}">
                        {{ $tabMeta['label'] }}
                    </div>
                    <div class="font-mono text-[10px] {{ $isCurrent ? 'text-white/85' : 'text-outline' }}">
                        {{ $tabMeta['badge'] }}
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- Konten Modul Aktif --}}
@if ($activeTab === 'topsis')
    @include('dss.tabs.topsis')
@elseif ($activeTab === 'simulation')
    @include('dss.tabs.simulation')
@elseif ($activeTab === 'criteria')
    @include('dss.tabs.criteria')
@elseif ($activeTab === 'alternatives')
    @include('dss.tabs.alternatives')
@endif

{{-- Modal Buat & Edit Periode --}}
@include('dss.partials.period-modals', ['periodRedirectTo' => 'custom'])
@endsection
