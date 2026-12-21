<?php

namespace Database\Seeders;

use App\Models\CarType;
use App\Models\Fact;
use App\Models\Rule;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        $carTypesData = [
            [
                'code' => 'T01',
                'name' => 'City Car (Hatchback)',
                'slug' => 'city-car-hatchback',
                'characteristics' => 'Compact, fuel-efficient, 4–5 passengers',
                'description' => 'Nimble urban hatchback built for effortless daily commuting, tight city parking, low fuel consumption, and economical maintenance for up to five passengers.',
                'badge_color' => '#2563EB',
                'icon' => 'compact-car',
            ],
            [
                'code' => 'T02',
                'name' => 'Family MPV',
                'slug' => 'mpv-keluarga',
                'characteristics' => '7 passengers, spacious cabin, long-distance comfort',
                'description' => 'Versatile Multi-Purpose Vehicle offering generous three-row seating for 5 to 7 passengers, supple ride quality, and flexible cargo space for family journeys.',
                'badge_color' => '#16A34A',
                'icon' => 'family-van',
            ],
            [
                'code' => 'T03',
                'name' => 'SUV',
                'slug' => 'suv',
                'characteristics' => 'Commanding stance, high ground clearance, all-terrain',
                'description' => 'Robust Sport Utility Vehicle engineered with high ground clearance, strong chassis rigidity, and confident torque for highways, steep grades, and rough terrain.',
                'badge_color' => '#FF2800',
                'icon' => 'suv',
            ],
            [
                'code' => 'T04',
                'name' => 'Executive Sedan',
                'slug' => 'sedan',
                'characteristics' => 'Refined aerodynamics, quiet cabin, executive comfort',
                'description' => 'Sleek, composed sedan delivering poised handling, whisper-quiet cabin acoustics, and understated prestige for executive travel and urban driving.',
                'badge_color' => '#0F172A',
                'icon' => 'sedan',
            ],
            [
                'code' => 'T05',
                'name' => 'Commercial Pickup',
                'slug' => 'pickup-mobil-niaga',
                'characteristics' => 'High payload capacity, durable utility powertrain',
                'description' => 'Purpose-built commercial vehicle featuring a wide cargo bed, dependable high-torque engine, and low operating costs for business logistics and distribution.',
                'badge_color' => '#D97706',
                'icon' => 'pickup',
            ],
        ];

        $carTypes = [];
        foreach ($carTypesData as $data) {
            $carTypes[$data['code']] = CarType::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }

        $factsData = [
            [
                'code' => 'F01',
                'category' => 'Budget',
                'label' => 'Up to IDR 150,000,000',
                'description' => 'Entry-level budget up to IDR 150M focused on practical daily mobility and low ownership cost.',
                'step_number' => 1,
                'input_type' => 'single',
                'sort_order' => 1,
            ],
            [
                'code' => 'F02',
                'category' => 'Budget',
                'label' => 'IDR 150,000,000 – IDR 300,000,000',
                'description' => 'Mid-range budget balancing modern safety features, cabin space, and everyday comfort.',
                'step_number' => 1,
                'input_type' => 'single',
                'sort_order' => 2,
            ],
            [
                'code' => 'F03',
                'category' => 'Budget',
                'label' => 'Above IDR 300,000,000',
                'description' => 'Executive & luxury budget prioritizing flagship comfort, advanced technology, and performance.',
                'step_number' => 1,
                'input_type' => 'single',
                'sort_order' => 3,
            ],
            [
                'code' => 'F04',
                'category' => 'Passengers',
                'label' => 'Up to 4 passengers',
                'description' => 'Ideal for solo driving, couples, or small families needing up to four seats.',
                'step_number' => 2,
                'input_type' => 'single',
                'sort_order' => 4,
            ],
            [
                'code' => 'F05',
                'category' => 'Passengers',
                'label' => '5 – 7 passengers',
                'description' => 'Spacious multi-row seating required for larger families or group travel.',
                'step_number' => 2,
                'input_type' => 'single',
                'sort_order' => 5,
            ],
            [
                'code' => 'F06',
                'category' => 'Usage',
                'label' => 'Daily city commuting',
                'description' => 'Work commutes, errands, and routine driving across busy metropolitan streets.',
                'step_number' => 3,
                'input_type' => 'multi',
                'sort_order' => 6,
            ],
            [
                'code' => 'F07',
                'category' => 'Usage',
                'label' => 'Family & long-distance travel',
                'description' => 'Out-of-town road trips and family holidays where ride comfort and luggage space come first.',
                'step_number' => 3,
                'input_type' => 'multi',
                'sort_order' => 7,
            ],
            [
                'code' => 'F08',
                'category' => 'Usage',
                'label' => 'Rough roads & all-terrain',
                'description' => 'Uneven roads, steep inclines, project sites, or light off-road routes.',
                'step_number' => 3,
                'input_type' => 'multi',
                'sort_order' => 8,
            ],
            [
                'code' => 'F09',
                'category' => 'Usage',
                'label' => 'Business & cargo transport',
                'description' => 'Commercial deliveries, equipment hauling, and high-payload business operations.',
                'step_number' => 3,
                'input_type' => 'multi',
                'sort_order' => 9,
            ],
            [
                'code' => 'F10',
                'category' => 'Priority',
                'label' => 'Fuel efficiency',
                'description' => 'Prioritizes low fuel consumption to keep routine running costs minimal.',
                'step_number' => 4,
                'input_type' => 'multi',
                'sort_order' => 10,
            ],
        ];

        $facts = [];
        foreach ($factsData as $data) {
            $facts[$data['code']] = Fact::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }

        $rulesData = [
            [
                'code' => 'R1',
                'facts' => ['F01', 'F04', 'F06'],
                'car_type' => 'T01',
                'cf_pakar' => 0.90,
                'description' => 'IF Budget ≤ 150jt AND Penumpang ≤ 4 AND Harian dalam kota THEN City Car (Hatchback)',
            ],
            [
                'code' => 'R2',
                'facts' => ['F01', 'F04', 'F10'],
                'car_type' => 'T01',
                'cf_pakar' => 0.80,
                'description' => 'IF Budget ≤ 150jt AND Penumpang ≤ 4 AND Irit BBM THEN City Car (Hatchback)',
            ],
            [
                'code' => 'R3',
                'facts' => ['F02', 'F05', 'F07'],
                'car_type' => 'T02',
                'cf_pakar' => 0.90,
                'description' => 'IF Budget 150-300jt AND Penumpang 5-7 AND Keluarga/perjalanan jauh THEN MPV Keluarga',
            ],
            [
                'code' => 'R4',
                'facts' => ['F05', 'F07', 'F10'],
                'car_type' => 'T02',
                'cf_pakar' => 0.80,
                'description' => 'IF Penumpang 5-7 AND Keluarga/perjalanan jauh AND Irit BBM THEN MPV Keluarga',
            ],
            [
                'code' => 'R5',
                'facts' => ['F02', 'F08'],
                'car_type' => 'T03',
                'cf_pakar' => 0.80,
                'description' => 'IF Budget 150-300jt AND Medan berat/off-road THEN SUV',
            ],
            [
                'code' => 'R6',
                'facts' => ['F03', 'F08'],
                'car_type' => 'T03',
                'cf_pakar' => 0.90,
                'description' => 'IF Budget > 300jt AND Medan berat/off-road THEN SUV',
            ],
            [
                'code' => 'R7',
                'facts' => ['F03', 'F04', 'F06'],
                'car_type' => 'T04',
                'cf_pakar' => 0.90,
                'description' => 'IF Budget > 300jt AND Penumpang ≤ 4 AND Harian dalam kota THEN Sedan',
            ],
            [
                'code' => 'R8',
                'facts' => ['F02', 'F04', 'F06'],
                'car_type' => 'T04',
                'cf_pakar' => 0.70,
                'description' => 'IF Budget 150-300jt AND Penumpang ≤ 4 AND Harian dalam kota THEN Sedan',
            ],
            [
                'code' => 'R9',
                'facts' => ['F09'],
                'car_type' => 'T05',
                'cf_pakar' => 0.90,
                'description' => 'IF Usaha/angkut barang THEN Pickup / Mobil Niaga',
            ],
            [
                'code' => 'R10',
                'facts' => ['F05', 'F08'],
                'car_type' => 'T03',
                'cf_pakar' => 0.70,
                'description' => 'IF Penumpang 5-7 AND Medan berat/off-road THEN SUV',
            ],

            [
                'code' => 'R11',
                'facts' => ['F01', 'F04', 'F07'],
                'car_type' => 'T01',
                'cf_pakar' => 0.60,
                'description' => 'IF Budget ≤ 150jt AND Penumpang ≤ 4 AND Keluarga/perjalanan jauh THEN City Car (Hatchback)',
            ],
            [
                'code' => 'R12',
                'facts' => ['F01', 'F04', 'F07'],
                'car_type' => 'T02',
                'cf_pakar' => 0.50,
                'description' => 'IF Budget ≤ 150jt AND Penumpang ≤ 4 AND Keluarga/perjalanan jauh THEN MPV Keluarga (alternatif)',
            ],
            [
                'code' => 'R13',
                'facts' => ['F01', 'F08'],
                'car_type' => 'T03',
                'cf_pakar' => 0.60,
                'description' => 'IF Budget ≤ 150jt AND Medan berat/off-road THEN SUV',
            ],
            [
                'code' => 'R14',
                'facts' => ['F01', 'F08'],
                'car_type' => 'T05',
                'cf_pakar' => 0.50,
                'description' => 'IF Budget ≤ 150jt AND Medan berat/off-road THEN Pickup / Mobil Niaga (alternatif)',
            ],
            [
                'code' => 'R15',
                'facts' => ['F01', 'F05', 'F06'],
                'car_type' => 'T02',
                'cf_pakar' => 0.70,
                'description' => 'IF Budget ≤ 150jt AND Penumpang 5-7 AND Harian dalam kota THEN MPV Keluarga',
            ],
            [
                'code' => 'R16',
                'facts' => ['F01', 'F05', 'F06'],
                'car_type' => 'T01',
                'cf_pakar' => 0.50,
                'description' => 'IF Budget ≤ 150jt AND Penumpang 5-7 AND Harian dalam kota THEN City Car (alternatif 5 kursi)',
            ],
            [
                'code' => 'R17',
                'facts' => ['F01', 'F05', 'F07'],
                'car_type' => 'T02',
                'cf_pakar' => 0.80,
                'description' => 'IF Budget ≤ 150jt AND Penumpang 5-7 AND Keluarga/perjalanan jauh THEN MPV Keluarga',
            ],
            [
                'code' => 'R18',
                'facts' => ['F02', 'F04', 'F07'],
                'car_type' => 'T04',
                'cf_pakar' => 0.70,
                'description' => 'IF Budget 150-300jt AND Penumpang ≤ 4 AND Keluarga/perjalanan jauh THEN Sedan',
            ],
            [
                'code' => 'R19',
                'facts' => ['F02', 'F04', 'F07'],
                'car_type' => 'T02',
                'cf_pakar' => 0.65,
                'description' => 'IF Budget 150-300jt AND Penumpang ≤ 4 AND Keluarga/perjalanan jauh THEN MPV Keluarga (alternatif)',
            ],
            [
                'code' => 'R20',
                'facts' => ['F02', 'F05', 'F06'],
                'car_type' => 'T02',
                'cf_pakar' => 0.80,
                'description' => 'IF Budget 150-300jt AND Penumpang 5-7 AND Harian dalam kota THEN MPV Keluarga',
            ],
            [
                'code' => 'R21',
                'facts' => ['F02', 'F05', 'F06'],
                'car_type' => 'T03',
                'cf_pakar' => 0.60,
                'description' => 'IF Budget 150-300jt AND Penumpang 5-7 AND Harian dalam kota THEN SUV (alternatif 7 kursi)',
            ],
            [
                'code' => 'R22',
                'facts' => ['F03', 'F04', 'F07'],
                'car_type' => 'T04',
                'cf_pakar' => 0.85,
                'description' => 'IF Budget > 300jt AND Penumpang ≤ 4 AND Keluarga/perjalanan jauh THEN Sedan',
            ],
            [
                'code' => 'R23',
                'facts' => ['F03', 'F04', 'F07'],
                'car_type' => 'T03',
                'cf_pakar' => 0.70,
                'description' => 'IF Budget > 300jt AND Penumpang ≤ 4 AND Keluarga/perjalanan jauh THEN SUV (alternatif)',
            ],
            [
                'code' => 'R24',
                'facts' => ['F03', 'F05', 'F06'],
                'car_type' => 'T02',
                'cf_pakar' => 0.80,
                'description' => 'IF Budget > 300jt AND Penumpang 5-7 AND Harian dalam kota THEN MPV Keluarga',
            ],
            [
                'code' => 'R25',
                'facts' => ['F03', 'F05', 'F06'],
                'car_type' => 'T03',
                'cf_pakar' => 0.75,
                'description' => 'IF Budget > 300jt AND Penumpang 5-7 AND Harian dalam kota THEN SUV (alternatif)',
            ],
            [
                'code' => 'R26',
                'facts' => ['F03', 'F05', 'F07'],
                'car_type' => 'T02',
                'cf_pakar' => 0.90,
                'description' => 'IF Budget > 300jt AND Penumpang 5-7 AND Keluarga/perjalanan jauh THEN MPV Keluarga',
            ],
            [
                'code' => 'R27',
                'facts' => ['F03', 'F05', 'F07'],
                'car_type' => 'T03',
                'cf_pakar' => 0.80,
                'description' => 'IF Budget > 300jt AND Penumpang 5-7 AND Keluarga/perjalanan jauh THEN SUV (alternatif 7 kursi)',
            ],
            [
                'code' => 'R28',
                'facts' => ['F02', 'F04', 'F06'],
                'car_type' => 'T01',
                'cf_pakar' => 0.75,
                'description' => 'IF Budget 150-300jt AND Penumpang ≤ 4 AND Harian dalam kota THEN City Car (Hatchback)',
            ],
            [
                'code' => 'R29',
                'facts' => ['F02', 'F04', 'F10'],
                'car_type' => 'T01',
                'cf_pakar' => 0.70,
                'description' => 'IF Budget 150-300jt AND Penumpang ≤ 4 AND Irit BBM THEN City Car (Hatchback)',
            ],
            [
                'code' => 'R30',
                'facts' => ['F03', 'F04', 'F10'],
                'car_type' => 'T04',
                'cf_pakar' => 0.70,
                'description' => 'IF Budget > 300jt AND Penumpang ≤ 4 AND Irit BBM THEN Sedan (Hybrid/efisien)',
            ],
            [
                'code' => 'R31',
                'facts' => ['F01', 'F05', 'F10'],
                'car_type' => 'T02',
                'cf_pakar' => 0.65,
                'description' => 'IF Budget ≤ 150jt AND Penumpang 5-7 AND Irit BBM THEN MPV Keluarga',
            ],
            [
                'code' => 'R32',
                'facts' => ['F03', 'F09'],
                'car_type' => 'T03',
                'cf_pakar' => 0.55,
                'description' => 'IF Budget > 300jt AND Usaha/angkut barang THEN SUV (alternatif kendaraan operasional)',
            ],
        ];

        foreach ($rulesData as $ruleItem) {
            $rule = Rule::updateOrCreate(
                ['code' => $ruleItem['code']],
                [
                    'car_type_id' => $carTypes[$ruleItem['car_type']]->id,
                    'cf_pakar' => $ruleItem['cf_pakar'],
                    'description' => $ruleItem['description'],
                    'is_active' => true,
                ]
            );

            $factIds = collect($ruleItem['facts'])
                ->map(fn (string $code) => $facts[$code]->id)
                ->all();

            $rule->facts()->sync($factIds);
        }
    }
}
