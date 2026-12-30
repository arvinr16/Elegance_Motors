<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\DecisionLog;
use App\Models\DssPeriod;
use App\Models\OjkReference;
use App\Services\TopsisService;
use Database\Seeders\DssBaselineSeeder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly TopsisService $topsis) {}

    /**
     * Halaman Ringkasan SPK per Periode + Grafik Statistik & Riwayat Antar Periode.
     */
    public function index(Request $request)
    {
        $periods = DssPeriod::query()
            ->ordered()
            ->withCount(['criteria', 'alternatives', 'decisionLogs'])
            ->get();

        if ($periods->isEmpty()) {
            DssBaselineSeeder::ensureDefaultPeriod();
            $periods = DssPeriod::query()
                ->ordered()
                ->withCount(['criteria', 'alternatives', 'decisionLogs'])
                ->get();
        }

        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period') ?: null);
        $activePeriod = DssPeriod::getActive();

        $result = $this->topsis->calculate(null, true, $selectedPeriod);

        $altStats = Alternative::query()
            ->where('period_id', $selectedPeriod->id)
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count, SUM(CASE WHEN is_official_partner = 1 THEN 1 ELSE 0 END) as official_count')
            ->first();

        $totalAlternatives = (int) ($altStats->total ?? 0);
        $activeAlternatives = (int) ($altStats->active_count ?? 0);
        $officialPartnersCount = (int) ($altStats->official_count ?? 0);

        $latestLogs = DecisionLog::query()
            ->where('period_id', $selectedPeriod->id)
            ->latest()
            ->take(5)
            ->get();

        $rankings = $result['rankings'] ?? [];
        $topThree = array_slice($rankings, 0, 3);
        $topPartner = $topThree[0] ?? null;

        $avgPreference = 0.0;
        $tierCounts = [
            'priority' => 0,
            'recommended' => 0,
            'consider' => 0,
            'warning' => 0,
        ];

        $chartLabels = [];
        $chartScores = [];
        $chartColors = [];

        foreach ($rankings as $row) {
            $avgPreference += $row['preference'];
            if (isset($tierCounts[$row['tier_badge']])) {
                $tierCounts[$row['tier_badge']]++;
            }

            $chartLabels[] = $row['code'] . ' - ' . $row['name'];
            $chartScores[] = round($row['preference'], 4);
            $chartColors[] = match (true) {
                $row['rank'] === 1 => '#e23644',
                $row['rank'] === 2 => '#38bdf8',
                $row['rank'] === 3 => '#f59e0b',
                $row['preference'] >= 0.65 => '#10b981',
                $row['preference'] >= 0.45 => '#64748b',
                default => '#ef4444',
            };
        }

        if (count($rankings) > 0) {
            $avgPreference = $avgPreference / count($rankings);
        }

        // Grafik Radar Top 3
        $radarLabels = [];
        foreach ($result['criteria'] ?? [] as $crit) {
            $radarLabels[] = $crit->code . ': ' . $crit->name;
        }

        $radarDatasets = [];
        $radarPalette = [
            ['border' => '#e23644', 'bg' => 'rgba(226, 54, 68, 0.18)'],
            ['border' => '#38bdf8', 'bg' => 'rgba(56, 189, 248, 0.15)'],
            ['border' => '#f59e0b', 'bg' => 'rgba(245, 158, 11, 0.15)'],
        ];

        foreach ($topThree as $idx => $row) {
            $scores = [];
            foreach ($result['criteria'] as $crit) {
                $scores[] = (int) ($row['scores'][$crit->id] ?? 0);
            }
            $radarDatasets[] = [
                'label' => '#' . $row['rank'] . ' ' . $row['name'],
                'data' => $scores,
                'borderColor' => $radarPalette[$idx]['border'],
                'backgroundColor' => $radarPalette[$idx]['bg'],
                'borderWidth' => 2.5,
                'pointBackgroundColor' => $radarPalette[$idx]['border'],
                'pointRadius' => 4,
            ];
        }

        // Grafik Doughnut Komposisi Bobot Kriteria pada Periode Terpilih
        $weightChartLabels = [];
        $weightChartValues = [];
        $weightChartColors = ['#e23644', '#38bdf8', '#f59e0b', '#10b981', '#8b5cf6', '#ec4899', '#14b8a6'];
        foreach ($result['criteria'] ?? [] as $idx => $crit) {
            $weightChartLabels[] = $crit->code . ' — ' . $crit->name;
            $weightChartValues[] = round(($result['weights'][$crit->id] ?? $crit->weight) * 100, 1);
        }

        // Ringkasan Histori Antar Periode + Grafik Tren
        $periodSummaries = $this->topsis->summarizePeriods($periods);
        $chronologicalSummaries = array_reverse($periodSummaries);

        $trendLabels = [];
        $trendTopScores = [];
        $trendAvgScores = [];
        $trendTopNames = [];
        foreach ($chronologicalSummaries as $summary) {
            $trendLabels[] = $summary['period']->name;
            $trendTopScores[] = round($summary['top_preference'], 4);
            $trendAvgScores[] = round($summary['avg_preference'], 4);
            $trendTopNames[] = $summary['top_name'] ?? '—';
        }

        $monthOptions = DssPeriod::monthOptions();

        return view('dss.dashboard', compact(
            'periods',
            'selectedPeriod',
            'activePeriod',
            'result',
            'totalAlternatives',
            'activeAlternatives',
            'officialPartnersCount',
            'avgPreference',
            'tierCounts',
            'latestLogs',
            'topThree',
            'topPartner',
            'chartLabels',
            'chartScores',
            'chartColors',
            'radarLabels',
            'radarDatasets',
            'weightChartLabels',
            'weightChartValues',
            'weightChartColors',
            'periodSummaries',
            'trendLabels',
            'trendTopScores',
            'trendAvgScores',
            'trendTopNames',
            'monthOptions'
        ));
    }

    /**
     * Halaman Terpadu: Kustom Sistem Pendukung Keputusan (4 Modul dalam 1 Halaman).
     * Berisi tab: Matriks TOPSIS, Simulasi Bobot, Kriteria & Bobot, dan Mitra Asuransi.
     */
    public function custom(Request $request)
    {
        $periods = DssPeriod::query()
            ->ordered()
            ->withCount(['criteria', 'alternatives'])
            ->get();

        if ($periods->isEmpty()) {
            DssBaselineSeeder::ensureDefaultPeriod();
            $periods = DssPeriod::query()
                ->ordered()
                ->withCount(['criteria', 'alternatives'])
                ->get();
        }

        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period') ?: null);
        $activePeriod = DssPeriod::getActive();

        $allowedTabs = ['topsis', 'simulation', 'criteria', 'alternatives'];
        $activeTab = in_array($request->query('tab'), $allowedTabs, true)
            ? (string) $request->query('tab')
            : 'topsis';

        // 1. Perhitungan TOPSIS periode terpilih (digunakan oleh Tab Matriks TOPSIS & Simulasi)
        $result = $this->topsis->calculate(null, true, $selectedPeriod);

        // 2. Data Tab Simulasi Bobot (dinamis mengikuti kriteria periode terpilih)
        $baselineCriteria = $result['criteria'];
        $criteriaCodes = $baselineCriteria->pluck('code')->map(fn ($c) => strtoupper($c))->all();
        $hasStandardFour = empty(array_diff(['C1', 'C2', 'C3', 'C4'], $criteriaCodes));

        $currentPeriodWeights = [];
        foreach ($baselineCriteria as $crit) {
            $currentPeriodWeights[$crit->code] = round($crit->weight * 100, 2);
        }

        $presets = [
            'current' => [
                'label' => 'Bobot Periode ' . $selectedPeriod->name,
                'description' => 'Menggunakan komposisi bobot resmi yang saat ini tersimpan pada periode ' . $selectedPeriod->name . '.',
                'weights' => $currentPeriodWeights,
            ],
        ];

        if ($hasStandardFour && count($criteriaCodes) === 4) {
            $presets['customer_first'] = [
                'label' => 'Prioritas Kepuasan & Reputasi',
                'description' => 'Memaksimalkan kecepatan & persetujuan klaim (80%) untuk melindungi reputasi showroom.',
                'weights' => ['C1' => 45, 'C2' => 35, 'C3' => 5, 'C4' => 15],
            ];
            $presets['profit_focused'] = [
                'label' => 'Agresif Profit / Komisi',
                'description' => 'Menguji dampak jika showroom menaikkan bobot komisi kemitraan hingga 45%.',
                'weights' => ['C1' => 25, 'C2' => 20, 'C3' => 45, 'C4' => 10],
            ];
            $presets['network_focused'] = [
                'label' => 'Ekspansi Nasional / Bengkel',
                'description' => 'Prioritas luas jaringan bengkel rekanan (35%) untuk pembeli lintas kota & korporasi.',
                'weights' => ['C1' => 25, 'C2' => 25, 'C3' => 15, 'C4' => 35],
            ];
        }

        $selectedPreset = $request->query('preset');
        $inputPercentWeights = [];

        if ($selectedPreset && isset($presets[$selectedPreset])) {
            $inputPercentWeights = $presets[$selectedPreset]['weights'];
        } elseif ($request->has('weights') && is_array($request->query('weights'))) {
            foreach ($baselineCriteria as $crit) {
                $val = (float) ($request->query('weights')[$crit->code] ?? ($crit->weight * 100));
                $inputPercentWeights[$crit->code] = max(0, min(100, $val));
            }
        } else {
            $inputPercentWeights = $currentPeriodWeights;
            $selectedPreset = 'current';
        }

        $customWeightsDecimal = [];
        $sumPercent = array_sum($inputPercentWeights);
        foreach ($inputPercentWeights as $code => $pct) {
            $customWeightsDecimal[$code] = $sumPercent > 0 ? ($pct / $sumPercent) : 0;
        }

        $simulated = $this->topsis->calculate($customWeightsDecimal, true, $selectedPeriod);

        $baselineRankMap = [];
        foreach ($result['rankings'] as $row) {
            $baselineRankMap[$row['alternative_id']] = [
                'rank' => $row['rank'],
                'preference' => $row['preference'],
            ];
        }

        // 3. Data Tab Kriteria & Bobot (periode terpilih)
        $criteria = $selectedPeriod->criteria()->get();
        $totalWeight = round($criteria->sum('weight'), 4);
        $nextCriterionNumber = $criteria->count() + 1;
        $suggestedCriterionCode = 'C' . $nextCriterionNumber;
        while ($criteria->contains(fn ($c) => strtoupper($c->code) === $suggestedCriterionCode)) {
            $nextCriterionNumber++;
            $suggestedCriterionCode = 'C' . $nextCriterionNumber;
        }

        // 4. Data Tab Mitra Asuransi (periode terpilih + pencarian & filter)
        $altQuery = Alternative::query()
            ->where('period_id', $selectedPeriod->id)
            ->with('evaluations')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($search = trim((string) $request->query('search', ''))) {
            $altQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('ojk_license_number', 'like', "%{$search}%");
            });
        }

        if ($request->query('filter') === 'official') {
            $altQuery->where('is_official_partner', true);
        } elseif ($request->query('filter') === 'active') {
            $altQuery->where('is_active', true);
        } elseif ($request->query('filter') === 'inactive') {
            $altQuery->where('is_active', false);
        } elseif ($request->query('filter') === 'ojk') {
            $altQuery->where('ojk_verified', true);
        }

        $alternatives = $altQuery->get();
        $ojkCount = OjkReference::count();
        $monthOptions = DssPeriod::monthOptions();

        return view('dss.custom', compact(
            'periods',
            'selectedPeriod',
            'activePeriod',
            'activeTab',
            'result',
            'simulated',
            'presets',
            'selectedPreset',
            'inputPercentWeights',
            'sumPercent',
            'baselineRankMap',
            'criteria',
            'totalWeight',
            'suggestedCriterionCode',
            'alternatives',
            'ojkCount',
            'monthOptions'
        ));
    }

    /**
     * Kompatibilitas route lama Matriks TOPSIS -> buka halaman Kustom SPK tab Matriks TOPSIS.
     */
    public function topsis(Request $request)
    {
        $request->query->set('tab', 'topsis');
        return $this->custom($request);
    }

    /**
     * Kompatibilitas route lama Simulasi Bobot -> buka halaman Kustom SPK tab Simulasi Bobot.
     */
    public function simulation(Request $request)
    {
        $request->query->set('tab', 'simulation');
        return $this->custom($request);
    }
}
