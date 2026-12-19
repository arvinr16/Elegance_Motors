<?php

namespace Database\Seeders;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Evaluation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DssBaselineSeeder extends Seeder
{
    /**
     * Exact baseline criteria from keteranganProjek_v1.txt.
     * Note: Raw metrics (days, %, units) are already converted into 1-5 "higher is better" scores,
     * so ALL criteria are treated as BENEFIT in TOPSIS to avoid inverted cost/benefit logic.
     */
    public static function baselineCriteria(): array
    {
        return [
            [
                'code' => 'C1',
                'name' => 'Kecepatan Proses Klaim',
                'description' => 'Kecepatan penyelesaian klaim perbaikan kendaraan dari pelaporan hingga penerbitan SPK bengkel (dikonversi ke skor 1-5: semakin cepat semakin besar skornya).',
                'weight' => 0.35,
                'type' => 'benefit',
                'score_5_label' => '1-3 Hari Kerja',
                'score_4_label' => '4-7 Hari Kerja',
                'score_3_label' => '8-14 Hari Kerja',
                'score_2_label' => '15-30 Hari Kerja',
                'score_1_label' => '>30 Hari Kerja',
                'sort_order' => 1,
            ],
            [
                'code' => 'C2',
                'name' => 'Tingkat Persetujuan Klaim',
                'description' => 'Persentase klaim nasabah yang disetujui secara transparan tanpa hambatan administratif yang merugikan reputasi showroom.',
                'weight' => 0.30,
                'type' => 'benefit',
                'score_5_label' => '91-100%',
                'score_4_label' => '81-90%',
                'score_3_label' => '71-80%',
                'score_2_label' => '60-70%',
                'score_1_label' => '<60%',
                'sort_order' => 2,
            ],
            [
                'code' => 'C3',
                'name' => 'Besaran Komisi Kemitraan',
                'description' => 'Persentase komisi bisnis B2B yang diterima showroom dari setiap polis asuransi kendaraan yang diterbitkan (data internal Owner).',
                'weight' => 0.20,
                'type' => 'benefit',
                'score_5_label' => '>20%',
                'score_4_label' => '16-20%',
                'score_3_label' => '11-15%',
                'score_2_label' => '5-10%',
                'score_1_label' => '<5%',
                'sort_order' => 3,
            ],
            [
                'code' => 'C4',
                'name' => 'Luas Jaringan Bengkel Rekanan',
                'description' => 'Jumlah bengkel resmi (ATPM) dan bengkel rekanan terstandarisasi di seluruh Indonesia yang mendukung layanan purna jual.',
                'weight' => 0.15,
                'type' => 'benefit',
                'score_5_label' => '>1.000 Unit',
                'score_4_label' => '501-1.000 Unit',
                'score_3_label' => '201-500 Unit',
                'score_2_label' => '50-200 Unit',
                'score_1_label' => '<50 Unit',
                'sort_order' => 4,
            ],
        ];
    }

