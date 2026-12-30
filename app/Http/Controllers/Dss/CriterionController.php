<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DssPeriod;
use App\Models\Evaluation;
use App\Services\TopsisService;
use Database\Seeders\DssBaselineSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CriterionController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        $period = DssPeriod::resolveSelected($request->integer('period') ?: null);

        return redirect()->route('dss.custom', [
            'period' => $period?->id,
            'tab' => 'criteria',
        ]);
    }

    /**
     * Tambah kriteria baru pada periode tertentu (otomatis mengisi skor awal 3 ke alternatif periode).
     */
    public function store(Request $request): RedirectResponse
    {
        $period = DssPeriod::resolveSelected($request->integer('period_id') ?: null);
        if (!$period) {
            return back()->with('error', 'Periode SPK belum dipilih.');
        }

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('dss_criteria', 'code')->where('period_id', $period->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'weight_percent' => ['required', 'numeric', 'min:0.5', 'max:100'],
            'type' => ['required', 'in:benefit,cost'],
            'score_5_label' => ['required', 'string', 'max:120'],
            'score_4_label' => ['nullable', 'string', 'max:120'],
            'score_3_label' => ['nullable', 'string', 'max:120'],
            'score_2_label' => ['nullable', 'string', 'max:120'],
            'score_1_label' => ['required', 'string', 'max:120'],
        ]);

        DB::transaction(function () use ($validated, $period) {
            $criterion = Criterion::create([
                'period_id' => $period->id,
                'code' => strtoupper(trim($validated['code'])),
                'name' => trim($validated['name']),
                'description' => $validated['description'] ?? null,
                'weight' => round(((float) $validated['weight_percent']) / 100, 4),
                'type' => $validated['type'],
                'score_5_label' => trim($validated['score_5_label']),
                'score_4_label' => $validated['score_4_label'] ?: 'Baik (Skor 4)',
                'score_3_label' => $validated['score_3_label'] ?: 'Cukup (Skor 3)',
                'score_2_label' => $validated['score_2_label'] ?: 'Kurang (Skor 2)',
                'score_1_label' => trim($validated['score_1_label']),
                'sort_order' => (int) ($period->criteria()->max('sort_order') ?? 0) + 1,
            ]);

            $alternatives = Alternative::where('period_id', $period->id)->get(['id']);
            foreach ($alternatives as $alt) {
                Evaluation::firstOrCreate(
                    [
                        'alternative_id' => $alt->id,
                        'criterion_id' => $criterion->id,
                    ],
                    [
                        'score' => 3,
                        'notes' => 'Skor awal otomatis untuk kriteria baru',
                    ]
                );
            }
        });

        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.custom', ['period' => $period->id, 'tab' => 'criteria'])
            ->with('success', "Kriteria {$validated['code']} ({$validated['name']}) ditambahkan ke periode {$period->name}. Pastikan total seluruh bobot disesuaikan menjadi 100%.");
    }

    /**
     * Perbarui seluruh bobot kriteria pada periode terpilih (total harus tepat 100%).
     */
    public function updateWeights(Request $request): RedirectResponse
    {
        $period = DssPeriod::resolveSelected($request->integer('period_id') ?: null);
        if (!$period) {
            return back()->with('error', 'Periode SPK belum ditemukan.');
        }

        $validated = $request->validate([
            'weights' => ['required', 'array'],
            'weights.*' => ['required', 'numeric', 'min:0.01', 'max:100'],
            'normalize_auto' => ['nullable', 'boolean'],
            'return_tab' => ['nullable', 'in:criteria,simulation,topsis'],
        ]);

        $rawMap = array_map('floatval', $validated['weights']);
        $totalPercent = array_sum($rawMap);

        if ($request->boolean('normalize_auto')) {
            if ($totalPercent <= 0) {
                return back()->withErrors(['weights' => 'Total bobot simulasi harus lebih besar dari 0%.']);
            }
            $normalized = [];
            $keys = array_keys($rawMap);
            $running = 0.0;
            foreach ($keys as $idx => $key) {
                if ($idx === count($keys) - 1) {
                    $normalized[$key] = round(100.0 - $running, 2);
                } else {
                    $pct = round(($rawMap[$key] / $totalPercent) * 100, 2);
                    $normalized[$key] = $pct;
                    $running += $pct;
                }
            }
            $rawMap = $normalized;
        } elseif (abs($totalPercent - 100.0) > 0.05) {
            return redirect()
                ->route('dss.custom', ['period' => $period->id, 'tab' => 'criteria'])
                ->withInput()
                ->withErrors(['weights' => 'Total seluruh bobot kriteria harus tepat 100% (1.00). Saat ini: ' . number_format($totalPercent, 2) . '%.']);
        }

        DB::transaction(function () use ($rawMap, $period) {
            foreach ($rawMap as $criterionKey => $percentValue) {
                $query = Criterion::where('period_id', $period->id);
                if (is_numeric($criterionKey)) {
                    $query->where('id', (int) $criterionKey);
                } else {
                    $query->where('code', strtoupper((string) $criterionKey));
                }
                $query->update([
                    'weight' => round(((float) $percentValue) / 100, 4),
                ]);
            }
        });

        TopsisService::clearPublicPartnersCache();

        $returnTab = $validated['return_tab'] ?? 'criteria';

        return redirect()
            ->route('dss.custom', ['period' => $period->id, 'tab' => $returnTab])
            ->with('success', "Bobot kriteria periode {$period->name} berhasil diperbarui. Hasil TOPSIS & grafik otomatis tersinkronisasi.");
    }

    /**
     * Perbarui detail kriteria dan label skala skor 1-5.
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
        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.custom', ['period' => $criterion->period_id, 'tab' => 'criteria'])
            ->with('success', "Detail kriteria {$criterion->code} ({$criterion->name}) berhasil diperbarui.");
    }

    /**
     * Hapus satu kriteria pada periode terpilih (minimal 1 kriteria harus tersisa).
     */
    public function destroy(Criterion $criterion): RedirectResponse
    {
        $periodId = $criterion->period_id;
        if (Criterion::where('period_id', $periodId)->count() <= 1) {
            return redirect()
                ->route('dss.custom', ['period' => $periodId, 'tab' => 'criteria'])
                ->with('error', 'Minimal harus ada 1 kriteria pada setiap periode SPK.');
        }

        $label = "{$criterion->code} ({$criterion->name})";
        $criterion->delete();
        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.custom', ['period' => $periodId, 'tab' => 'criteria'])
            ->with('success', "Kriteria {$label} berhasil dihapus. Silakan sesuaikan ulang total bobot kriteria menjadi 100%.");
    }

    /**
     * Pulihkan bobot & kriteria periode terpilih ke acuan standar (35%, 30%, 20%, 15%).
     */
    public function resetWeights(Request $request): RedirectResponse
    {
        $period = DssPeriod::resolveSelected($request->integer('period_id') ?: null);
        if (!$period) {
            return back()->with('error', 'Periode SPK belum ditemukan.');
        }

        DB::transaction(function () use ($period) {
            $baselineCodes = [];
            foreach (DssBaselineSeeder::baselineCriteria() as $item) {
                $baselineCodes[] = $item['code'];
                $crit = Criterion::updateOrCreate(
                    [
                        'period_id' => $period->id,
                        'code' => $item['code'],
                    ],
                    array_merge($item, ['period_id' => $period->id])
                );

                // Pastikan seluruh alternatif periode ini memiliki evaluasi untuk kriteria ini
                $altIds = Alternative::where('period_id', $period->id)->pluck('id');
                foreach ($altIds as $altId) {
                    Evaluation::firstOrCreate(
                        [
                            'alternative_id' => $altId,
                            'criterion_id' => $crit->id,
                        ],
                        [
                            'score' => 3,
                        ]
                    );
                }
            }

            Criterion::where('period_id', $period->id)
                ->whereNotIn('code', $baselineCodes)
                ->delete();
        });

        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.custom', ['period' => $period->id, 'tab' => 'criteria'])
            ->with('success', "Bobot & parameter kriteria periode {$period->name} dikembalikan ke acuan standar (C1: 35%, C2: 30%, C3: 20%, C4: 15%).");
    }
}
