@extends('admin.layouts.app')
@section('title', 'Detail Snapshot')
@section('page-title', 'Detail Snapshot Keputusan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex flex-wrap items-center gap-2 font-mono text-[11px] text-outline tracking-widest uppercase mb-1">
            <span>SPK Asuransi / Arsip Snapshot</span>
            @if ($decisionLog->period)
                <span>&bull;</span>
                <span class="text-metallic-start font-bold">Periode {{ $decisionLog->period->name }}</span>
            @endif
        </div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">{{ $decisionLog->title }}</h1>
        <p class="text-xs text-outline font-mono mt-1">
            Diarsipkan pada {{ $decisionLog->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
        </p>
    </div>
    <a href="{{ route('dss.reports.index', $decisionLog->period_id ? ['period' => $decisionLog->period_id] : []) }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold w-fit">&larr; Kembali ke Laporan</a>
</div>

@if ($decisionLog->notes)
    <div class="admin-card p-4 sm:p-5 mb-6 border-l-4 border-l-metallic-start text-sm text-on-surface-var">
        <strong class="text-primary">Catatan Owner:</strong> {{ $decisionLog->notes }}
    </div>
@endif

<section class="admin-card p-5 sm:p-6 mb-6">
    <h2 class="font-display text-lg font-bold text-primary mb-4">Komposisi Bobot pada Saat Evaluasi</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ($decisionLog->weights_snapshot as $w)
            <div class="p-4 rounded-xl bg-surface-container-mid border border-outline-variant/30">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="font-mono text-xs font-bold px-2 py-0.5 rounded bg-metallic-start/15 text-metallic-start">{{ $w['code'] }}</span>
                    <span class="font-mono text-sm font-bold text-primary">{{ number_format($w['weight'] * 100, 1) }}%</span>
                </div>
                <div class="text-sm font-semibold text-primary">{{ $w['name'] }}</div>
            </div>
        @endforeach
    </div>
</section>

<section class="admin-card overflow-hidden">
    <div class="p-5 sm:p-6 border-b border-outline-variant/30">
        <h2 class="font-display text-lg font-bold text-primary">Hasil Peringkat Tersimpan</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[680px]">
            <thead>
                <tr>
                    <th class="text-center">Rank</th>
                    <th>Kode</th>
                    <th>Perusahaan Asuransi</th>
                    <th class="text-right">D⁺</th>
                    <th class="text-right">D⁻</th>
                    <th class="text-right">Nilai V</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($decisionLog->results_snapshot as $row)
                    <tr>
                        <td class="text-center font-mono font-bold text-primary">#{{ $row['rank'] }}</td>
                        <td class="font-mono text-xs font-bold text-primary">{{ $row['code'] }}</td>
                        <td class="font-semibold text-primary">{{ $row['name'] }}</td>
                        <td class="text-right font-mono text-xs text-outline">{{ number_format($row['d_plus'], 4) }}</td>
                        <td class="text-right font-mono text-xs text-outline">{{ number_format($row['d_minus'], 4) }}</td>
                        <td class="text-right font-mono text-xs font-bold {{ $row['rank'] <= 3 ? 'text-metallic-start' : 'text-primary' }}">
                            {{ number_format($row['preference'], 3) }}
                        </td>
                        <td>
                            <span class="badge-read font-mono text-[10px] px-2.5 py-0.5 rounded-full">{{ $row['tier_label'] }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
