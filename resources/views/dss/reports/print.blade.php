<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Executive SPK TOPSIS — Elegance Motors</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700&family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Hanken Grotesk', sans-serif;
            color: #141418;
            margin: 0;
            padding: 28px;
            background: #f4f5f8;
            font-size: 12.5px;
            line-height: 1.5;
        }
        .sheet {
            max-width: 920px;
            margin: 0 auto;
            background: #FFFFFF;
            padding: 36px 40px;
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #e23644;
            padding-bottom: 16px;
            margin-bottom: 22px;
        }
        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-title {
            font-family: 'Sora', sans-serif;
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .brand-title span { color: #e23644; }
        .doc-title {
            font-family: 'Sora', sans-serif;
            font-size: 15px;
            font-weight: 700;
            margin: 8px 0 0;
        }
        .meta { text-align: right; font-size: 11.5px; color: #52525b; }
        .summary-box {
            background: #fafafa;
            border: 1px solid #e4e4e7;
            border-left: 4px solid #e23644;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 20px;
        }
        h3 {
            font-family: 'Sora', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            margin: 20px 0 10px;
            color: #141418;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 11.5px;
        }
        th, td {
            border: 1px solid #d4d4d8;
            padding: 7px 9px;
            text-align: left;
        }
        th {
            background: #141418;
            color: #FFFFFF;
            font-weight: 600;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .highlight-row { background: #fff1f2; font-weight: 600; }
        .sig-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 34px;
        }
        .sig-box { text-align: center; }
        .sig-line {
            margin-top: 60px;
            border-top: 1px solid #141418;
            padding-top: 6px;
            font-weight: 600;
        }
        .toolbar {
            max-width: 920px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }
        .btn-primary { background: linear-gradient(135deg, #e23644 0%, #92001c 100%); color: #FFFFFF; }
        .btn-neutral { background: #FFFFFF; color: #141418; border: 1px solid #d4d4d8; }
        .table-scroll { width: 100%; overflow-x: auto; }
        @media (max-width: 640px) {
            body { padding: 12px; }
            .sheet { padding: 18px 16px; }
            .header { flex-direction: column; gap: 10px; }
            .meta { text-align: left; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .sig-grid { grid-template-columns: 1fr; gap: 24px; }
        }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { box-shadow: none; padding: 12px 16px; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('dss.reports.index', isset($selectedPeriod) && $selectedPeriod ? ['period' => $selectedPeriod->id] : []) }}" class="btn btn-neutral">&larr; Kembali ke Panel Admin</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <div class="brand-lockup">
                    <svg width="32" height="32" viewBox="0 0 40 40" fill="none">
                        <polygon points="12.5,3 27.5,3 37,12.5 37,27.5 27.5,37 12.5,37 3,27.5 3,12.5" fill="#141418" stroke="#e23644" stroke-width="1.6"/>
                        <path d="M14 13.5H26.5M14 20H23.5M14 26.5H26.5M14 13.5V26.5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="square"/>
                        <rect x="25.4" y="18.7" width="2.6" height="2.6" transform="rotate(45 26.7 20)" fill="#e23644"/>
                    </svg>
                    <p class="brand-title">Elegance <span>Motors</span></p>
                </div>
                <p class="doc-title">Laporan Evaluasi Mitra Asuransi Kendaraan{{ isset($selectedPeriod) && $selectedPeriod ? ' — Periode ' . $selectedPeriod->name : '' }}</p>
                <div style="font-size:11.5px; color:#52525b;">
                    Metode TOPSIS &bull; Evaluasi Kemitraan Layanan Purna Jual
                    @if (isset($selectedPeriod) && $selectedPeriod)
                        &bull; Status Periode: <strong>{{ $selectedPeriod->status_label }}</strong>
                    @endif
                </div>
            </div>
            <div class="meta">
                <div><strong>Dokumen Internal Manajemen</strong></div>
                @if (isset($selectedPeriod) && $selectedPeriod)
                    <div>Periode: <strong>{{ $selectedPeriod->name }}</strong></div>
                @endif
                <div>Dicetak: {{ $generatedAt->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</div>
                <div>Elegance Motors Indonesia</div>
            </div>
        </div>

        @php $top3 = array_slice($result['rankings'] ?? [], 0, 3); @endphp
        @if (!empty($top3))
            <div class="summary-box">
                <strong>Ringkasan Rekomendasi Eksekutif:</strong>
                Berdasarkan evaluasi objektif metode TOPSIS terhadap <strong>{{ count($result['rankings']) }}</strong> perusahaan asuransi kendaraan dengan <strong>{{ $result['criteria']->count() }}</strong> kriteria Benefit, tiga mitra terbaik yang direkomendasikan untuk kerja sama resmi Elegance Motors adalah:
                <strong>#1 {{ $top3[0]['name'] }} (V = {{ number_format($top3[0]['preference'], 3) }})</strong>@if (isset($top3[1])), <strong>#2 {{ $top3[1]['name'] }} (V = {{ number_format($top3[1]['preference'], 3) }})</strong>@endif @if (isset($top3[2]))dan <strong>#3 {{ $top3[2]['name'] }} (V = {{ number_format($top3[2]['preference'], 3) }})</strong>@endif.
            </div>
        @endif

        <h3>1. Kriteria, Bobot, Penyebut &amp; Solusi Ideal</h3>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th class="text-center">Kode</th>
                        <th>Nama Kriteria</th>
                        <th class="text-center">Tipe</th>
                        <th class="text-center">Bobot (W)</th>
                        <th class="text-right">Penyebut (&radic;&Sigma;X&sup2;)</th>
                        <th class="text-right">Ideal Positif (A⁺)</th>
                        <th class="text-right">Ideal Negatif (A⁻)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result['criteria'] as $crit)
                        <tr>
                            <td class="text-center"><strong>{{ $crit->code }}</strong></td>
                            <td>{{ $crit->name }}</td>
                            <td class="text-center">{{ ucfirst($crit->type) }}</td>
                            <td class="text-center">{{ number_format($result['weights'][$crit->id] * 100, 0) }}% ({{ number_format($result['weights'][$crit->id], 2) }})</td>
                            <td class="text-right">{{ number_format($result['divisors'][$crit->id], 3) }}</td>
                            <td class="text-right">{{ number_format($result['ideal_positive'][$crit->id], 4) }}</td>
                            <td class="text-right">{{ number_format($result['ideal_negative'][$crit->id], 4) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h3>2. Peringkat Final Seluruh Alternatif Perusahaan Asuransi</h3>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th class="text-center">Peringkat</th>
                        <th class="text-center">Kode</th>
                        <th>Perusahaan Asuransi</th>
                        @foreach ($result['criteria'] as $crit)
                            <th class="text-center">{{ $crit->code }}</th>
                        @endforeach
                        <th class="text-right">D⁺</th>
                        <th class="text-right">D⁻</th>
                        <th class="text-right">Nilai V</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result['rankings'] as $row)
                        <tr class="{{ $row['rank'] <= 3 ? 'highlight-row' : '' }}">
                            <td class="text-center">#{{ $row['rank'] }}</td>
                            <td class="text-center">{{ $row['code'] }}</td>
                            <td>{{ $row['name'] }} {{ $row['is_official_partner'] ? '★' : '' }}</td>
                            @foreach ($result['criteria'] as $crit)
                                <td class="text-center">{{ (int) ($row['scores'][$crit->id] ?? 0) }}</td>
                            @endforeach
                            <td class="text-right">{{ number_format($row['d_plus'], 4) }}</td>
                            <td class="text-right">{{ number_format($row['d_minus'], 4) }}</td>
                            <td class="text-right"><strong>{{ number_format($row['preference'], 3) }}</strong></td>
                            <td>{{ $row['tier_label'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="font-size:11px; color:#52525b;">
            Keterangan: Tanda ★ menunjukkan perusahaan yang ditetapkan sebagai Mitra Resmi Showroom Elegance Motors. Sumber acuan: Statistik IKNB OJK &amp; Laporan Tahunan Perusahaan Asuransi.
        </div>

        <div class="sig-grid">
            <div class="sig-box">
                <div>Disiapkan oleh,</div>
                <div class="sig-line">Manajer Layanan Purna Jual (After-Sales)</div>
            </div>
            <div class="sig-box">
                <div>Disetujui oleh,</div>
                <div class="sig-line">Owner Showroom Elegance Motors</div>
            </div>
        </div>
    </div>
</body>
</html>
