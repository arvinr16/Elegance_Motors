@extends('admin.layouts.app')
@section('title', 'Matriks TOPSIS')
@section('page-title', 'Detail Perhitungan TOPSIS (6 Tahap)')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">DSS Asuransi / Metodologi</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">Detail Perhitungan Metode TOPSIS (6 Tahap)</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">Transparansi penuh seluruh matriks perhitungan — dapat diverifikasi langsung dengan Excel.</p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('dss.reports.export-csv') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Export CSV</a>
        <a href="{{ route('dss.reports.print') }}" target="_blank" class="btn-metallic px-5 py-2.5 text-xs">Cetak Laporan A4</a>
    </div>
</div>

<div class="admin-card p-4 sm:p-5 mb-6 border-l-4 border-l-sky-500">
    <p class="text-xs sm:text-sm text-on-surface-var leading-relaxed">
        <strong class="text-primary">Catatan Metodologi (Semua Kriteria = Benefit):</strong>
        Seluruh data mentah (hari kerja klaim, persentase persetujuan, komisi kemitraan, dan jumlah unit bengkel) telah dikonversi ke skala skor <strong class="text-primary">1–5 (semakin besar = semakin baik)</strong>. Seluruh kriteria diperlakukan sebagai <strong class="text-primary">BENEFIT</strong> sehingga solusi ideal positif (<code>A⁺ = MAX</code>) dan negatif (<code>A⁻ = MIN</code>) konsisten.
    </p>
</div>

@if (!$result['is_valid'])
    <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm">{{ $result['error'] }}</div>
