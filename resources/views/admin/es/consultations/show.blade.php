@extends('admin.layouts.app')
@section('title', 'Audit CF ' . $consultation->session_code)
@section('page-title', 'Audit Perhitungan Certainty Factor')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">
            Sistem Pakar / Audit Sesi &bull; {{ $consultation->session_code }}
        </div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">
            Audit Konsultasi: {{ $consultation->customer_name }}
        </h1>
        <p class="text-xs font-mono text-outline mt-1">
            {{ $consultation->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
            @if($consultation->customer_phone)
                &bull; {{ $consultation->customer_phone }}
            @endif
        </p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.es.consultations.index') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">&larr; Kembali ke Riwayat</a>
        <a href="{{ route('es.result', $consultation->session_code) }}" target="_blank" class="btn-metallic px-5 py-2.5 text-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
            <span>Lihat Tampilan Pelanggan</span>
        </a>
    </div>
</div>

{{-- Ringkasan Jawaban & Hasil Hipotesis --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="admin-card p-5 sm:p-6">
        <h2 class="font-display font-semibold text-base text-primary mb-4">Fakta &amp; CF User yang Diinput</h2>
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Fakta</th>
                        <th class="text-right">CF User</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($consultation->answers as $ans)
                        <tr>
                            <td class="font-mono text-xs font-bold text-metallic-start">{{ $ans->fact?->code ?? '—' }}</td>
                            <td>
                                <div class="text-sm font-medium text-primary">{{ $ans->fact?->label ?? '—' }}</div>
                                <div class="text-[11px] text-outline">{{ $ans->fact?->category ?? '' }}</div>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <span class="font-mono text-xs font-bold text-primary">{{ number_format($ans->cf_user, 1) }}</span>
                                <div class="text-[11px] text-outline">{{ $ans->cf_label }}</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-card p-5 sm:p-6">
        <h2 class="font-display font-semibold text-base text-primary mb-4">Peringkat CF Combine Seluruh Hipotesis</h2>
        <div class="space-y-4">
            @foreach($allHypotheses as $hyp)
                @php $isTop = $primary && ($hyp['code'] ?? '') === ($primary['code'] ?? ''); @endphp
                <div class="p-3.5 rounded-xl bg-surface-container-mid border {{ $isTop ? 'border-metallic-start/50' : 'border-outline-variant/30' }}">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="font-mono text-xs font-bold text-outline">{{ $hyp['code'] }}</span>
                            <span class="font-semibold text-sm text-primary truncate">{{ $hyp['name'] }}</span>
                            @if($isTop)
                                <span class="bg-metallic-start text-white font-mono text-[10px] px-2 py-0.5 rounded-full">Utama</span>
                            @endif
                        </div>
                        <span class="font-mono text-xs font-bold {{ $isTop ? 'text-metallic-start' : 'text-primary' }}">
                            {{ number_format($hyp['percentage'], 2) }}% (CF = {{ number_format($hyp['cf_combine'], 4) }})
                        </span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-surface-container-highest overflow-hidden mb-2">
                        <div class="h-full rounded-full {{ $isTop ? 'bg-metallic-start' : 'bg-outline' }}" style="width: {{ min(100, $hyp['percentage']) }}%;"></div>
                    </div>
                    @if(!empty($hyp['combine_steps']))
                        <div class="space-y-1 mt-2 pt-2 border-t border-outline-variant/25 font-mono text-[11px] text-on-surface-var">
                            @foreach($hyp['combine_steps'] as $step)
                                <div>Tahap {{ $step['step'] }}: {{ $step['formula'] }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Rincian Aturan yang Terpicu (Internal Audit Admin) --}}
@php
    $triggeredRules = array_values(array_filter($ruleEvaluations, fn ($r) => !empty($r['triggered'])));
@endphp
<div class="admin-card p-5 sm:p-6">
    <div class="flex items-center justify-between gap-3 mb-4">
        <div>
            <h2 class="font-display font-semibold text-base text-primary">Aturan yang Terpicu ({{ count($triggeredRules) }} dari {{ count($ruleEvaluations) }} aturan)</h2>
            <p class="text-xs text-on-surface-var mt-0.5">Rumus internal Certainty Factor: <span class="font-mono">CF_rule = MIN(CF_user premis) &times; CF_pakar</span>.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full min-w-[740px]">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Target Segmen</th>
                    <th>Premis Fakta</th>
                    <th class="text-right">CF Premis</th>
                    <th class="text-right">CF Pakar</th>
                    <th class="text-right">CF Rule</th>
                </tr>
            </thead>
            <tbody>
                @forelse($triggeredRules as $eval)
                    <tr>
                        <td class="font-mono text-xs font-bold text-primary">{{ $eval['rule_code'] }}</td>
                        <td class="font-semibold text-primary whitespace-nowrap">{{ $eval['car_type_name'] }}</td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                @foreach($eval['facts'] ?? [] as $f)
                                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-var">
                                        {{ $f['code'] }} ({{ number_format((float) ($f['cf_user'] ?? 0), 1) }})
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="text-right font-mono text-xs">{{ number_format((float) $eval['cf_premis'], 4) }}</td>
                        <td class="text-right font-mono text-xs">{{ number_format((float) $eval['cf_pakar'], 4) }}</td>
                        <td class="text-right font-mono text-xs font-bold text-metallic-start">{{ number_format((float) $eval['cf_rule'], 4) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-outline text-sm">Tidak ada aturan yang terpicu pada sesi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