    /**
     * Exact 15 validated alternatives from keteranganProjek_v1.txt.
     * Source: Statistik IKNB OJK (2023), Annual Reports (2023-2024), Honggowibowo et al. (2025).
     */
    public static function baselineAlternatives(): array
    {
        return [
            ['code' => 'A1',  'name' => 'Asuransi Astra',              'scores' => ['C1' => 5, 'C2' => 5, 'C3' => 3, 'C4' => 5], 'official' => true,  'desc' => 'Layanan Garda Oto dengan kecepatan klaim unggul dan jaringan bengkel resmi sangat luas.'],
            ['code' => 'A2',  'name' => 'Adira Insurance',             'scores' => ['C1' => 5, 'C2' => 5, 'C3' => 4, 'C4' => 5], 'official' => true,  'desc' => 'Keseimbangan terbaik antara kecepatan klaim, tingkat persetujuan tinggi, jaringan bengkel luas, dan komisi kompetitif.'],
            ['code' => 'A3',  'name' => 'Tugu Insurance',              'scores' => ['C1' => 4, 'C2' => 4, 'C3' => 4, 'C4' => 4], 'official' => true,  'desc' => 'Performa merata dan stabil di seluruh indikator layanan purna jual maupun komisi kemitraan.'],
            ['code' => 'A4',  'name' => 'Sinarmas MSIG',               'scores' => ['C1' => 4, 'C2' => 5, 'C3' => 2, 'C4' => 5], 'official' => false, 'desc' => 'Persetujuan klaim dan jaringan bengkel sangat baik, namun struktur komisi relatif moderat.'],
            ['code' => 'A5',  'name' => 'Jasindo',                     'scores' => ['C1' => 4, 'C2' => 5, 'C3' => 2, 'C4' => 5], 'official' => false, 'desc' => 'BUMN asuransi dengan persetujuan klaim tinggi dan jaringan bengkel nasional luas.'],
            ['code' => 'A6',  'name' => 'Zurich Insurance',            'scores' => ['C1' => 5, 'C2' => 5, 'C3' => 1, 'C4' => 4], 'official' => false, 'desc' => 'Kualitas klaim prima bertaraf internasional, tetapi besaran komisi kemitraan rendah.'],
            ['code' => 'A7',  'name' => 'Allianz Indonesia',           'scores' => ['C1' => 4, 'C2' => 5, 'C3' => 2, 'C4' => 4], 'official' => false, 'desc' => 'Reputasi global dengan tingkat persetujuan klaim tinggi dan jaringan bengkel solid.'],
            ['code' => 'A8',  'name' => 'AXA Indonesia',               'scores' => ['C1' => 4, 'C2' => 4, 'C3' => 3, 'C4' => 4], 'official' => false, 'desc' => 'Kinerja layanan dan komisi berimbang, cocok sebagai mitra pendukung segmen menengah-atas.'],
            ['code' => 'A9',  'name' => 'Asuransi Dayin Mitra',        'scores' => ['C1' => 3, 'C2' => 3, 'C3' => 4, 'C4' => 3], 'official' => false, 'desc' => 'Komisi menarik dengan layanan klaim dan cakupan bengkel di tingkat menengah.'],
            ['code' => 'A10', 'name' => 'Asuransi Central Asia (ACA)', 'scores' => ['C1' => 2, 'C2' => 2, 'C3' => 5, 'C4' => 3], 'official' => false, 'desc' => 'Menawarkan komisi sangat tinggi, namun proses dan persetujuan klaim berpotensi memengaruhi kepuasan pelanggan.'],
            ['code' => 'A11', 'name' => 'Asuransi Bringin (Asbring)',  'scores' => ['C1' => 2, 'C2' => 2, 'C3' => 5, 'C4' => 2], 'official' => false, 'desc' => 'Komisi tinggi tetapi jaringan bengkel dan kecepatan klaim masih terbatas.'],
            ['code' => 'A12', 'name' => 'Asuransi Kresna',             'scores' => ['C1' => 3, 'C2' => 3, 'C3' => 3, 'C4' => 3], 'official' => false, 'desc' => 'Skor menengah di seluruh kriteria, tanpa keunggulan menonjol pada layanan purna jual.'],
            ['code' => 'A13', 'name' => 'Asuransi Simas Insurtech',    'scores' => ['C1' => 4, 'C2' => 4, 'C3' => 3, 'C4' => 3], 'official' => false, 'desc' => 'Berbasis digital dengan proses klaim cukup cepat dan tingkat persetujuan baik.'],
            ['code' => 'A14', 'name' => 'Asuransi Wahana Tata',        'scores' => ['C1' => 3, 'C2' => 2, 'C3' => 4, 'C4' => 3], 'official' => false, 'desc' => 'Komisi cukup kompetitif, namun rasio persetujuan klaim masih perlu perhatian.'],
            ['code' => 'A15', 'name' => 'Asuransi Mega',               'scores' => ['C1' => 1, 'C2' => 1, 'C3' => 5, 'C4' => 2], 'official' => false, 'desc' => 'Komisi maksimal tetapi risiko reputasi tinggi akibat kecepatan dan persetujuan klaim rendah.'],
        ];
    }

    public function run(): void
    {
        self::seedBaseline();
    }

    public static function seedBaseline(): void
    {
        DB::transaction(function () {
            // Upsert criteria
            $criteriaMap = [];
            foreach (self::baselineCriteria() as $item) {
                $criterion = Criterion::updateOrCreate(
                    ['code' => $item['code']],
                    $item
                );
                $criteriaMap[$criterion->code] = $criterion->id;
            }

            // Upsert alternatives & evaluations
            foreach (self::baselineAlternatives() as $index => $alt) {
                $alternative = Alternative::updateOrCreate(
                    ['code' => $alt['code']],
                    [
                        'name' => $alt['name'],
                        'short_description' => $alt['desc'],
                        'ojk_license_number' => 'Terdaftar & Diawasi OJK (IKNB Asuransi Umum)',
                        'ojk_verified' => true,
                        'data_source' => 'Acuan OJK / IKNB',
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
                            'notes' => 'Data acuan final OJK/IKNB & Laporan Tahunan',
                        ]
                    );
                }
            }
        });
    }

    /**
     * Full reset to the exact 4 criteria and 15 baseline alternatives.
     */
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
