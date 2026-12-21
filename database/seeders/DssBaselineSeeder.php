<?php

namespace Database\Seeders;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Evaluation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DssBaselineSeeder extends Seeder
{
    public static function baselineCriteria(): array
    {
        return [
            [
                'code' => 'C1',
                'name' => 'Claim Processing Speed',
                'description' => 'Turnaround speed from initial claim filing to workshop repair authorization (1-5 benefit scale where faster turnaround earns a higher score).',
                'weight' => 0.35,
                'type' => 'benefit',
                'score_5_label' => '1–3 Business Days',
                'score_4_label' => '4–7 Business Days',
                'score_3_label' => '8–14 Business Days',
                'score_2_label' => '15–30 Business Days',
                'score_1_label' => '>30 Business Days',
                'sort_order' => 1,
            ],
            [
                'code' => 'C2',
                'name' => 'Claim Approval Rate',
                'description' => 'Percentage of valid policyholder claims approved transparently without administrative friction.',
                'weight' => 0.30,
                'type' => 'benefit',
                'score_5_label' => '91–100%',
                'score_4_label' => '81–90%',
                'score_3_label' => '71–80%',
                'score_2_label' => '60–70%',
                'score_1_label' => '<60%',
                'sort_order' => 2,
            ],
            [
                'code' => 'C3',
                'name' => 'Partnership Commission Rate',
                'description' => 'B2B commercial commission percentage earned by the dealership per issued motor policy (internal management metric).',
                'weight' => 0.20,
                'type' => 'benefit',
                'score_5_label' => '>20%',
                'score_4_label' => '16–20%',
                'score_3_label' => '11–15%',
                'score_2_label' => '5–10%',
                'score_1_label' => '<5%',
                'sort_order' => 3,
            ],
            [
                'code' => 'C4',
                'name' => 'Authorized Workshop Network',
                'description' => 'Total number of authorized OEM and standardized partner body shops nationwide supporting after-sales repairs.',
                'weight' => 0.15,
                'type' => 'benefit',
                'score_5_label' => '>1,000 Workshops',
                'score_4_label' => '501–1,000 Workshops',
                'score_3_label' => '201–500 Workshops',
                'score_2_label' => '50–200 Workshops',
                'score_1_label' => '<50 Workshops',
                'sort_order' => 4,
            ],
        ];
    }

