<?php

namespace App\Services;

use App\Models\Alternative;
use App\Models\Criterion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class TopsisService
{
    public const PUBLIC_PARTNERS_CACHE_KEY = 'dss_public_official_partners';

    public static function clearPublicPartnersCache(): void
    {
        Cache::forget(self::PUBLIC_PARTNERS_CACHE_KEY);
    }
    /**
     * Execute full TOPSIS calculation across active alternatives and criteria.
     *
     * @param  array<string, float>|null  $customWeights
     * @param  bool  $activeOnly
     * @return array<string, mixed>
     */
    public function calculate(?array $customWeights = null, bool $activeOnly = true): array
    {
        /** @var Collection<int, Criterion> $criteria */
        $criteria = Criterion::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $alternativesQuery = Alternative::query()
            ->with('evaluations')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($activeOnly) {
            $alternativesQuery->where('is_active', true);
        }

        /** @var Collection<int, Alternative> $alternatives */
        $alternatives = $alternativesQuery->get();

        if ($criteria->isEmpty() || $alternatives->isEmpty()) {
            return [
                'is_valid' => false,
                'error' => 'Data kriteria atau alternatif aktif belum tersedia untuk perhitungan TOPSIS.',
                'criteria' => $criteria,
                'alternatives' => $alternatives,
                'weights' => [],
                'total_weight' => 0.0,
                'matrix_x' => [],
                'sum_squares' => [],
                'divisors' => [],
                'matrix_r' => [],
                'matrix_y' => [],
                'ideal_positive' => [],
                'ideal_negative' => [],
                'distances' => [],
                'rankings' => [],
            ];
        }

        $weights = [];
        $totalWeight = 0.0;
        foreach ($criteria as $criterion) {
            $w = ($customWeights !== null && array_key_exists($criterion->code, $customWeights))
                ? (float) $customWeights[$criterion->code]
                : (float) $criterion->weight;
            $weights[$criterion->id] = $w;
            $totalWeight += $w;
        }

        $effectiveWeights = [];
        foreach ($criteria as $criterion) {
            $effectiveWeights[$criterion->id] = $totalWeight > 0
                ? ($weights[$criterion->id] / $totalWeight)
                : 0.0;
        }

        $matrixX = [];
        foreach ($alternatives as $alt) {
            $evalMap = $alt->evaluations->keyBy('criterion_id');
            foreach ($criteria as $crit) {
                $matrixX[$alt->id][$crit->id] = isset($evalMap[$crit->id])
                    ? (float) $evalMap[$crit->id]->score
                    : 1.0;
            }
        }

        $sumSquares = [];
        $divisors = [];
        foreach ($criteria as $crit) {
            $sumSq = 0.0;
            foreach ($alternatives as $alt) {
                $val = $matrixX[$alt->id][$crit->id];
                $sumSq += ($val * $val);
            }
            $sumSquares[$crit->id] = $sumSq;
            $divisors[$crit->id] = $sumSq > 0 ? sqrt($sumSq) : 1.0;
        }

        $matrixR = [];
        foreach ($alternatives as $alt) {
            foreach ($criteria as $crit) {
                $matrixR[$alt->id][$crit->id] = $matrixX[$alt->id][$crit->id] / $divisors[$crit->id];
            }
        }

        $matrixY = [];
        foreach ($alternatives as $alt) {
            foreach ($criteria as $crit) {
                $matrixY[$alt->id][$crit->id] = $effectiveWeights[$crit->id] * $matrixR[$alt->id][$crit->id];
            }
        }

        $idealPositive = [];
        $idealNegative = [];
        foreach ($criteria as $crit) {
            $colValues = [];
            foreach ($alternatives as $alt) {
                $colValues[] = $matrixY[$alt->id][$crit->id];
            }
            if ($crit->type === 'cost') {
                $idealPositive[$crit->id] = min($colValues);
                $idealNegative[$crit->id] = max($colValues);
            } else {
                $idealPositive[$crit->id] = max($colValues);
                $idealNegative[$crit->id] = min($colValues);
            }
        }

        $distances = [];
        $rankings = [];
        foreach ($alternatives as $alt) {
            $sumPos = 0.0;
            $sumNeg = 0.0;
            foreach ($criteria as $crit) {
                $y = $matrixY[$alt->id][$crit->id];
                $sumPos += pow($y - $idealPositive[$crit->id], 2);
                $sumNeg += pow($y - $idealNegative[$crit->id], 2);
            }

            $dPlus = sqrt($sumPos);
            $dMinus = sqrt($sumNeg);
            $denom = $dMinus + $dPlus;
            $preference = $denom > 0 ? ($dMinus / $denom) : 0.0;

            $distances[$alt->id] = [
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'preference' => $preference,
            ];

            $tier = self::resolveRecommendationTier($preference);

            $rankings[] = [
                'alternative' => $alt,
                'alternative_id' => $alt->id,
                'code' => $alt->code,
                'name' => $alt->name,
                'is_official_partner' => (bool) $alt->is_official_partner,
                'sort_order' => (int) $alt->sort_order,
                'scores' => $matrixX[$alt->id],
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'preference' => $preference,
                'tier_label' => $tier['label'],
                'tier_badge' => $tier['badge'],
                'tier_summary' => $tier['summary'],
            ];
        }

        usort($rankings, function (array $a, array $b) {
            $diff = $b['preference'] <=> $a['preference'];
            if ($diff !== 0) {
                return $diff;
            }
            $orderDiff = $a['sort_order'] <=> $b['sort_order'];
            if ($orderDiff !== 0) {
                return $orderDiff;
            }
            return strcmp($a['code'], $b['code']);
        });

        foreach ($rankings as $idx => &$row) {
            $row['rank'] = $idx + 1;
        }
        unset($row);

        return [
            'is_valid' => true,
            'error' => null,
            'criteria' => $criteria,
            'alternatives' => $alternatives,
            'weights' => $effectiveWeights,
            'raw_weights' => $weights,
            'total_weight' => round($totalWeight, 4),
            'matrix_x' => $matrixX,
            'sum_squares' => $sumSquares,
            'divisors' => $divisors,
            'matrix_r' => $matrixR,
            'matrix_y' => $matrixY,
            'ideal_positive' => $idealPositive,
            'ideal_negative' => $idealNegative,
            'distances' => $distances,
            'rankings' => $rankings,
        ];
    }

    /**
     * Public-safe list of official insurance partners (deliberately excluding internal B2B commission C3).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPublicOfficialPartners(): array
    {
        return Cache::remember(self::PUBLIC_PARTNERS_CACHE_KEY, now()->addHour(), function () {
            try {
                if (!Schema::hasTable('dss_alternatives') || !Schema::hasTable('dss_criteria')) {
                    return [];
                }

                $result = $this->calculate();
                if (!$result['is_valid']) {
                    return [];
                }

                $publicCriteria = $result['criteria']->reject(fn ($c) => strtoupper($c->code) === 'C3');
                $partners = [];

                foreach ($result['rankings'] as $row) {
                    if (!$row['is_official_partner']) {
                        continue;
                    }

                    $serviceHighlights = [];
                    foreach ($publicCriteria as $crit) {
                        $score = (int) ($row['scores'][$crit->id] ?? 0);
                        $labels = $crit->score_labels;
                        $serviceHighlights[] = [
                            'code' => $crit->code,
                            'criterion' => $crit->name,
                            'rating' => $score,
                            'max_rating' => 5,
                            'label' => $labels[$score] ?? null,
                        ];
                    }

                    $partners[] = [
                        'rank' => $row['rank'],
                        'code' => $row['code'],
                        'name' => $row['name'],
                        'ojk_verified' => (bool) $row['alternative']->ojk_verified,
                        'ojk_status' => $row['alternative']->ojk_license_number,
                        'contact_info' => $row['alternative']->contact_info,
                        'description' => $row['alternative']->short_description,
                        'recommendation_badge' => $row['tier_label'],
                        'service_highlights' => $serviceHighlights,
                    ];
                }

                return $partners;
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    public static function resolveRecommendationTier(float $preference): array
    {
        if ($preference >= 0.74) {
            return [
                'label' => 'Sangat Direkomendasikan',
                'badge' => 'priority',
                'summary' => 'Mitra Prioritas Utama — Keseimbangan optimal antara kualitas klaim after-sales dan profit komisi.',
            ];
        }

        if ($preference >= 0.65) {
            return [
                'label' => 'Direkomendasikan',
                'badge' => 'recommended',
                'summary' => 'Mitra Potensial — Layanan purna jual kuat dengan profil risiko reputasi terjaga.',
            ];
        }

        if ($preference >= 0.45) {
            return [
                'label' => 'Dipertimbangkan',
                'badge' => 'consider',
                'summary' => 'Perlu Negosiasi SLA — Evaluasi ulang kecepatan klaim atau struktur komisi sebelum kerja sama.',
            ];
        }

        return [
            'label' => 'Kurang Direkomendasikan',
            'badge' => 'warning',
            'summary' => 'Risiko Reputasi Tinggi — Komisi besar tidak sebanding dengan rendahnya performa layanan klaim.',
        ];
    }
}
