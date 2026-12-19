@extends('admin.layouts.app')
@section('title', 'Simulasi Bobot')
@section('page-title', 'Simulasi Sensitivitas Bobot (What-If)')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">DSS Asuransi / What-If Analysis</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Simulasi Bobot Strategi Owner</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">Uji perubahan prioritas bisnis secara real-time tanpa mengubah bobot resmi di database.</p>
    </div>
    <a href="{{ route('dss.simulation') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold w-fit">Reset ke Bobot Aktif</a>
</div>

{{-- Strategy Presets --}}
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    @foreach ($presets as $key => $preset)
        @php $isActivePreset = $selectedPreset === $key; @endphp
        <a href="{{ route('dss.simulation', ['preset' => $key]) }}"
           class="admin-card p-5 block transition-all {{ $isActivePreset ? 'border-metallic-start ring-1 ring-metallic-start/30 bg-metallic-start/5' : '' }}">
            <div class="font-display text-sm font-bold {{ $isActivePreset ? 'text-metallic-start' : 'text-primary' }} mb-1.5">
                {{ $preset['label'] }}
            </div>
            <p class="text-xs text-on-surface-var leading-relaxed mb-3">{{ $preset['description'] }}</p>
            <div class="flex flex-wrap gap-1.5">
                @foreach ($preset['weights'] as $code => $pct)
                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-mid border border-outline-variant/30 text-primary">
                        {{ $code }}: {{ $pct }}%
                    </span>
                @endforeach
            </div>
        </a>
    @endforeach
</section>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-5 mb-6">
    {{-- Interactive Weight Sliders --}}
    <section class="admin-card p-5 sm:p-6 xl:col-span-7">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="font-display text-lg font-bold text-primary">Atur Bobot Hipotesis (Persentase)</h2>
                <p class="text-xs text-on-surface-var">Geser slider atau ketik angka; sistem menormalisasi proporsi otomatis saat dihitung.</p>
            </div>
            <span id="simTotalBadge" class="badge-available font-mono text-xs px-3 py-1 rounded-full font-bold">
                Total: {{ number_format($sumPercent, 0) }}%
            </span>
        </div>

        <form action="{{ route('dss.simulation') }}" method="GET" class="space-y-4">
            @foreach ($baseline['criteria'] as $crit)
                @php $val = $inputPercentWeights[$crit->code] ?? round($crit->weight * 100); @endphp
                <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                    <div class="flex items-center justify-between mb-2">
                        <label for="weight_{{ $crit->code }}" class="font-mono text-xs uppercase text-primary font-bold">
                            {{ $crit->code }} — {{ $crit->name }}
                        </label>
                        <span class="font-mono text-sm font-bold text-metallic-start" id="label_{{ $crit->code }}">{{ number_format($val, 0) }}%</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="range"
                               id="slider_{{ $crit->code }}"
                               min="0" max="100" step="1"
                               value="{{ $val }}"
                               data-target="weight_{{ $crit->code }}"
                               data-label="label_{{ $crit->code }}"
                               class="sim-slider flex-1 accent-[#e23644]">
                        <input type="number"
                               id="weight_{{ $crit->code }}"
                               name="weights[{{ $crit->code }}]"
                               min="0" max="100" step="1"
                               value="{{ $val }}"
                               data-slider="slider_{{ $crit->code }}"
                               data-label="label_{{ $crit->code }}"
                               class="admin-input sim-number !w-20 text-center font-mono">
                    </div>
                    <div class="font-mono text-[11px] text-outline mt-1.5">Bobot standar acuan: {{ number_format($crit->weight * 100, 0) }}%</div>
                </div>
            @endforeach

            <button type="submit" class="btn-metallic w-full py-3 text-xs">
                Jalankan Simulasi TOPSIS
            </button>
        </form>
    </section>

    {{-- Executive Insight Comparison Card --}}
    <section class="admin-card p-5 sm:p-6 xl:col-span-5 flex flex-col">
        <h2 class="font-display text-lg font-bold text-primary mb-1">Ringkasan Dampak Simulasi</h2>
        <p class="text-xs text-on-surface-var mb-5">Perbandingan Peringkat #1 Acuan vs Hasil Simulasi.</p>

        @php
            $baseTop = $baseline['rankings'][0] ?? null;
            $simTop = $simulated['rankings'][0] ?? null;
            $topChanged = $baseTop && $simTop && $baseTop['code'] !== $simTop['code'];
        @endphp

        <div class="space-y-4 flex-1">
            <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                <div class="font-mono text-[10px] uppercase text-outline">Juara #1 (Bobot Acuan DB)</div>
                <div class="font-display text-xl font-bold text-primary mt-1">{{ $baseTop['name'] ?? '—' }}</div>
                <div class="text-xs text-on-surface-var mt-0.5">Skor Preferensi V = <strong class="font-mono text-primary">{{ $baseTop ? number_format($baseTop['preference'], 3) : '—' }}</strong></div>
            </div>

            <div class="p-4 rounded-xl border-2 {{ $topChanged ? 'border-metallic-start bg-metallic-start/10' : 'border-emerald-500/40 bg-emerald-500/10' }}">
                <div class="font-mono text-[10px] uppercase font-bold {{ $topChanged ? 'text-metallic-start' : 'text-emerald-700 dark:text-emerald-400' }}">
                    Juara #1 (Skenario Simulasi)
                </div>
                <div class="font-display text-xl font-bold text-primary mt-1">{{ $simTop['name'] ?? '—' }}</div>
                <div class="text-xs text-on-surface-var mt-0.5">Skor Preferensi V = <strong class="font-mono text-primary">{{ $simTop ? number_format($simTop['preference'], 3) : '—' }}</strong></div>
            </div>

            <div class="p-4 rounded-xl text-xs leading-relaxed {{ $topChanged ? 'bg-amber-500/10 border border-amber-500/30 text-amber-700 dark:text-amber-300' : 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300' }}">
                @if ($topChanged)
                    <strong>Peringkat #1 Berubah!</strong> Dengan komposisi bobot simulasi ini, <strong>{{ $simTop['name'] }}</strong> menggeser {{ $baseTop['name'] }}. Pastikan pergeseran ini tidak mengorbankan reputasi layanan klaim showroom.
                @else
                    <strong>Keputusan Stabil (Robust):</strong> Meski bobot diubah, <strong>{{ $simTop['name'] ?? '—' }}</strong> tetap bertahan di Peringkat #1 sebagai pilihan paling tangguh.
                @endif
            </div>
        </div>
    </section>
