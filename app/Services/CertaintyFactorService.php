<?php

namespace App\Services;

use App\Models\CarType;
use App\Models\Rule;

class CertaintyFactorService
{
    public const CF_USER_OPTIONS = [
        '1.0' => 'Very Certain',
        '0.8' => 'Confident',
        '0.6' => 'Somewhat Sure',
        '0.2' => 'Unsure',
    ];

    public static function labelForCf(float $cf): string
    {
        $key = number_format($cf, 1, '.', '');

        if (isset(self::CF_USER_OPTIONS[$key])) {
            return self::CF_USER_OPTIONS[$key];
        }

        return match (true) {
            $cf >= 0.9 => 'Very Certain',
            $cf >= 0.7 => 'Confident',
            $cf >= 0.5 => 'Somewhat Sure',
            default => 'Unsure',
        };
    }

    /**
     * Evaluate active rules against selected user facts and return ranked vehicle segments.
     *
     * @param  array<string, float>  $userFacts
     * @return array<string, mixed>
     */
    public function calculate(array $userFacts): array
    {
        $normalizedFacts = [];
        foreach ($userFacts as $factCode => $cfValue) {
            $val = (float) $cfValue;
            if ($val > 0) {
                $normalizedFacts[strtoupper(trim($factCode))] = min(1.0, max(0.0, $val));
            }
        }

        $carTypes = CarType::orderBy('code')->get();
        $rules = Rule::with(['facts', 'carType'])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $triggeredByType = [];
        $allRuleEvaluations = [];

        foreach ($rules as $rule) {
            $requiredFacts = $rule->facts->sortBy('code')->values();
            $allPresent = $requiredFacts->isNotEmpty();
            $factDetails = [];
            $cfValues = [];

            foreach ($requiredFacts as $fact) {
                $isPresent = array_key_exists($fact->code, $normalizedFacts);
                $cfUser = $isPresent ? $normalizedFacts[$fact->code] : null;

                $factDetails[] = [
                    'code' => $fact->code,
                    'label' => $fact->display_label,
                    'category' => $fact->display_category,
                    'cf_user' => $cfUser,
                    'present' => $isPresent,
                ];

                if (!$isPresent) {
                    $allPresent = false;
                } else {
                    $cfValues[] = $cfUser;
                }
            }

            if ($allPresent && count($cfValues) > 0) {
                $cfPremis = min($cfValues);
                $cfPakar = (float) $rule->cf_pakar;
                $cfRule = round($cfPremis * $cfPakar, 6);

                $evaluation = [
                    'rule_code' => $rule->code,
                    'car_type_id' => $rule->car_type_id,
                    'car_type_code' => $rule->carType->code,
                    'car_type_name' => $rule->carType->display_name,
                    'description' => $rule->description,
                    'facts' => $factDetails,
                    'triggered' => true,
                    'cf_premis' => round($cfPremis, 4),
                    'cf_pakar' => round($cfPakar, 4),
                    'cf_rule' => round($cfRule, 6),
                ];

                $triggeredByType[$rule->car_type_id][] = $evaluation;
                $allRuleEvaluations[] = $evaluation;
            } else {
                $allRuleEvaluations[] = [
                    'rule_code' => $rule->code,
                    'car_type_id' => $rule->car_type_id,
                    'car_type_code' => $rule->carType->code,
                    'car_type_name' => $rule->carType->display_name,
                    'description' => $rule->description,
                    'facts' => $factDetails,
                    'triggered' => false,
                    'cf_premis' => null,
                    'cf_pakar' => round((float) $rule->cf_pakar, 4),
                    'cf_rule' => 0.0,
                ];
            }
        }

        $hypotheses = [];
        foreach ($carTypes as $carType) {
            $rulesForType = $triggeredByType[$carType->id] ?? [];
            $cfCombine = 0.0;
            $combineSteps = [];

            foreach ($rulesForType as $index => $ruleEval) {
                if ($index === 0) {
                    $cfCombine = $ruleEval['cf_rule'];
                    $combineSteps[] = [
                        'step' => 1,
                        'formula' => sprintf('CF_%s = %.4f', $ruleEval['rule_code'], $cfCombine),
                        'cf_old' => null,
                        'cf_new' => round($ruleEval['cf_rule'], 4),
                        'cf_result' => round($cfCombine, 6),
                    ];
                } else {
                    $cfOld = $cfCombine;
                    $cfNew = $ruleEval['cf_rule'];
                    $cfCombine = $cfOld + $cfNew * (1 - $cfOld);
                    $combineSteps[] = [
                        'step' => $index + 1,
                        'formula' => sprintf(
                            '%.4f + %.4f × (1 - %.4f) = %.4f',
                            $cfOld,
                            $cfNew,
                            $cfOld,
                            $cfCombine
                        ),
                        'cf_old' => round($cfOld, 4),
                        'cf_new' => round($cfNew, 4),
                        'cf_result' => round($cfCombine, 6),
                    ];
                }
            }

            $hypotheses[] = [
                'car_type_id' => $carType->id,
                'code' => $carType->code,
                'name' => $carType->display_name,
                'slug' => $carType->slug,
                'characteristics' => $carType->display_characteristics,
                'description' => $carType->display_description,
                'badge_color' => $carType->badge_color,
                'cf_combine' => round($cfCombine, 6),
                'percentage' => round($cfCombine * 100, 2),
                'triggered_rules_count' => count($rulesForType),
                'triggered_rules' => $rulesForType,
                'combine_steps' => $combineSteps,
            ];
        }

        usort($hypotheses, function (array $a, array $b): int {
            if ($b['cf_combine'] === $a['cf_combine']) {
                return strcmp($a['code'], $b['code']);
            }

            return $b['cf_combine'] <=> $a['cf_combine'];
        });

        $triggeredHypotheses = array_values(array_filter(
            $hypotheses,
            fn (array $item) => $item['cf_combine'] > 0
        ));

        $primary = $triggeredHypotheses[0] ?? null;
        $alternatives = count($triggeredHypotheses) > 1
            ? array_slice($triggeredHypotheses, 1)
            : [];

        return [
            'input_facts' => $normalizedFacts,
            'primary' => $primary,
            'alternatives' => $alternatives,
            'all_hypotheses' => $hypotheses,
            'rule_evaluations' => $allRuleEvaluations,
        ];
    }
}
