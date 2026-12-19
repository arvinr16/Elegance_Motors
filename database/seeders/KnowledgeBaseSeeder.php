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
        // 1. 5 Hipotesis (Tipe Mobil: T01 - T05)
        $carTypesData = [
            [
                'code' => 'T01',
                'name' => 'City Car (Hatchback)',
                'slug' => 'city-car-hatchback',
                'characteristics' => 'Kecil, irit, 4-5 penumpang',
                'description' => 'Mobil kompak yang lincah untuk mobilitas harian di perkotaan, hemat bahan bakar, mudah diparkir, serta ideal untuk 1 hingga 5 penumpang dengan biaya perawatan ekonomis.',
                'badge_color' => '#2563EB',
                'icon' => 'compact-car',
            ],
            [
                'code' => 'T02',
                'name' => 'MPV Keluarga',
                'slug' => 'mpv-keluarga',
                'characteristics' => '7 penumpang, nyaman, perjalanan jauh',
                'description' => 'Multi Purpose Vehicle dengan kabin lega untuk 5 hingga 7 penumpang, suspensi empuk, bagasi fleksibel, dan kenyamanan optimal untuk aktivitas keluarga maupun perjalanan luar kota.',
                'badge_color' => '#16A34A',
                'icon' => 'family-van',
            ],
            [
                'code' => 'T03',
                'name' => 'SUV',
                'slug' => 'suv',
                'characteristics' => 'Tangguh, off-road, ground clearance tinggi',
                'description' => 'Sport Utility Vehicle dengan ground clearance tinggi, sasis kokoh, dan tenaga besar untuk menaklukkan jalan bergelombang, tanjakan, maupun medan berat/off-road.',
                'badge_color' => '#FF2800',
                'icon' => 'suv',
            ],
            [
                'code' => 'T04',
                'name' => 'Sedan',
                'slug' => 'sedan',
                'characteristics' => 'Elegan, nyaman, pribadi/kota',
                'description' => 'Mobil berdesain elegan dan aerodinamis dengan stabilitas berkendara tinggi, kabin senyap, dan citra prestisius untuk kebutuhan eksekutif maupun penggunaan pribadi di dalam kota.',
                'badge_color' => '#0F172A',
                'icon' => 'sedan',
            ],
            [
                'code' => 'T05',
                'name' => 'Pickup / Mobil Niaga',
                'slug' => 'pickup-mobil-niaga',
                'characteristics' => 'Angkut barang, mesin bandel',
                'description' => 'Kendaraan niaga tangguh dengan bak luas, daya angkut besar, mesin bandel, dan efisiensi operasional tinggi untuk mendukung berbagai kebutuhan usaha dan distribusi barang.',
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

        // 2. 10 Gejala / Fakta (F01 - F10)
        $factsData = [
            // Step 1: Budget
            [
                'code' => 'F01',
                'category' => 'Budget',
                'label' => '≤ Rp 150.000.000',
                'description' => 'Anggaran ekonomis hingga Rp 150 juta untuk kendaraan pertama atau efisiensi biaya.',
                'step_number' => 1,
                'input_type' => 'single',
                'sort_order' => 1,
            ],
            [
                'code' => 'F02',
                'category' => 'Budget',
                'label' => 'Rp 150.000.000 – Rp 300.000.000',
                'description' => 'Anggaran menengah dengan pilihan fitur modern, kenyamanan, dan performa seimbang.',
                'step_number' => 1,
                'input_type' => 'single',
                'sort_order' => 2,
            ],
            [
                'code' => 'F03',
                'category' => 'Budget',
                'label' => '> Rp 300.000.000',
                'description' => 'Anggaran premium untuk kenyamanan maksimal, fitur keselamatan lengkap, dan performa tinggi.',
                'step_number' => 1,
                'input_type' => 'single',
                'sort_order' => 3,
            ],
            // Step 2: Kapasitas Penumpang
            [
                'code' => 'F04',
                'category' => 'Penumpang',
                'label' => '≤ 4 orang',
                'description' => 'Digunakan untuk pribadi, pasangan, atau keluarga kecil (maksimal 4 penumpang).',
                'step_number' => 2,
                'input_type' => 'single',
                'sort_order' => 4,
            ],
            [
                'code' => 'F05',
                'category' => 'Penumpang',
                'label' => '5 – 7 orang',
                'description' => 'Membutuhkan kapasitas kabin besar untuk keluarga atau rombongan 5 hingga 7 penumpang.',
                'step_number' => 2,
                'input_type' => 'single',
                'sort_order' => 5,
            ],
            // Step 3: Tujuan Penggunaan
            [
                'code' => 'F06',
                'category' => 'Tujuan',
                'label' => 'Harian di dalam kota',
                'description' => 'Mobilitas kerja, kuliah, dan aktivitas rutin di jalanan perkotaan yang padat.',
                'step_number' => 3,
                'input_type' => 'multi',
                'sort_order' => 6,
            ],
            [
                'code' => 'F07',
                'category' => 'Tujuan',
                'label' => 'Keluarga / perjalanan jauh',
                'description' => 'Mudik, liburan, atau perjalanan antarkota bersama keluarga yang mengutamakan kenyamanan.',
                'step_number' => 3,
                'input_type' => 'multi',
                'sort_order' => 7,
            ],
            [
                'code' => 'F08',
                'category' => 'Tujuan',
                'label' => 'Medan berat / off-road',
                'description' => 'Melintasi jalan berbatu, berlubang, tanjakan terjal, atau area proyek dan semi off-road.',
                'step_number' => 3,
                'input_type' => 'multi',
                'sort_order' => 8,
            ],
            [
                'code' => 'F09',
                'category' => 'Tujuan',
                'label' => 'Usaha / angkut barang',
                'description' => 'Operasional bisnis, logistik, pengiriman dagangan, atau angkut muatan berat.',
                'step_number' => 3,
                'input_type' => 'multi',
                'sort_order' => 9,
            ],
            // Step 4: Prioritas Khusus
            [
                'code' => 'F10',
                'category' => 'Prioritas',
                'label' => 'Irit BBM',
                'description' => 'Mengutamakan efisiensi konsumsi bahan bakar untuk menekan biaya operasional harian.',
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

        // 3. 32 Basis Aturan (Rule Base v2: R1-R10 inti + R11-R32 perluasan cakupan 100%)
        $rulesData = [
            // === Aturan Inti (v1: R1 - R10) ===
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

            // === Aturan Revisi v2 (R11 - R32): Menutup seluruh celah kombinasi real pelanggan ===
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