</div>

{{-- Side-by-Side Comparison Table --}}
<section class="admin-card overflow-hidden">
    <div class="p-5 sm:p-6 border-b border-outline-variant/30">
        <h2 class="font-display text-lg font-bold text-primary">Perbandingan Peringkat: Simulasi vs Acuan</h2>
        <p class="text-xs text-on-surface-var">Menampilkan pergeseran peringkat (&Delta; Rank) dan selisih Nilai Preferensi (&Delta; V).</p>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[740px]">
            <thead>
                <tr>
                    <th class="text-center">Rank Simulasi</th>
                    <th class="text-center">Rank Acuan</th>
                    <th class="text-center">Perubahan</th>
                    <th>Kode</th>
                    <th>Perusahaan Asuransi</th>
                    <th class="text-right">V Simulasi</th>
                    <th class="text-right">V Acuan</th>
                    <th class="text-right">Selisih (&Delta; V)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($simulated['rankings'] as $row)
                    @php
                        $base = $baselineRankMap[$row['alternative_id']] ?? ['rank' => $row['rank'], 'preference' => $row['preference']];
                        $rankDelta = $base['rank'] - $row['rank'];
                        $vDelta = $row['preference'] - $base['preference'];
                    @endphp
                    <tr>
                        <td class="text-center font-mono font-bold text-primary">#{{ $row['rank'] }}</td>
                        <td class="text-center font-mono text-outline">#{{ $base['rank'] }}</td>
                        <td class="text-center font-mono text-xs">
                            @if ($rankDelta > 0)
                                <span class="badge-available px-2.5 py-0.5 rounded-full">&uarr; +{{ $rankDelta }}</span>
                            @elseif ($rankDelta < 0)
                                <span class="badge-sold px-2.5 py-0.5 rounded-full">&darr; {{ $rankDelta }}</span>
                            @else
                                <span class="badge-read px-2.5 py-0.5 rounded-full">&mdash; Tetap</span>
                            @endif
                        </td>
                        <td class="font-mono text-xs font-bold text-primary">{{ $row['code'] }}</td>
                        <td class="font-semibold text-primary">{{ $row['name'] }}</td>
                        <td class="text-right font-mono text-xs font-bold text-metallic-start">{{ number_format($row['preference'], 3) }}</td>
                        <td class="text-right font-mono text-xs text-outline">{{ number_format($base['preference'], 3) }}</td>
                        <td class="text-right font-mono text-xs {{ $vDelta > 0.0005 ? 'text-emerald-600 dark:text-emerald-400' : ($vDelta < -0.0005 ? 'text-red-600 dark:text-red-400' : 'text-outline') }}">
                            {{ $vDelta >= 0 ? '+' : '' }}{{ number_format($vDelta, 3) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        var sliders = document.querySelectorAll('.sim-slider');
        var numbers = document.querySelectorAll('.sim-number');
        var totalBadge = document.getElementById('simTotalBadge');

        function updateTotal() {
            var sum = 0;
            numbers.forEach(function (input) { sum += parseFloat(input.value || 0); });
            if (totalBadge) {
                var rounded = Math.round(sum);
                totalBadge.textContent = 'Total: ' + rounded + '%';
                totalBadge.className = (rounded === 100 ? 'badge-available' : 'badge-sold') + ' font-mono text-xs px-3 py-1 rounded-full font-bold';
            }
        }

        sliders.forEach(function (slider) {
            slider.addEventListener('input', function () {
                var num = document.getElementById(slider.dataset.target);
                var lbl = document.getElementById(slider.dataset.label);
                if (num) num.value = slider.value;
                if (lbl) lbl.textContent = slider.value + '%';
                updateTotal();
            });
        });

        numbers.forEach(function (input) {
            input.addEventListener('input', function () {
                var slider = document.getElementById(input.dataset.slider);
                var lbl = document.getElementById(input.dataset.label);
                if (slider) slider.value = input.value;
                if (lbl) lbl.textContent = (input.value || 0) + '%';
                updateTotal();
            });
        });
    })();
</script>
@endpush
