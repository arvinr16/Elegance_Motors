@extends('admin.layouts.app')
@section('title', 'DSS Dashboard')
@section('page-title', 'DSS — Mitra Asuransi (TOPSIS)')

@section('content')
{{-- Executive Hero Banner --}}
<section class="admin-card p-6 sm:p-8 mb-6 border-l-4 border-l-metallic-start relative overflow-hidden">
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-center relative z-10">
        <div class="xl:col-span-7">
            <div class="inline-flex items-center gap-2 font-mono text-[11px] uppercase tracking-widest text-metallic-start mb-2">
                <span>Decision Support System</span>
                <span>&bull;</span>
                <span>Metode TOPSIS</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-primary mb-2">
                Optimalisasi Mitra Asuransi Kendaraan <span class="text-metallic-start">Elegance Motors</span>
            </h1>
            <p class="text-sm text-on-surface-var leading-relaxed mb-5 max-w-2xl">
                Evaluasi objektif berbasis referensi OJK &amp; performa layanan purna jual untuk menentukan perusahaan asuransi rekanan terbaik — menyeimbangkan <strong class="text-primary">profit komisi kemitraan</strong> dan <strong class="text-primary">reputasi layanan klaim pelanggan</strong>.
            </p>
            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('dss.topsis') }}" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]">calculate</span>
                    <span>6 Tahap TOPSIS</span>
                </a>
                <a href="{{ route('dss.simulation') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]">tune</span>
                    <span>Simulasi Bobot</span>
                </a>
                <a href="{{ route('dss.reports.export-csv') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]">download</span>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>

        @if ($topPartner)
            <div class="xl:col-span-5">
                <div class="p-5 sm:p-6 rounded-xl bg-surface-container-mid border border-metallic-start/30">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="font-mono text-[10px] uppercase tracking-wider px-2.5 py-1 rounded-full bg-metallic-start text-white font-bold">
                            Rekomendasi Terbaik #1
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
        @endif
    </div>
</section>

{{-- KPI Summary Strip --}}
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 mb-6">
    <div class="admin-card p-5">
        <div class="font-mono text-[11px] uppercase text-outline mb-1.5">Peringkat #1 Saat Ini</div>
        <div class="font-display text-xl font-bold text-primary truncate">{{ $topPartner['name'] ?? '—' }}</div>
        <div class="text-xs text-on-surface-var mt-1">
            Skor V = <strong class="text-metallic-start font-mono">{{ $topPartner ? number_format($topPartner['preference'], 3) : '0.000' }}</strong> (Skala 0–1)
        </div>
    </div>

    <div class="admin-card p-5">
        <div class="font-mono text-[11px] uppercase text-outline mb-1.5">Alternatif Asuransi</div>
        <div class="font-display text-2xl font-bold text-primary">
            {{ $activeAlternatives }} <span class="text-sm font-normal text-outline">/ {{ $totalAlternatives }}</span>
        </div>
        <div class="text-xs text-on-surface-var mt-1">Aktif dihitung dalam matriks TOPSIS</div>
    </div>

    <div class="admin-card p-5">
        <div class="font-mono text-[11px] uppercase text-outline mb-1.5">Kriteria &amp; Total Bobot</div>
        <div class="font-display text-2xl font-bold text-primary">{{ $result['criteria']->count() }} Kriteria</div>
        <div class="text-xs text-on-surface-var mt-1">
            Total Bobot = <strong class="text-primary">{{ number_format(($result['total_weight'] ?? 0) * 100, 0) }}%</strong> (Semua Benefit)
        </div>
    </div>

    <div class="admin-card p-5">
        <div class="font-mono text-[11px] uppercase text-outline mb-1.5">Mitra Resmi Terpilih</div>
        <div class="font-display text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $officialPartnersCount }} Mitra</div>
        <div class="text-xs text-on-surface-var mt-1">Tampil otomatis di halaman publik Web Profile</div>
    </div>