    public static function baselineAlternatives(): array
    {
        return [
            ['code' => 'A1',  'name' => 'Asuransi Astra',              'scores' => ['C1' => 5, 'C2' => 5, 'C3' => 3, 'C4' => 5], 'official' => true,  'desc' => 'Flagship Garda Oto motor protection renowned for rapid digital claim authorization and an extensive nationwide OEM workshop network.'],
            ['code' => 'A2',  'name' => 'Adira Insurance',             'scores' => ['C1' => 5, 'C2' => 5, 'C3' => 4, 'C4' => 5], 'official' => true,  'desc' => 'Top-balanced partner combining fast claim turnaround, high approval reliability, broad workshop coverage, and competitive commercial terms.'],
            ['code' => 'A3',  'name' => 'Tugu Insurance',              'scores' => ['C1' => 4, 'C2' => 4, 'C3' => 4, 'C4' => 4], 'official' => true,  'desc' => 'Consistent, well-rounded performance across after-sales claim handling, partner body shops, and dealership partnership terms.'],
            ['code' => 'A4',  'name' => 'Sinarmas MSIG',               'scores' => ['C1' => 4, 'C2' => 5, 'C3' => 2, 'C4' => 5], 'official' => false, 'desc' => 'Strong claim approval reliability and nationwide repair coverage paired with a moderate commercial commission tier.'],
            ['code' => 'A5',  'name' => 'Jasindo',                     'scores' => ['C1' => 4, 'C2' => 5, 'C3' => 2, 'C4' => 5], 'official' => false, 'desc' => 'State-backed general insurer with dependable claim approval rates and wide national workshop reach.'],
            ['code' => 'A6',  'name' => 'Zurich Insurance',            'scores' => ['C1' => 5, 'C2' => 5, 'C3' => 1, 'C4' => 4], 'official' => false, 'desc' => 'International-standard motor claim service quality with conservative dealership commission rates.'],
            ['code' => 'A7',  'name' => 'Allianz Indonesia',           'scores' => ['C1' => 4, 'C2' => 5, 'C3' => 2, 'C4' => 4], 'official' => false, 'desc' => 'Globally recognized insurer offering high claim approval consistency and reputable authorized body shop partners.'],
            ['code' => 'A8',  'name' => 'AXA Indonesia',               'scores' => ['C1' => 4, 'C2' => 4, 'C3' => 3, 'C4' => 4], 'official' => false, 'desc' => 'Balanced service quality and commercial terms suited as a secondary partner for upper-midrange vehicles.'],
            ['code' => 'A9',  'name' => 'Asuransi Dayin Mitra',        'scores' => ['C1' => 3, 'C2' => 3, 'C3' => 4, 'C4' => 3], 'official' => false, 'desc' => 'Attractive dealership commission paired with mid-tier claim turnaround and workshop coverage.'],
            ['code' => 'A10', 'name' => 'Asuransi Central Asia (ACA)', 'scores' => ['C1' => 2, 'C2' => 2, 'C3' => 5, 'C4' => 3], 'official' => false, 'desc' => 'High commercial commission structure, though slower claim turnaround may impact showroom client satisfaction.'],
            ['code' => 'A11', 'name' => 'Asuransi Bringin (Asbring)',  'scores' => ['C1' => 2, 'C2' => 2, 'C3' => 5, 'C4' => 2], 'official' => false, 'desc' => 'High commission rate offset by more limited partner workshop coverage and longer claim processing times.'],
            ['code' => 'A12', 'name' => 'Asuransi Kresna',             'scores' => ['C1' => 3, 'C2' => 3, 'C3' => 3, 'C4' => 3], 'official' => false, 'desc' => 'Mid-range performance across all evaluation metrics without a standout after-sales advantage.'],
            ['code' => 'A13', 'name' => 'Asuransi Simas Insurtech',    'scores' => ['C1' => 4, 'C2' => 4, 'C3' => 3, 'C4' => 3], 'official' => false, 'desc' => 'Digital-first insurer delivering solid claim turnaround speed and reliable approval ratios.'],
            ['code' => 'A14', 'name' => 'Asuransi Wahana Tata',        'scores' => ['C1' => 3, 'C2' => 2, 'C3' => 4, 'C4' => 3], 'official' => false, 'desc' => 'Competitive commercial terms, though claim approval consistency requires closer SLA monitoring.'],
            ['code' => 'A15', 'name' => 'Asuransi Mega',               'scores' => ['C1' => 1, 'C2' => 1, 'C3' => 5, 'C4' => 2], 'official' => false, 'desc' => 'Maximum commission tier, but carries elevated client reputation risk due to slow claim turnaround and low approval rates.'],
        ];
    }

    public function run(): void
    {
        self::seedBaseline();
    }

    public static function seedBaseline(): void
    {
        DB::transaction(function () {
            $criteriaMap = [];
            foreach (self::baselineCriteria() as $item) {
                $criterion = Criterion::updateOrCreate(
                    ['code' => $item['code']],
                    $item
                );
                $criteriaMap[$criterion->code] = $criterion->id;
            }

            foreach (self::baselineAlternatives() as $index => $alt) {
                $alternative = Alternative::updateOrCreate(
                    ['code' => $alt['code']],
                    [
                        'name' => $alt['name'],
                        'short_description' => $alt['desc'],
                        'ojk_license_number' => 'Registered & Supervised by OJK (General Insurance)',
                        'ojk_verified' => true,
                        'data_source' => 'OJK / IKNB Baseline',
                        'is_active' => true,
                        'is_official_partner' => $alt['official'],
                        'sort_order' => $index + 1,
                    ]
                );

                foreach ($alt['scores'] as $criterionCode => $score) {
                    Evaluation::updateOrCreate(
                        [
                            'alternative_id' => $alternative->id,
                            'criterion_id' => $criteriaMap[$criterionCode],
                        ],
                        [
                            'score' => $score,
                            'notes' => 'OJK/IKNB & Annual Report baseline score',
                        ]
                    );
                }
            }
        });
    }

    public static function resetAllToBaseline(): void
    {
        DB::transaction(function () {
            Evaluation::query()->delete();
            Alternative::query()->delete();
            Criterion::query()->delete();
            self::seedBaseline();
        });
    }
}
