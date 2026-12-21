@extends('admin.layouts.app')
@section('title', 'TOPSIS Matrix')
@section('page-title', 'TOPSIS Calculation Breakdown (6 Steps)')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="font-mono text-[11px] text-outline tracking-widest uppercase mb-1">Insurance DSS / Methodology</div>
        <h1 class="font-display font-bold text-xl sm:text-2xl text-primary">6-Step TOPSIS Matrix Breakdown</h1>
        <p class="text-xs sm:text-sm text-on-surface-var mt-1">Complete mathematical transparency across every normalization, weighting, and distance matrix.</p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('dss.reports.export-csv') }}" class="btn-ghost px-4 py-2.5 text-xs font-semibold">Export CSV</a>
        <a href="{{ route('dss.reports.print') }}" target="_blank" class="btn-metallic px-5 py-2.5 text-xs">Print A4 Report</a>
    </div>
</div>

<div class="admin-card p-4 sm:p-5 mb-6 border-l-4 border-l-sky-500">
    <p class="text-xs sm:text-sm text-on-surface-var leading-relaxed">
        <strong class="text-primary">Methodology Note (All Criteria = Benefit):</strong>
        Raw indicators (claim turnaround days, approval percentage, partnership commission, and workshop count) are standardized onto a <strong class="text-primary">1–5 Benefit scale (higher = better)</strong>, keeping Positive Ideal (<code>A⁺ = MAX</code>) and Negative Ideal (<code>A⁻ = MIN</code>) consistent.
    </p>
</div>

@if (!$result['is_valid'])
    <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-700 dark:text-red-400 text-sm">{{ $result['error'] }}</div>
@else
    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Step 1</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Decision Matrix (X) &amp; Normalization Divisors</h2>
            <p class="text-xs text-on-surface-var">1–5 evaluation scores per insurer alongside the root sum of squares &radic;(&Sigma; X<sub>ij</sub>&sup2;).</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[680px]">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Insurance Company</th>
                        @foreach ($result['criteria'] as $crit)
                            <th class="text-center">{{ $crit->code }} - {{ $crit->display_name }}</th>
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
                        <td colspan="2" class="text-primary">Sum of Squares (&Sigma; X<sub>ij</sub>&sup2;)</td>
                        @foreach ($result['criteria'] as $crit)
                            <td class="text-center font-mono text-xs text-primary">{{ number_format($result['sum_squares'][$crit->id], 0) }}</td>
                        @endforeach
                    </tr>
                    <tr class="bg-metallic-start/10 font-bold">
                        <td colspan="2" class="text-metallic-start">Normalization Divisor (&radic;&Sigma; X<sub>ij</sub>&sup2;)</td>
                        @foreach ($result['criteria'] as $crit)
                            <td class="text-center font-mono text-xs text-metallic-start">{{ number_format($result['divisors'][$crit->id], 3) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Step 2</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Normalized Decision Matrix (R)</h2>
            <p class="text-xs text-on-surface-var">Formula: <code>R_ij = X_ij / sqrt(sum(X_ij^2))</code>.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[680px]">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Insurance Company</th>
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

    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Step 3</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Weighted Normalized Matrix (Y)</h2>
            <p class="text-xs text-on-surface-var">Formula: <code>Y_ij = W_j &times; R_ij</code>.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[680px]">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Insurance Company</th>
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

    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start/15 text-metallic-start font-bold">Step 4</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Positive Ideal (A⁺) &amp; Negative Ideal (A⁻) Solutions</h2>
            <p class="text-xs text-on-surface-var">For Benefit criteria: <code>A⁺ = MAX(Y)</code> and <code>A⁻ = MIN(Y)</code>.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[620px]">
                <thead>
                    <tr>
                        <th>Ideal Solution</th>
                        @foreach ($result['criteria'] as $crit)
                            <th class="text-center">{{ $crit->code }} ({{ ucfirst($crit->type) }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-emerald-500/10">
                        <td class="font-bold text-emerald-700 dark:text-emerald-400">A⁺ (Positive Ideal Solution)</td>
                        @foreach ($result['criteria'] as $crit)
                            <td class="text-center font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400">
                                {{ number_format($result['ideal_positive'][$crit->id], 4) }}
                            </td>
                        @endforeach
                    </tr>
                    <tr class="bg-red-500/10">
                        <td class="font-bold text-red-700 dark:text-red-400">A⁻ (Negative Ideal Solution)</td>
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

    <section class="admin-card overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-outline-variant/30">
            <span class="font-mono text-[10px] uppercase px-2.5 py-0.5 rounded bg-metallic-start text-white font-bold">Steps 5 &amp; 6</span>
            <h2 class="font-display text-lg font-bold text-primary mt-2">Euclidean Distances (D⁺, D⁻), Preference Score (V) &amp; Final Ranking</h2>
            <p class="text-xs text-on-surface-var">Formula: <code>V_i = D_i⁻ / (D_i⁻ + D_i⁺)</code>, sorted from highest to lowest score.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[780px]">
                <thead>
                    <tr>
                        <th class="text-center">Rank</th>
                        <th>Code</th>
                        <th>Insurance Company</th>
                        <th class="text-right">Positive Distance (D⁺)</th>
                        <th class="text-right">Negative Distance (D⁻)</th>
                        <th class="text-right">Score V (3 Dec)</th>
                        <th class="text-right">Score V (6 Dec)</th>
                        <th>Recommendation Tier</th>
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

    <section class="admin-card p-5 sm:p-6">
        <h2 class="font-display text-lg font-bold text-primary mb-1">Archive Current Decision Snapshot</h2>
        <p class="text-xs text-on-surface-var mb-4">Freeze the current weights and ranking into management decision history.</p>
        <form action="{{ route('dss.reports.snapshot.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="snapshot_title" class="admin-label">Evaluation Title</label>
                    <input type="text" id="snapshot_title" name="title" class="admin-input" required
                           value="Insurance Partner Evaluation - {{ now()->timezone('Asia/Jakarta')->format('F Y') }}">
                </div>
                <div>
                    <label for="snapshot_notes" class="admin-label">Management Notes (Optional)</label>
                    <input type="text" id="snapshot_notes" name="notes" class="admin-input"
                           placeholder="e.g. Approved Top 3 insurers as official showroom partners.">
                </div>
            </div>
            <button type="submit" class="btn-metallic px-6 py-2.5 text-xs">Save Decision Snapshot</button>
        </form>
    </section>
@endif
@endsection
