<?php

namespace Database\Seeders;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DecisionLog;
use App\Models\DssPeriod;
use App\Models\Evaluation;
use App\Models\OjkReference;
use App\Services\TopsisService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DssBaselineSeeder extends Seeder
{
    /**
     * Kriteria acuan standar Elegance Motors.
     * Seluruh indikator mentah dikonversi ke skala skor 1-5 (semakin tinggi semakin baik),
     * sehingga semua kriteria bertipe BENEFIT agar konsisten pada perhitungan TOPSIS.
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
     * 15 alternatif acuan terverifikasi OJK / IKNB.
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
        $activePeriod = self::ensureDefaultPeriod();
        self::seedBaseline($activePeriod);
        self::seedHistoricalSamplePeriod();
    }

    public static function ensureDefaultPeriod(): DssPeriod
    {
        $period = DssPeriod::query()->where('code', '2026-12')->first()
            ?? DssPeriod::getActive()
            ?? DssPeriod::ordered()->first();

        if ($period) {
            return $period;
        }

        return DssPeriod::create([
            'name' => 'Desember 2026',
            'code' => '2026-12',
            'year' => 2026,
            'month' => 12,
            'status' => 'active',
            'notes' => 'Periode evaluasi aktif saat ini — racikan acuan resmi mitra asuransi Elegance Motors.',
        ]);
    }

    /**
     * Isi 4 kriteria acuan saja untuk periode baru dengan mode mulai kosong (kustom penuh).
     */
    public static function seedBaselineCriteriaOnly(DssPeriod $period): void
    {
        DB::transaction(function () use ($period) {
            foreach (self::baselineCriteria() as $item) {
                Criterion::updateOrCreate(
                    [
                        'period_id' => $period->id,
                        'code' => $item['code'],
                    ],
                    array_merge($item, ['period_id' => $period->id])
                );
            }
        });
    }

    /**
     * Isi 4 kriteria + 15 alternatif acuan OJK ke dalam periode tertentu.
     */
    public static function seedBaseline(?DssPeriod $period = null): void
    {
        $targetPeriod = $period ?? self::ensureDefaultPeriod();

        DB::transaction(function () use ($targetPeriod) {
            $criteriaMap = [];
            foreach (self::baselineCriteria() as $item) {
                $criterion = Criterion::updateOrCreate(
                    [
                        'period_id' => $targetPeriod->id,
                        'code' => $item['code'],
                    ],
                    array_merge($item, ['period_id' => $targetPeriod->id])
                );
                $criteriaMap[$criterion->code] = $criterion->id;
            }

            $masterMap = OjkReference::query()
                ->get(['id', 'brand_name'])
                ->mapWithKeys(fn ($m) => [mb_strtolower(trim($m->brand_name)) => $m->id])
                ->all();

            foreach (self::baselineAlternatives() as $index => $alt) {
                $masterId = $masterMap[mb_strtolower(trim($alt['name']))] ?? null;
                $alternative = Alternative::updateOrCreate(
                    [
                        'period_id' => $targetPeriod->id,
                        'code' => $alt['code'],
                    ],
                    [
                        'period_id' => $targetPeriod->id,
                        'ojk_reference_id' => $masterId,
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

        TopsisService::clearPublicPartnersCache();
    }

    /**
     * Tambahkan contoh periode histori November 2026 (Tidak Aktif) agar Owner bisa langsung
     * menguji perbandingan riwayat periode November 2026 vs Desember 2026.
     */
    public static function seedHistoricalSamplePeriod(): void
    {
        if (DssPeriod::where('code', '2026-11')->exists()) {
            return;
        }

        $novPeriod = null;

        DB::transaction(function () use (&$novPeriod) {
            $novPeriod = DssPeriod::create([
                'name' => 'November 2026',
                'code' => '2026-11',
                'year' => 2026,
                'month' => 11,
                'status' => 'inactive',
                'notes' => 'Evaluasi periode November 2026 dengan fokus utama pada kecepatan klaim (40%) sebelum penyesuaian komisi akhir tahun.',
            ]);

            $novWeights = [
                'C1' => 0.40,
                'C2' => 0.30,
                'C3' => 0.15,
                'C4' => 0.15,
            ];

            $criteriaMap = [];
            foreach (self::baselineCriteria() as $item) {
                $item['weight'] = $novWeights[$item['code']] ?? $item['weight'];
                $criterion = Criterion::create(array_merge($item, ['period_id' => $novPeriod->id]));
                $criteriaMap[$criterion->code] = $criterion->id;
            }

            // Sedikit variasi racikan histori November 2026 (misal Adira komisi 3, Astra 4, Tugu 3, AXA 4)
            $novOverrides = [
                'A1' => ['C3' => 4],
                'A2' => ['C3' => 3],
                'A3' => ['C3' => 3, 'official' => false],
                'A8' => ['C1' => 5, 'C3' => 4, 'official' => true],
                'A13' => ['C2' => 3],
            ];

            foreach (self::baselineAlternatives() as $index => $alt) {
                $override = $novOverrides[$alt['code']] ?? [];
                $isOfficial = array_key_exists('official', $override) ? $override['official'] : $alt['official'];

                $alternative = Alternative::create([
                    'period_id' => $novPeriod->id,
                    'code' => $alt['code'],
                    'name' => $alt['name'],
                    'short_description' => $alt['desc'],
                    'ojk_license_number' => 'Terdaftar & Diawasi OJK (IKNB Asuransi Umum)',
                    'ojk_verified' => true,
                    'data_source' => 'Evaluasi Periode Nov 2026',
                    'is_active' => true,
                    'is_official_partner' => $isOfficial,
                    'sort_order' => $index + 1,
                ]);

                foreach ($alt['scores'] as $criterionCode => $score) {
                    $finalScore = $override[$criterionCode] ?? $score;
                    Evaluation::create([
                        'alternative_id' => $alternative->id,
                        'criterion_id' => $criteriaMap[$criterionCode],
                        'score' => $finalScore,
                        'notes' => 'Skor evaluasi periode November 2026',
                    ]);
                }
            }
        });

        if ($novPeriod) {
            $topsis = app(TopsisService::class);
            $result = $topsis->calculate(null, true, $novPeriod);
            if ($result['is_valid'] && !empty($result['rankings'])) {
                $weightsSnapshot = [];
                foreach ($result['criteria'] as $crit) {
                    $weightsSnapshot[] = [
                        'code' => $crit->code,
                        'name' => $crit->name,
                        'weight' => round($result['weights'][$crit->id], 4),
                        'type' => $crit->type,
                    ];
                }
                $resultsSnapshot = [];
                foreach ($result['rankings'] as $row) {
                    $resultsSnapshot[] = [
                        'rank' => $row['rank'],
                        'code' => $row['code'],
                        'name' => $row['name'],
                        'd_plus' => round($row['d_plus'], 6),
                        'd_minus' => round($row['d_minus'], 6),
                        'preference' => round($row['preference'], 6),
                        'tier_label' => $row['tier_label'],
                        'is_official_partner' => $row['is_official_partner'],
                    ];
                }
                $top = $result['rankings'][0];
                DecisionLog::create([
                    'period_id' => $novPeriod->id,
                    'title' => 'Keputusan Mitra Asuransi — Periode November 2026',
                    'notes' => 'Arsip final evaluasi bulan November 2026 sebelum penyesuaian komposisi bobot Desember 2026.',
                    'weights_snapshot' => $weightsSnapshot,
                    'results_snapshot' => $resultsSnapshot,
                    'top_alternative_code' => $top['code'],
                    'top_alternative_name' => $top['name'],
                    'top_preference_score' => round($top['preference'], 6),
                ]);
            }
        }
    }

    /**
     * Pulihkan satu periode tertentu ke 4 kriteria dan 15 alternatif acuan OJK tanpa mengganggu periode lain.
     */
    public static function resetPeriodToBaseline(DssPeriod $period): void
    {
        DB::transaction(function () use ($period) {
            Alternative::where('period_id', $period->id)->delete();
            Criterion::where('period_id', $period->id)->delete();
            self::seedBaseline($period);
        });
    }

    /**
     * Kompatibilitas lama: reset periode aktif ke data acuan.
     */
    public static function resetAllToBaseline(): void
    {
        self::resetPeriodToBaseline(self::ensureDefaultPeriod());
    }
}
