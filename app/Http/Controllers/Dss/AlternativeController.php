<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DssPeriod;
use App\Models\Evaluation;
use App\Models\OjkReference;
use App\Services\TopsisService;
use Database\Seeders\DssBaselineSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AlternativeController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        $period = DssPeriod::resolveSelected($request->integer('period') ?: null);
        $params = array_merge($request->query(), [
            'period' => $period?->id,
            'tab' => 'alternatives',
        ]);

        return redirect()->route('dss.custom', $params);
    }

    /**
     * Form Penilaian Manual Asuransi (terpisah dari halaman Master Asuransi).
     */
    public function create(Request $request)
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period') ?: null)
            ?? DssBaselineSeeder::ensureDefaultPeriod();

        $criteria = Criterion::query()
            ->where('period_id', $selectedPeriod->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $suggestedCode = $this->generateNextCode($selectedPeriod->id);

        return view('dss.alternatives.form', [
            'selectedPeriod' => $selectedPeriod,
            'alternative' => null,
            'criteria' => $criteria,
            'suggestedCode' => $suggestedCode,
            'existingScores' => [],
        ]);
    }

    /**
     * Simpan penilaian asuransi manual ke periode terpilih, dengan opsi opt-in simpan ke Master Asuransi.
     */
    public function store(Request $request): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null)
            ?? DssBaselineSeeder::ensureDefaultPeriod();

        $criteria = Criterion::query()
            ->where('period_id', $selectedPeriod->id)
            ->orderBy('sort_order')
            ->get();

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('dss_alternatives', 'code')->where('period_id', $selectedPeriod->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'company_name' => ['nullable', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'contact_info' => ['nullable', 'string', 'max:150'],
            'ojk_license_number' => ['nullable', 'string', 'max:140'],
            'ojk_verified' => ['nullable', 'boolean'],
            'data_source' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
            'is_official_partner' => ['nullable', 'boolean'],
            'sync_to_master' => ['nullable', 'boolean'],
            'scores' => ['required', 'array'],
            'scores.*' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $syncedMaster = false;

        DB::transaction(function () use ($validated, $criteria, $request, $selectedPeriod, &$syncedMaster) {
            $masterId = null;

            if ($request->boolean('sync_to_master')) {
                $master = $this->upsertMasterFromScores($validated, $criteria, $request, null);
                $masterId = $master->id;
                $syncedMaster = true;
            } else {
                $existingMaster = OjkReference::whereRaw('LOWER(brand_name) = ?', [mb_strtolower(trim($validated['name']))])->first();
                $masterId = $existingMaster?->id;
            }

            $alternative = Alternative::create([
                'period_id' => $selectedPeriod->id,
                'ojk_reference_id' => $masterId,
                'code' => strtoupper(trim($validated['code'])),
                'name' => trim($validated['name']),
                'short_description' => $validated['short_description'] ?? null,
                'contact_info' => $validated['contact_info'] ?? null,
                'ojk_license_number' => $validated['ojk_license_number'] ?: null,
                'ojk_verified' => $request->boolean('ojk_verified', false),
                'data_source' => $validated['data_source'] ?: 'Manual Owner',
                'is_active' => $request->boolean('is_active', true),
                'is_official_partner' => $request->boolean('is_official_partner', false),
                'sort_order' => (int) (Alternative::where('period_id', $selectedPeriod->id)->max('sort_order') ?? 0) + 1,
            ]);

            foreach ($criteria as $crit) {
                Evaluation::updateOrCreate(
                    [
                        'alternative_id' => $alternative->id,
                        'criterion_id' => $crit->id,
                    ],
                    [
                        'score' => (int) ($validated['scores'][$crit->id] ?? 3),
                    ]
                );
            }
        });

        TopsisService::clearPublicPartnersCache();

        $extra = $syncedMaster ? ' dan disimpan ke Master Asuransi sebagai nilai template baru.' : '.';

        return redirect()
            ->route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives'])
            ->with('success', "Penilaian asuransi {$validated['name']} berhasil ditambahkan ke periode {$selectedPeriod->name}{$extra}");
    }

    public function edit(Alternative $alternative)
    {
        $alternative->load(['evaluations', 'period', 'masterReference']);
        $selectedPeriod = $alternative->period ?? DssPeriod::resolveSelected();
        session(['dss_selected_period_id' => $selectedPeriod->id]);

        $criteria = Criterion::query()
            ->where('period_id', $selectedPeriod->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $existingScores = $alternative->evaluations->pluck('score', 'criterion_id')->toArray();

        return view('dss.alternatives.form', [
            'selectedPeriod' => $selectedPeriod,
            'alternative' => $alternative,
            'criteria' => $criteria,
            'suggestedCode' => $alternative->code,
            'existingScores' => $existingScores,
        ]);
    }

    public function update(Request $request, Alternative $alternative): RedirectResponse
    {
        $periodId = $alternative->period_id;
        $criteria = Criterion::query()
            ->where('period_id', $periodId)
            ->orderBy('sort_order')
            ->get();

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('dss_alternatives', 'code')
                    ->where('period_id', $periodId)
                    ->ignore($alternative->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'company_name' => ['nullable', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'contact_info' => ['nullable', 'string', 'max:150'],
            'ojk_license_number' => ['nullable', 'string', 'max:140'],
            'ojk_verified' => ['nullable', 'boolean'],
            'data_source' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
            'is_official_partner' => ['nullable', 'boolean'],
            'sync_to_master' => ['nullable', 'boolean'],
            'scores' => ['required', 'array'],
            'scores.*' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $syncedMaster = false;

        DB::transaction(function () use ($validated, $alternative, $criteria, $request, &$syncedMaster) {
            $masterId = $alternative->ojk_reference_id;

            if ($request->boolean('sync_to_master')) {
                $master = $this->upsertMasterFromScores($validated, $criteria, $request, $alternative->masterReference);
                $masterId = $master->id;
                $syncedMaster = true;
            }

            $alternative->update([
                'ojk_reference_id' => $masterId,
                'code' => strtoupper(trim($validated['code'])),
                'name' => trim($validated['name']),
                'short_description' => $validated['short_description'] ?? null,
                'contact_info' => $validated['contact_info'] ?? null,
                'ojk_license_number' => $validated['ojk_license_number'] ?: null,
                'ojk_verified' => $request->boolean('ojk_verified'),
                'data_source' => $validated['data_source'] ?: $alternative->data_source,
                'is_active' => $request->boolean('is_active'),
                'is_official_partner' => $request->boolean('is_official_partner'),
            ]);

            foreach ($criteria as $crit) {
                Evaluation::updateOrCreate(
                    [
                        'alternative_id' => $alternative->id,
                        'criterion_id' => $crit->id,
                    ],
                    [
                        'score' => (int) ($validated['scores'][$crit->id] ?? 3),
                    ]
                );
            }
        });

        TopsisService::clearPublicPartnersCache();

        $extra = $syncedMaster ? ' Nilai template di Master Asuransi juga ikut diperbarui.' : '';

        return redirect()
            ->route('dss.custom', ['period' => $periodId, 'tab' => 'alternatives'])
            ->with('success', "Penilaian {$alternative->name} berhasil diperbarui.{$extra}");
    }

    /**
     * Simpan perubahan skor penilaian secara cepat (bulk matrix save) pada tab Penilaian Asuransi.
     */
    public function bulkUpdateScores(Request $request): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null)
            ?? DssBaselineSeeder::ensureDefaultPeriod();

        $validated = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*' => ['array'],
            'scores.*.*' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $validAltIds = Alternative::where('period_id', $selectedPeriod->id)->pluck('id')->all();
        $validCritIds = Criterion::where('period_id', $selectedPeriod->id)->pluck('id')->all();
        $validAltLookup = array_flip($validAltIds);
        $validCritLookup = array_flip($validCritIds);

        DB::transaction(function () use ($validated, $validAltLookup, $validCritLookup) {
            foreach ($validated['scores'] as $altId => $critScores) {
                if (!isset($validAltLookup[(int) $altId])) {
                    continue;
                }
                foreach ($critScores as $critId => $scoreVal) {
                    if (!isset($validCritLookup[(int) $critId])) {
                        continue;
                    }
                    Evaluation::updateOrCreate(
                        [
                            'alternative_id' => (int) $altId,
                            'criterion_id' => (int) $critId,
                        ],
                        [
                            'score' => max(1, min(5, (int) $scoreVal)),
                        ]
                    );
                }
            }
        });

        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives'])
            ->with('success', "Seluruh skor penilaian periode {$selectedPeriod->name} berhasil disimpan. Matriks TOPSIS & Ringkasan SPK otomatis diperbarui.");
    }

    /**
     * Unduh template CSV impor kandidat asuransi OJK.
     */
    public function downloadCsvTemplate(): StreamedResponse
    {
        $filename = 'Template_Import_Asuransi_OJK_EleganceMotors.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'kode',
                'nama_perusahaan',
                'nomor_izin_ojk',
                'kontak',
                'deskripsi',
                'c1',
                'c2',
                'c3',
                'c4',
                'mitra_resmi',
            ]);

            fputcsv($handle, [
                'A16',
                'BCA Insurance',
                'Terdaftar & Diawasi OJK — Asuransi Umum',
                'Halo BCA 1 500 888',
                'Anak usaha Bank BCA dengan layanan klaim terintegrasi untuk kendaraan bermotor.',
                4,
                5,
                3,
                4,
                0,
            ]);

            fputcsv($handle, [
                'A17',
                'Sompo Insurance Indonesia',
                'Terdaftar & Diawasi OJK — Asuransi Umum',
                '1 4051 • customer@sompo.co.id',
                'Produk AutoFirst dengan standar perbaikan bengkel rekanan yang rapi.',
                4,
                4,
                3,
                4,
                0,
            ]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Import data asuransi dari file CSV OJK/Excel khusus ke periode terpilih.
     */
    public function importCsv(Request $request): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null)
            ?? DssBaselineSeeder::ensureDefaultPeriod();

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'csv_file.required' => 'Pilih file CSV terlebih dahulu sebelum mengimpor.',
            'csv_file.mimes' => 'Format file harus berupa .csv (Comma/Semicolon Separated Values).',
        ]);

        $file = $request->file('csv_file');
        $rawContent = file_get_contents($file->getRealPath());
        if ($rawContent === false || trim($rawContent) === '') {
            return back()->withErrors(['csv_file' => 'File CSV kosong atau tidak dapat dibaca.']);
        }

        $rawContent = preg_replace('/^\xEF\xBB\xBF/', '', $rawContent);
        $lines = preg_split('/\r\n|\r|\n/', trim($rawContent));
        if (!$lines || count($lines) < 2) {
            return back()->withErrors(['csv_file' => 'File CSV harus memiliki baris header dan minimal 1 baris data.']);
        }

        $headerLine = $lines[0];
        $delimiter = substr_count($headerLine, ';') > substr_count($headerLine, ',') ? ';' : ',';

        $headers = array_map(
            fn ($h) => mb_strtolower(trim((string) $h)),
            str_getcsv($headerLine, $delimiter)
        );

        $criteria = Criterion::query()
            ->where('period_id', $selectedPeriod->id)
            ->orderBy('sort_order')
            ->get()
            ->keyBy(fn ($c) => mb_strtolower($c->code));

        $masterMap = OjkReference::query()
            ->get(['id', 'brand_name'])
            ->mapWithKeys(fn ($m) => [mb_strtolower(trim($m->brand_name)) => $m->id])
            ->all();

        $createdCount = 0;
        $updatedCount = 0;
        $skippedRows = 0;

        DB::transaction(function () use ($lines, $delimiter, $headers, $criteria, $selectedPeriod, $masterMap, &$createdCount, &$updatedCount, &$skippedRows) {
            $maxSort = (int) (Alternative::where('period_id', $selectedPeriod->id)->max('sort_order') ?? 0);

            for ($i = 1; $i < count($lines); $i++) {
                $line = trim($lines[$i]);
                if ($line === '') {
                    continue;
                }

                $cols = str_getcsv($line, $delimiter);
                $row = [];
                foreach ($headers as $idx => $key) {
                    $row[$key] = isset($cols[$idx]) ? trim((string) $cols[$idx]) : '';
                }

                $name = $row['nama_perusahaan'] ?? $row['nama'] ?? $row['name'] ?? '';
                if ($name === '') {
                    $skippedRows++;
                    continue;
                }

                $code = strtoupper($row['kode'] ?? $row['code'] ?? '');
                $existing = null;
                if ($code !== '') {
                    $existing = Alternative::where('period_id', $selectedPeriod->id)->where('code', $code)->first();
                }
                if (!$existing) {
                    $existing = Alternative::where('period_id', $selectedPeriod->id)
                        ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                        ->first();
                }

                $license = $row['nomor_izin_ojk'] ?? $row['status_ojk'] ?? $row['ojk_license_number'] ?? 'Terdaftar & Diawasi OJK — Asuransi Umum';
                $contact = $row['kontak'] ?? $row['contact_info'] ?? null;
                $desc = $row['deskripsi'] ?? $row['short_description'] ?? null;
                $isOfficial = in_array(mb_strtolower($row['mitra_resmi'] ?? '0'), ['1', 'ya', 'yes', 'true'], true);
                $masterId = $masterMap[mb_strtolower(trim($name))] ?? null;

                if ($existing) {
                    $existing->update([
                        'ojk_reference_id' => $existing->ojk_reference_id ?: $masterId,
                        'name' => $name,
                        'ojk_license_number' => $license ?: $existing->ojk_license_number,
                        'ojk_verified' => true,
                        'contact_info' => $contact !== '' ? $contact : $existing->contact_info,
                        'short_description' => $desc !== '' ? $desc : $existing->short_description,
                        'data_source' => 'Import CSV OJK',
                        'is_official_partner' => $isOfficial,
                    ]);
                    $alternative = $existing;
                    $updatedCount++;
                } else {
                    if ($code === '' || Alternative::where('period_id', $selectedPeriod->id)->where('code', $code)->exists()) {
                        $code = $this->generateNextCode($selectedPeriod->id);
                    }
                    $maxSort++;
                    $alternative = Alternative::create([
                        'period_id' => $selectedPeriod->id,
                        'ojk_reference_id' => $masterId,
                        'code' => $code,
                        'name' => $name,
                        'ojk_license_number' => $license ?: 'Terdaftar & Diawasi OJK — Asuransi Umum',
                        'ojk_verified' => true,
                        'contact_info' => $contact ?: null,
                        'short_description' => $desc ?: null,
                        'data_source' => 'Import CSV OJK',
                        'is_active' => true,
                        'is_official_partner' => $isOfficial,
                        'sort_order' => $maxSort,
                    ]);
                    $createdCount++;
                }

                foreach ($criteria as $codeLower => $crit) {
                    $rawScore = $row[$codeLower]
                        ?? $row[$codeLower . '_skor']
                        ?? $row['skor_' . $codeLower]
                        ?? 3;
                    $scoreInt = max(1, min(5, (int) round((float) $rawScore)));

                    Evaluation::updateOrCreate(
                        [
                            'alternative_id' => $alternative->id,
                            'criterion_id' => $crit->id,
                        ],
                        [
                            'score' => $scoreInt,
                            'notes' => 'Diimpor dari CSV Referensi OJK',
                        ]
                    );
                }
            }
        });

        TopsisService::clearPublicPartnersCache();

        if ($createdCount === 0 && $updatedCount === 0) {
            return back()->withErrors(['csv_file' => 'Tidak ada baris valid yang dapat diimpor. Pastikan nama kolom sesuai template CSV OJK.']);
        }

        $msg = "Import CSV OJK ke periode {$selectedPeriod->name} selesai: {$createdCount} alternatif baru ditambahkan, {$updatedCount} data diperbarui.";
        if ($skippedRows > 0) {
            $msg .= " ({$skippedRows} baris dilewati karena nama perusahaan kosong).";
        }

        return redirect()
            ->route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives'])
            ->with('success', $msg);
    }

    public function toggleActive(Alternative $alternative): RedirectResponse
    {
        $alternative->update(['is_active' => !$alternative->is_active]);
        TopsisService::clearPublicPartnersCache();

        $statusText = $alternative->is_active ? 'diaktifkan kembali dalam perhitungan TOPSIS' : 'dinonaktifkan dari perhitungan TOPSIS';

        return back()->with('success', "{$alternative->name} berhasil {$statusText}.");
    }

    public function toggleOfficialPartner(Alternative $alternative): RedirectResponse
    {
        $alternative->update(['is_official_partner' => !$alternative->is_official_partner]);
        TopsisService::clearPublicPartnersCache();

        $statusText = $alternative->is_official_partner
            ? 'ditetapkan sebagai Mitra Resmi Showroom Elegance Motors'
            : 'dilepas dari daftar Mitra Resmi Showroom';

        return back()->with('success', "{$alternative->name} berhasil {$statusText}.");
    }

    public function destroy(Alternative $alternative): RedirectResponse
    {
        $periodId = $alternative->period_id;
        $name = $alternative->name;
        $alternative->delete();
        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.custom', ['period' => $periodId, 'tab' => 'alternatives'])
            ->with('success', "Alternatif {$name} berhasil dihapus dari periode ini (data induk di Master Asuransi tetap tersimpan).");
    }

    /**
     * Pulihkan hanya periode terpilih ke 4 kriteria dan 15 alternatif acuan OJK.
     */
    public function resetBaseline(Request $request): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null)
            ?? DssBaselineSeeder::ensureDefaultPeriod();

        DssBaselineSeeder::resetPeriodToBaseline($selectedPeriod);
        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.custom', ['period' => $selectedPeriod->id, 'tab' => 'alternatives'])
            ->with('success', "Racikan periode {$selectedPeriod->name} berhasil dipulihkan ke Data Acuan Final OJK (4 kriteria & 15 alternatif) tanpa mengubah periode lainnya.");
    }

    /**
     * Sinkronisasi opt-in nilai & profil ke data induk Master Asuransi.
     */
    private function upsertMasterFromScores(array $validated, $criteria, Request $request, ?OjkReference $existingMaster): OjkReference
    {
        $brandName = trim($validated['name']);
        $master = $existingMaster
            ?? OjkReference::whereRaw('LOWER(brand_name) = ?', [mb_strtolower($brandName)])->first();

        $stdScores = [
            'C1' => $master?->suggested_c1 ?? 3,
            'C2' => $master?->suggested_c2 ?? 3,
            'C3' => $master?->suggested_c3 ?? 3,
            'C4' => $master?->suggested_c4 ?? 3,
        ];
        $extraScores = $master?->extra_scores ?? [];

        foreach ($criteria as $crit) {
            if (!isset($validated['scores'][$crit->id])) {
                continue;
            }
            $codeUpper = strtoupper($crit->code);
            $scoreInt = max(1, min(5, (int) $validated['scores'][$crit->id]));
            if (array_key_exists($codeUpper, $stdScores)) {
                $stdScores[$codeUpper] = $scoreInt;
            } else {
                $extraScores[$codeUpper] = $scoreInt;
            }
        }

        $payload = [
            'brand_name' => $brandName,
            'company_name' => trim((string) ($validated['company_name'] ?? '')) ?: ($master?->company_name ?: $brandName),
            'ojk_status' => $validated['ojk_license_number'] ?: ($master?->ojk_status ?: 'Terdaftar & Diawasi OJK — Asuransi Umum'),
            'ojk_verified' => $request->boolean('ojk_verified', $master?->ojk_verified ?? true),
            'contact_info' => $validated['contact_info'] ?: $master?->contact_info,
            'description' => $validated['short_description'] ?: $master?->description,
            'suggested_c1' => $stdScores['C1'],
            'suggested_c2' => $stdScores['C2'],
            'suggested_c3' => $stdScores['C3'],
            'suggested_c4' => $stdScores['C4'],
            'extra_scores' => !empty($extraScores) ? $extraScores : null,
            'source_note' => $master ? $master->source_note : 'Disimpan dari Penilaian Owner',
        ];

        if ($master) {
            $master->update($payload);
            return $master;
        }

        return OjkReference::create($payload);
    }

    private function generateNextCode(int $periodId): string
    {
        $nextNumber = Alternative::where('period_id', $periodId)->count() + 1;
        $code = 'A' . $nextNumber;
        while (Alternative::where('period_id', $periodId)->where('code', $code)->exists()) {
            $nextNumber++;
            $code = 'A' . $nextNumber;
        }
        return $code;
    }
}
