<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\DecisionLog;
use App\Services\TopsisService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly TopsisService $topsis) {}

    public function index()
    {
        $result = $this->topsis->calculate();
        $altStats = Alternative::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count, SUM(CASE WHEN is_official_partner = 1 THEN 1 ELSE 0 END) as official_count')
            ->first();
        $totalAlternatives = (int) ($altStats->total ?? 0);
        $activeAlternatives = (int) ($altStats->active_count ?? 0);
        $officialPartnersCount = (int) ($altStats->official_count ?? 0);
        $latestLogs = DecisionLog::latest()->take(4)->get();

        $topThree = array_slice($result['rankings'] ?? [], 0, 3);
        $topPartner = $topThree[0] ?? null;

        $chartLabels = [];
        $chartScores = [];
        $chartColors = [];
        foreach ($result['rankings'] ?? [] as $row) {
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

        return view('dss.dashboard', compact(
            'result',
            'totalAlternatives',
            'activeAlternatives',
            'officialPartnersCount',
            'latestLogs',
            'topThree',
            'topPartner',
            'chartLabels',
            'chartScores',
            'chartColors',
            'radarLabels',
            'radarDatasets'
        ));
    }

    public function topsis()
    {
        $result = $this->topsis->calculate();

        return view('dss.topsis', compact('result'));
    }

    public function simulation(Request $request)
    {
        $baseline = $this->topsis->calculate();

        $presets = [
            'baseline' => [
                'label' => 'Standar Elegance Motors (Acuan)',
                'description' => 'Keseimbangan optimal kualitas klaim (65%), profit komisi (20%), dan jaringan bengkel (15%).',
                'weights' => ['C1' => 35, 'C2' => 30, 'C3' => 20, 'C4' => 15],
            ],
            'customer_first' => [
                'label' => 'Prioritas Kepuasan & Reputasi',
                'description' => 'Memaksimalkan kecepatan & persetujuan klaim untuk melindungi brand premium showroom.',
                'weights' => ['C1' => 45, 'C2' => 35, 'C3' => 5, 'C4' => 15],
            ],
            'profit_focused' => [
                'label' => 'Agresif Profit / Komisi',
                'description' => 'Menguji dampak jika showroom menaikkan bobot komisi kemitraan hingga 45%.',
                'weights' => ['C1' => 25, 'C2' => 20, 'C3' => 45, 'C4' => 10],
            ],
            'network_focused' => [
                'label' => 'Ekspansi Nasional / Bengkel',
                'description' => 'Prioritas luas jaringan bengkel rekanan untuk pembeli lintas kota & korporasi.',
                'weights' => ['C1' => 25, 'C2' => 25, 'C3' => 15, 'C4' => 35],
            ],
        ];

        $selectedPreset = $request->query('preset');
        $inputPercentWeights = [];

        if ($selectedPreset && isset($presets[$selectedPreset])) {
            $inputPercentWeights = $presets[$selectedPreset]['weights'];
        } elseif ($request->has('weights') && is_array($request->query('weights'))) {
            foreach ($baseline['criteria'] as $crit) {
                $val = (float) ($request->query('weights')[$crit->code] ?? ($crit->weight * 100));
                $inputPercentWeights[$crit->code] = max(0, min(100, $val));
            }
        } else {
            foreach ($baseline['criteria'] as $crit) {
                $inputPercentWeights[$crit->code] = round($crit->weight * 100, 2);
            }
            $selectedPreset = 'baseline';
        }

        $customWeightsDecimal = [];
        $sumPercent = array_sum($inputPercentWeights);
        foreach ($inputPercentWeights as $code => $pct) {
            $customWeightsDecimal[$code] = $sumPercent > 0 ? ($pct / $sumPercent) : 0;
        }

        $simulated = $this->topsis->calculate($customWeightsDecimal);

        $baselineRankMap = [];
        foreach ($baseline['rankings'] as $row) {
            $baselineRankMap[$row['alternative_id']] = [
                'rank' => $row['rank'],
                'preference' => $row['preference'],
            ];
        }

        return view('dss.simulation', compact(
            'baseline',
            'simulated',
            'presets',
            'selectedPreset',
            'inputPercentWeights',
            'sumPercent',
            'baselineRankMap'
        ));
    }
}