@else
    {{-- Tahap 1: Matriks Keputusan X --}}
    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Tahap 1</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Matriks Keputusan (X) &amp; Penyebut Normalisasi</h2>
            <p class="text-xs text-on-surface-var">Skor evaluasi 1–5 setiap perusahaan asuransi beserta akar jumlah kuadrat &radic;(&Sigma; X<sub>ij</sub>&sup2;).</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[680px]">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Perusahaan Asuransi</th>
                        @foreach ($result['criteria'] as $crit)
                            <th class="text-center">{{ $crit->code }} — {{ $crit->name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result['alternatives'] as $alt)
                        <tr>
                            <td class="font-mono text-xs font-bold text-primary">{{ $alt->code }}</td>
                            <td class="font-medium text-primary">{{ $alt->name }}</td>
                            @foreach ($result['criteria'] as $crit)
                                @php $val = (int) $result['matrix_x'][$alt->id][$crit->id]; @endphp
                                <td class="text-center font-mono text-xs font-bold">{{ $val }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr class="bg-surface-container-mid font-semibold">
                        <td colspan="2" class="text-primary">Jumlah Kuadrat (&Sigma; X<sub>ij</sub>&sup2;)</td>
                        @foreach ($result['criteria'] as $crit)
                            <td class="text-center font-mono text-xs text-primary">{{ number_format($result['sum_squares'][$crit->id], 0) }}</td>
                        @endforeach
                    </tr>
                    <tr class="bg-metallic-start/10 font-bold">
                        <td colspan="2" class="text-metallic-start">Penyebut Normalisasi (&radic;&Sigma; X<sub>ij</sub>&sup2;)</td>
                        @foreach ($result['criteria'] as $crit)
                            <td class="text-center font-mono text-xs text-metallic-start">{{ number_format($result['divisors'][$crit->id], 3) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Tahap 2: Matriks R --}}
    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Tahap 2</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Matriks Keputusan Ternormalisasi (R)</h2>
            <p class="text-xs text-on-surface-var">Rumus: <code>R_ij = X_ij / sqrt(sum(X_ij^2))</code>.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[680px]">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Perusahaan Asuransi</th>
                        @foreach ($result['criteria'] as $crit)
                            <th class="text-right">{{ $crit->code }} (R)</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result['alternatives'] as $alt)
                        <tr>
                            <td class="font-mono text-xs font-bold text-primary">{{ $alt->code }}</td>
                            <td class="text-primary">{{ $alt->name }}</td>
                            @foreach ($result['criteria'] as $crit)
                                <td class="text-right font-mono text-xs">{{ number_format($result['matrix_r'][$alt->id][$crit->id], 4) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Tahap 3: Matriks Terbobot Y --}}
    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Tahap 3</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Matriks Normalisasi Terbobot (Y)</h2>
            <p class="text-xs text-on-surface-var">Rumus: <code>Y_ij = W_j &times; R_ij</code>.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[680px]">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Perusahaan Asuransi</th>
                        @foreach ($result['criteria'] as $crit)
                            <th class="text-right">{{ $crit->code }} (W = {{ number_format($result['weights'][$crit->id], 2) }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result['alternatives'] as $alt)
                        <tr>
                            <td class="font-mono text-xs font-bold text-primary">{{ $alt->code }}</td>
                            <td class="text-primary">{{ $alt->name }}</td>
                            @foreach ($result['criteria'] as $crit)
                                <td class="text-right font-mono text-xs">{{ number_format($result['matrix_y'][$alt->id][$crit->id], 4) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Tahap 4: Solusi Ideal Positif & Negatif --}}
    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Tahap 4</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Solusi Ideal Positif (A⁺) &amp; Solusi Ideal Negatif (A⁻)</h2>
            <p class="text-xs text-on-surface-var">Untuk kriteria Benefit: <code>A⁺ = MAX(Y)</code> dan <code>A⁻ = MIN(Y)</code>.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[620px]">
                <thead>
                    <tr>
                        <th>Solusi Ideal</th>
                        @foreach ($result['criteria'] as $crit)
                            <th class="text-center">{{ $crit->code }} ({{ ucfirst($crit->type) }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-emerald-500/10">
                        <td class="font-bold text-emerald-700 dark:text-emerald-400">A⁺ (Solusi Ideal Positif)</td>
                        @foreach ($result['criteria'] as $crit)
                            <td class="text-center font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400">
                                {{ number_format($result['ideal_positive'][$crit->id], 4) }}
                            </td>
                        @endforeach
                    </tr>
                    <tr class="bg-red-500/10">
                        <td class="font-bold text-red-700 dark:text-red-400">A⁻ (Solusi Ideal Negatif)</td>
                        @foreach ($result['criteria'] as $crit)
                            <td class="text-center font-mono text-xs font-bold text-red-700 dark:text-red-400">
                                {{ number_format($result['ideal_negative'][$crit->id], 4) }}
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Tahap 5 & 6: Jarak Euclidean & Nilai Preferensi V --}}
    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start text-white font-bold">Tahap 5 &amp; 6</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Jarak Euclidean (D⁺, D⁻), Nilai Preferensi (V) &amp; Peringkat Final</h2>
            <p class="text-xs text-on-surface-var">Rumus: <code>V_i = D_i⁻ / (D_i⁻ + D_i⁺)</code>. Diurutkan dari nilai tertinggi ke terendah.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[780px]">
                <thead>
                    <tr>
                        <th class="text-center">Peringkat</th>
                        <th>Kode</th>
                        <th>Nama Perusahaan Asuransi</th>
                        <th class="text-right">Jarak Positif (D⁺)</th>
                        <th class="text-right">Jarak Negatif (D⁻)</th>
                        <th class="text-right">Nilai V (3 Desimal)</th>
                        <th class="text-right">Nilai V (6 Desimal)</th>
                        <th>Status Rekomendasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result['rankings'] as $row)
                        <tr>
                            <td class="text-center font-mono font-bold">
                                @if ($row['rank'] === 1)
                                    <span class="px-2.5 py-0.5 rounded-full bg-metallic-start text-white text-xs">#1</span>
                                @else
                                    <span class="text-xs text-primary">#{{ $row['rank'] }}</span>
                                @endif
                            </td>
                            <td class="font-mono text-xs font-bold text-primary">{{ $row['code'] }}</td>
                            <td class="font-semibold text-primary">{{ $row['name'] }}</td>
                            <td class="text-right font-mono text-xs">{{ number_format($row['d_plus'], 6) }}</td>
                            <td class="text-right font-mono text-xs">{{ number_format($row['d_minus'], 6) }}</td>
                            <td class="text-right font-mono text-xs font-bold {{ $row['rank'] <= 3 ? 'text-metallic-start' : 'text-primary' }}">
                                {{ number_format($row['preference'], 3) }}
                            </td>
                            <td class="text-right font-mono text-xs text-outline">{{ number_format($row['preference'], 6) }}</td>
                            <td>
                                <span class="{{ $row['preference'] >= 0.65 ? 'badge-available' : 'badge-sold' }} font-mono text-[10px] px-2.5 py-0.5 rounded-full">
                                    {{ $row['tier_label'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Quick Save Decision Snapshot --}}
    <section class="admin-card p-5 sm:p-6">
        <h2 class="font-display text-lg font-bold text-primary mb-1">Arsipkan Snapshot Keputusan Ini</h2>
        <p class="text-xs text-on-surface-var mb-4">Simpan hasil perhitungan saat ini ke riwayat keputusan manajemen.</p>
        <form action="{{ route('dss.reports.snapshot.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="snapshot_title" class="admin-label">Judul Evaluasi / Keputusan</label>
                    <input type="text" id="snapshot_title" name="title" class="admin-input" required
                           value="Evaluasi Mitra Asuransi Kendaraan — {{ now()->translatedFormat('F Y') }}">
                </div>
                <div>
                    <label for="snapshot_notes" class="admin-label">Catatan Owner (Opsional)</label>
                    <input type="text" id="snapshot_notes" name="notes" class="admin-input"
                           placeholder="Contoh: Disepakati Top 3 sebagai mitra resmi layanan purna jual.">
                </div>
            </div>
            <button type="submit" class="btn-metallic px-6 py-2.5 text-xs">Simpan ke Riwayat Keputusan</button>
        </form>
    </section>
@endif
@endsection
