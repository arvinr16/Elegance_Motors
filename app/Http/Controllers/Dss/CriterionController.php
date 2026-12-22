<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\Criterion;
use App\Services\TopsisService;
use Database\Seeders\DssBaselineSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CriterionController extends Controller
{
    public function index()
    {
        $criteria = Criterion::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $totalWeight = round($criteria->sum('weight'), 4);

        return view('dss.criteria.index', compact('criteria', 'totalWeight'));
    }

    /**
     * Update all criteria weights together ensuring total weight = 100% (1.00).
     */
    public function updateWeights(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'weights' => ['required', 'array'],
            'weights.*' => ['required', 'numeric', 'min:0.01', 'max:100'],
        ]);

        $totalPercent = array_sum(array_map('floatval', $validated['weights']));
        if (abs($totalPercent - 100.0) > 0.05) {
            return back()
                ->withInput()
                ->withErrors(['weights' => 'Total seluruh bobot kriteria harus tepat 100% (1.00). Saat ini: ' . number_format($totalPercent, 2) . '%.']);
        }

        DB::transaction(function () use ($validated) {
            foreach ($validated['weights'] as $criterionId => $percentValue) {
                Criterion::where('id', $criterionId)->update([
                    'weight' => round(((float) $percentValue) / 100, 4),
                ]);
            }
        });

        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.criteria.index')
            ->with('success', 'Bobot kriteria berhasil diperbarui. Hasil peringkat TOPSIS otomatis disesuaikan.');
    }

    /**
     * Update criterion metadata and score labels.
     */
    public function update(Request $request, Criterion $criterion): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:benefit,cost'],
            'score_5_label' => ['required', 'string', 'max:120'],
            'score_4_label' => ['nullable', 'string', 'max:120'],
            'score_3_label' => ['nullable', 'string', 'max:120'],
            'score_2_label' => ['nullable', 'string', 'max:120'],
            'score_1_label' => ['required', 'string', 'max:120'],
        ]);

        $criterion->update($validated);

        return redirect()
            ->route('dss.criteria.index')
            ->with('success', "Detail kriteria {$criterion->code} ({$criterion->name}) berhasil diperbarui.");
    }

    /**
     * Restore default baseline weights (0.35, 0.30, 0.20, 0.15) and benefit types.
     */
    public function resetWeights(): RedirectResponse
    {
        DB::transaction(function () {
            foreach (DssBaselineSeeder::baselineCriteria() as $item) {
                Criterion::where('code', $item['code'])->update([
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'weight' => $item['weight'],
                    'type' => $item['type'],
                    'score_5_label' => $item['score_5_label'],
                    'score_4_label' => $item['score_4_label'],
                    'score_3_label' => $item['score_3_label'],
                    'score_2_label' => $item['score_2_label'],
                    'score_1_label' => $item['score_1_label'],
                ]);
            }
        });

        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.criteria.index')
            ->with('success', 'Bobot & parameter kriteria berhasil dikembalikan ke acuan standar (C1: 35%, C2: 30%, C3: 20%, C4: 15%).');
    }
}