</section>

@if (!$result['is_valid'])
    <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm">
        {{ $result['error'] }}
    </div>
@else
    {{-- Top 3 Podium Recommendations --}}
    <section class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="font-display text-lg sm:text-xl font-bold text-primary">Top 3 Mitra Asuransi Terbaik (Podium Rekomendasi)</h2>
                <p class="text-xs sm:text-sm text-on-surface-var">Kandidat prioritas untuk kerja sama MoU resmi layanan purna jual Elegance Motors.</p>
            </div>
            <a href="{{ route('dss.alternatives.index') }}" class="btn-ghost px-4 py-2 text-xs font-semibold w-fit">
                Kelola Data Alternatif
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

                    <div class="grid grid-cols-4 gap-2 mb-4">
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
                            {{ $item['is_official_partner'] ? '★ Terpilih: Mitra Resmi Showroom' : '+ Tetapkan Mitra Resmi' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Visual Analytics Charts --}}
    <section class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-6">
        <div class="admin-card p-5 sm:p-6 xl:col-span-7">
            <h2 class="font-display text-base sm:text-lg font-bold text-primary">Grafik Peringkat Nilai Preferensi (V)</h2>
            <p class="text-xs text-on-surface-var mb-4">Semakin mendekati 1.000, semakin optimal bagi bisnis &amp; layanan after-sales showroom.</p>
            <div class="relative h-[380px] sm:h-[420px]">
                <canvas id="topsisBarChart"></canvas>
            </div>
        </div>

        <div class="admin-card p-5 sm:p-6 xl:col-span-5 flex flex-col">
            <h2 class="font-display text-base sm:text-lg font-bold text-primary">Komparasi Profil Top 3 Mitra</h2>
            <p class="text-xs text-on-surface-var mb-4">Perbandingan skor C1–C4 (skala 1–5) pada tiga kandidat tertinggi.</p>
            <div class="relative h-[280px] sm:h-[310px]">
                <canvas id="topsisRadarChart"></canvas>
            </div>
            <div class="flex flex-wrap gap-1.5 mt-4">
                @foreach ($result['criteria'] as $crit)
                    <span class="font-mono text-[10px] px-2.5 py-1 rounded bg-surface-container-mid border border-outline-variant/30 text-on-surface-var">
                        <strong class="text-primary">{{ $crit->code }}</strong>: {{ $crit->name }}
                    </span>
                @endforeach
            </div>
            <div class="mt-3 p-3 rounded-lg bg-metallic-start/10 border border-metallic-start/20 text-xs text-on-surface-var">
                <strong class="text-primary">Catatan Privasi B2B:</strong> Data komisi (<code>C3</code>) bersifat internal Admin/Owner dan otomatis disembunyikan dari tampilan publik Web Profile.
            </div>
        </div>
    </section>

    {{-- Complete Ranking Table --}}
    <section class="admin-card overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-lg font-bold text-primary">Peringkat Lengkap Seluruh Alternatif Asuransi</h2>
                <p class="text-xs text-on-surface-var">Urutan keputusan final berdasarkan perhitungan TOPSIS real-time.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dss.topsis') }}" class="btn-ghost px-3.5 py-2 text-xs font-semibold">Audit Rumus TOPSIS</a>
                <a href="{{ route('dss.reports.index') }}" class="btn-metallic px-4 py-2 text-xs">Arsipkan Snapshot</a>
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
                                            title="Klik untuk mengubah status Mitra Resmi di Web Profile"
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

        var barChartInstance = null;
        var radarChartInstance = null;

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

            var barCtx = document.getElementById('topsisBarChart');
            if (barCtx) {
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
            if (radarCtx) {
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
        }

        renderCharts();

        var resizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(renderCharts, 150);
        });

        // Re-render chart colors smoothly when White/Dark mode toggles
        var observer = new MutationObserver(function () { renderCharts(); });
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    })();
</script>
@endpush
