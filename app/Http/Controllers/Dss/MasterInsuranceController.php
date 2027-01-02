<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DssPeriod;
use App\Models\Evaluation;
use App\Models\OjkReference;
use App\Services\OjkSpreadsheetService;
use App\Services\TopsisService;
use Database\Seeders\DssBaselineSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MasterInsuranceController extends Controller
{
    public const IMPORT_PREVIEW_SESSION_KEY = 'dss_master_import_preview';

    public function __construct(private readonly OjkSpreadsheetService $spreadsheet) {}

    /**
     * Halaman khusus Master Asuransi (Katalog Induk Perusahaan, Import OJK Excel/CSV & Pilih Cepat ke Periode SPK).
     */
    public function index(Request $request)
    {
        $periods = DssPeriod::query()
            ->ordered()
            ->withCount(['criteria', 'alternatives'])
            ->get();

        if ($periods->isEmpty()) {
            DssBaselineSeeder::ensureDefaultPeriod();
            $periods = DssPeriod::query()
                ->ordered()
                ->withCount(['criteria', 'alternatives'])
                ->get();
        }

        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period') ?: null);
        $activePeriod = DssPeriod::getActive();

        $periodAlternatives = Alternative::query()
            ->where('period_id', $selectedPeriod->id)
            ->get(['id', 'ojk_reference_id', 'code', 'name', 'is_active', 'is_official_partner']);

        $inPeriodByMasterId = [];
        $inPeriodByName = [];
        foreach ($periodAlternatives as $alt) {
            if ($alt->ojk_reference_id) {
                $inPeriodByMasterId[$alt->ojk_reference_id] = $alt;
            }
            $inPeriodByName[mb_strtolower(trim($alt->name))] = $alt;
        }

        $allMasters = OjkReference::query()
            ->orderBy('brand_name')
            ->get();

        $totalMaster = $allMasters->count();
        $selectedInPeriodCount = 0;

        $enrichedMasters = $allMasters->map(function (OjkReference $master) use ($inPeriodByMasterId, $inPeriodByName, &$selectedInPeriodCount) {
            $linkedAlt = $inPeriodByMasterId[$master->id]
                ?? $inPeriodByName[mb_strtolower(trim($master->brand_name))]
                ?? null;

            $isInPeriod = $linkedAlt !== null;
            if ($isInPeriod) {
                $selectedInPeriodCount++;
            }

            $master->setAttribute('in_period', $isInPeriod);
            $master->setAttribute('period_alternative', $linkedAlt);

            return $master;
        });

        $availableCount = $totalMaster - $selectedInPeriodCount;

        $search = trim((string) $request->query('search', ''));
        $statusFilter = (string) $request->query('status', 'all');

        $masters = $enrichedMasters->filter(function (OjkReference $m) use ($search, $statusFilter) {
            if ($search !== '') {
                $haystack = mb_strtolower($m->brand_name . ' ' . $m->company_name . ' ' . $m->category . ' ' . $m->ojk_status);
                if (!str_contains($haystack, mb_strtolower($search))) {
                    return false;
                }
            }

            if ($statusFilter === 'selected') {
                return (bool) $m->getAttribute('in_period');
            }
            if ($statusFilter === 'available') {
                return !$m->getAttribute('in_period');
            }
            if ($statusFilter === 'ojk') {
                return (bool) $m->ojk_verified;
            }

            return true;
        })->values();

        $importPreview = session(self::IMPORT_PREVIEW_SESSION_KEY);
        $monthOptions = DssPeriod::monthOptions();

        return view('dss.master.index', compact(
            'periods',
            'selectedPeriod',
            'activePeriod',
            'masters',
            'totalMaster',
            'selectedInPeriodCount',
            'availableCount',
            'search',
            'statusFilter',
            'importPreview',
            'monthOptions'
        ));
    }

    /**
     * Unduh Template Excel (.xlsx) resmi untuk import ke Master Asuransi.
     */
    public function downloadTemplateXlsx(): BinaryFileResponse
    {
        $path = $this->spreadsheet->createTemplateXlsx();

        return response()
            ->download($path, 'Template_Master_Asuransi_OJK_EleganceMotors.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    /**
     * Unduh Template CSV untuk import ke Master Asuransi.
     */
    public function downloadTemplateCsv(): StreamedResponse
    {
        $filename = 'Template_Master_Asuransi_OJK_EleganceMotors.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'nama_merek',
                'nama_perusahaan',
                'nomor_izin_ojk',
                'kategori',
                'kontak',
                'website',
                'deskripsi',
                'c1',
                'c2',
                'c3',
                'c4',
            ]);

            fputcsv($handle, [
                'BCA Insurance',
                'PT Asuransi Umum BCA',
                'Terdaftar & Diawasi OJK — Asuransi Umum',
                'Asuransi Umum',
                'Halo BCA 1 500 888',
                'https://www.bcainsurance.co.id',
                'Anak usaha Bank BCA dengan layanan klaim terintegrasi untuk kendaraan bermotor.',
                4,
                5,
                3,
                4,
            ]);

            fputcsv($handle, [
                'Sompo Insurance',
                'PT Sompo Insurance Indonesia',
                'Terdaftar & Diawasi OJK — Asuransi Umum',
                'Asuransi Umum',
                '1 4051 • customer@sompo.co.id',
                'https://www.sompo.co.id',
                'Produk AutoFirst dengan standar perbaikan bengkel rekanan yang rapi.',
                4,
                4,
                3,
                4,
            ]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Tahap 1 Import Profesional: Baca file Excel (.xlsx) / CSV OJK dan tampilkan tabel Preview.
     */
    public function previewImport(Request $request): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null);

        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ], [
            'excel_file.required' => 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
            'excel_file.mimes' => 'Format file harus berupa Excel (.xlsx) atau CSV (.csv).',
            'excel_file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $file = $request->file('excel_file');
        $ext = (string) $file->getClientOriginalExtension();
        $originalName = (string) $file->getClientOriginalName();

        try {
            $preview = $this->spreadsheet->parseFile($file->getRealPath(), $ext, $originalName);
        } catch (\Throwable $e) {
            return redirect()
                ->route('dss.master.index', $selectedPeriod ? ['period' => $selectedPeriod->id] : [])
                ->withErrors(['excel_file' => $e->getMessage()]);
        }

        $preview['period_id'] = $selectedPeriod?->id;
        session([self::IMPORT_PREVIEW_SESSION_KEY => $preview]);

        $redirectUrl = route('dss.master.index', $selectedPeriod ? ['period' => $selectedPeriod->id] : []) . '#ojkImportPreviewSection';

        return redirect($redirectUrl)
            ->with('scroll_to_preview', true)
            ->with('success', "File \"{$originalName}\" berhasil dibaca ({$preview['total_rows']} perusahaan terdeteksi). Silakan periksa tabel preview di bawah sebelum konfirmasi import.");
    }

    /**
     * Tahap 2 Import Profesional: Konfirmasi & simpan baris terpilih dari Preview ke Master Asuransi.
     */
    public function confirmImport(Request $request): RedirectResponse
    {
        $preview = session(self::IMPORT_PREVIEW_SESSION_KEY);
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: ($preview['period_id'] ?? null));

        if (!$preview || empty($preview['rows'])) {
            return redirect()
                ->route('dss.master.index', $selectedPeriod ? ['period' => $selectedPeriod->id] : [])
                ->with('error', 'Sesi preview import sudah berakhir. Silakan unggah kembali file Excel/CSV OJK.');
        }

        $validated = $request->validate([
            'selected_rows' => ['required', 'array', 'min:1'],
            'selected_rows.*' => ['integer'],
            'also_add_to_period' => ['nullable', 'boolean'],
            'row_scores' => ['nullable', 'array'],
        ], [
            'selected_rows.required' => 'Pilih minimal 1 baris perusahaan dari tabel preview untuk diimpor.',
        ]);

        $selectedIndices = array_flip(array_map('intval', $validated['selected_rows']));
        $rowScoresInput = $request->input('row_scores', []);
        $alsoAddToPeriod = $request->boolean('also_add_to_period', false);

        $createdCount = 0;
        $updatedCount = 0;
        $attachedCount = 0;

        DB::transaction(function () use (
            $preview,
            $selectedIndices,
            $rowScoresInput,
            $alsoAddToPeriod,
            $selectedPeriod,
            &$createdCount,
            &$updatedCount,
            &$attachedCount
        ) {
            foreach ($preview['rows'] as $row) {
                $idx = (int) $row['row_index'];
                if (!isset($selectedIndices[$idx])) {
                    continue;
                }

                $override = is_array($rowScoresInput[$idx] ?? null) ? $rowScoresInput[$idx] : [];
                $c1 = max(1, min(5, (int) ($override['c1'] ?? $row['c1'] ?? 3)));
                $c2 = max(1, min(5, (int) ($override['c2'] ?? $row['c2'] ?? 3)));
                $c3 = max(1, min(5, (int) ($override['c3'] ?? $row['c3'] ?? 3)));
                $c4 = max(1, min(5, (int) ($override['c4'] ?? $row['c4'] ?? 3)));

                $existing = null;
                if (!empty($row['existing_id'])) {
                    $existing = OjkReference::find((int) $row['existing_id']);
                }
                if (!$existing) {
                    $existing = OjkReference::whereRaw('LOWER(brand_name) = ?', [mb_strtolower($row['brand_name'])])
                        ->orWhereRaw('LOWER(company_name) = ?', [mb_strtolower($row['company_name'])])
                        ->first();
                }

                $payload = [
                    'brand_name' => $row['brand_name'],
                    'company_name' => $row['company_name'],
                    'ojk_status' => $row['ojk_status'] ?: 'Terdaftar & Diawasi OJK — Asuransi Umum',
                    'ojk_verified' => true,
                    'category' => $row['category'] ?: 'Asuransi Umum',
                    'contact_info' => $row['contact_info'] ?: ($existing?->contact_info),
                    'website' => $row['website'] ?: ($existing?->website),
                    'description' => $row['description'] ?: ($existing?->description),
                    'suggested_c1' => $c1,
                    'suggested_c2' => $c2,
                    'suggested_c3' => $c3,
                    'suggested_c4' => $c4,
                    'source_note' => 'Import Resmi OJK (' . ($preview['extension'] ?? 'EXCEL') . ')',
                ];

                if ($existing) {
                    $existing->update($payload);
                    $master = $existing;
                    $updatedCount++;
                } else {
                    $master = OjkReference::create($payload);
                    $createdCount++;
                }

                if ($alsoAddToPeriod && $selectedPeriod && !$this->existsInPeriod($selectedPeriod->id, $master)) {
                    $this->attachMasterToPeriod($selectedPeriod, $master);
                    $attachedCount++;
                }
            }
        });

        session()->forget(self::IMPORT_PREVIEW_SESSION_KEY);
        if ($attachedCount > 0) {
            TopsisService::clearPublicPartnersCache();
        }

        $msg = "Import data OJK selesai: {$createdCount} perusahaan baru masuk Master Asuransi, {$updatedCount} data diperbarui.";
        if ($attachedCount > 0 && $selectedPeriod) {
            $msg .= " Sebanyak {$attachedCount} perusahaan juga langsung masuk ke periode {$selectedPeriod->name} & ter-ranking di Ringkasan SPK.";
        }

        return redirect()
            ->route('dss.master.index', $selectedPeriod ? ['period' => $selectedPeriod->id] : [])
            ->with('success', $msg);
    }

    /**
     * Batalkan sesi preview import Excel/CSV.
     */
    public function cancelImportPreview(Request $request): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null);
        session()->forget(self::IMPORT_PREVIEW_SESSION_KEY);

        return redirect()
            ->route('dss.master.index', $selectedPeriod ? ['period' => $selectedPeriod->id] : [])
            ->with('success', 'Preview import file Excel/CSV dibatalkan.');
    }

    /**
     * Pilih 1 perusahaan dari Master Asuransi -> langsung masuk periode beserta nilai template fix-nya.
     */
    public function attachSingle(Request $request, OjkReference $masterInsurance): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null)
            ?? DssBaselineSeeder::ensureDefaultPeriod();

        if ($this->existsInPeriod($selectedPeriod->id, $masterInsurance)) {
            return back()->with('error', "\"{$masterInsurance->brand_name}\" sudah terdaftar pada periode {$selectedPeriod->name}.");
        }

        $this->attachMasterToPeriod($selectedPeriod, $masterInsurance);
        TopsisService::clearPublicPartnersCache();

        return back()->with('success', "\"{$masterInsurance->brand_name}\" berhasil dipilih ke periode {$selectedPeriod->name} dengan nilai template otomatis dan langsung masuk perhitungan Ringkasan SPK.");
    }

    /**
     * Pilih banyak perusahaan sekaligus (multi-select) dari Master Asuransi ke periode terpilih.
     */
    public function attachBulk(Request $request): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null)
            ?? DssBaselineSeeder::ensureDefaultPeriod();

        $validated = $request->validate([
            'master_ids' => ['required', 'array', 'min:1'],
            'master_ids.*' => ['integer', 'exists:dss_ojk_references,id'],
        ], [
            'master_ids.required' => 'Centang minimal 1 perusahaan asuransi terlebih dahulu.',
        ]);

        $masters = OjkReference::whereIn('id', $validated['master_ids'])
            ->orderBy('brand_name')
            ->get();

        $addedCount = 0;
        $skippedCount = 0;

        DB::transaction(function () use ($masters, $selectedPeriod, &$addedCount, &$skippedCount) {
            foreach ($masters as $master) {
                if ($this->existsInPeriod($selectedPeriod->id, $master)) {
                    $skippedCount++;
                    continue;
                }
                $this->attachMasterToPeriod($selectedPeriod, $master);
                $addedCount++;
            }
        });

        TopsisService::clearPublicPartnersCache();

        if ($addedCount === 0) {
            return back()->with('error', "Seluruh perusahaan yang dicentang sudah terdaftar di periode {$selectedPeriod->name}.");
        }

        $msg = "Berhasil memasukkan {$addedCount} perusahaan asuransi ke periode {$selectedPeriod->name}. Nilai kriteria terisi otomatis dan langsung ter-ranking di Ringkasan SPK.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} perusahaan dilewati karena sudah ada di periode ini.)";
        }

        return back()->with('success', $msg);
    }

    /**
     * Lepaskan perusahaan dari periode terpilih saja (data induk di Master Asuransi tetap tersimpan).
     */
    public function detachFromPeriod(Request $request, OjkReference $masterInsurance): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null)
            ?? DssBaselineSeeder::ensureDefaultPeriod();

        $alternative = Alternative::query()
            ->where('period_id', $selectedPeriod->id)
            ->where(function ($q) use ($masterInsurance) {
                $q->where('ojk_reference_id', $masterInsurance->id)
                    ->orWhereRaw('LOWER(name) = ?', [mb_strtolower(trim($masterInsurance->brand_name))]);
            })
            ->first();

        if (!$alternative) {
            return back()->with('error', "\"{$masterInsurance->brand_name}\" tidak ditemukan pada periode {$selectedPeriod->name}.");
        }

        $alternative->delete();
        TopsisService::clearPublicPartnersCache();

        return back()->with('success', "\"{$masterInsurance->brand_name}\" dilepas dari periode {$selectedPeriod->name}. Data induknya tetap tersimpan di Master Asuransi.");
    }

    /**
     * Tambah perusahaan asuransi baru ke data induk Master Asuransi.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:120', 'unique:dss_ojk_references,brand_name'],
            'company_name' => ['required', 'string', 'max:180'],
            'ojk_status' => ['nullable', 'string', 'max:140'],
            'ojk_verified' => ['nullable', 'boolean'],
            'category' => ['nullable', 'string', 'max:60'],
            'contact_info' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:1500'],
            'suggested_c1' => ['required', 'integer', 'min:1', 'max:5'],
            'suggested_c2' => ['required', 'integer', 'min:1', 'max:5'],
            'suggested_c3' => ['required', 'integer', 'min:1', 'max:5'],
            'suggested_c4' => ['required', 'integer', 'min:1', 'max:5'],
            'also_add_to_period' => ['nullable', 'boolean'],
        ]);

        $master = OjkReference::create([
            'brand_name' => trim($validated['brand_name']),
            'company_name' => trim($validated['company_name']),
            'ojk_status' => $validated['ojk_status'] ?: 'Terdaftar & Diawasi OJK — Asuransi Umum',
            'ojk_verified' => $request->boolean('ojk_verified', true),
            'category' => $validated['category'] ?: 'Asuransi Umum',
            'contact_info' => $validated['contact_info'] ?: null,
            'website' => $validated['website'] ?: null,
            'description' => $validated['description'] ?: null,
            'suggested_c1' => (int) $validated['suggested_c1'],
            'suggested_c2' => (int) $validated['suggested_c2'],
            'suggested_c3' => (int) $validated['suggested_c3'],
            'suggested_c4' => (int) $validated['suggested_c4'],
            'source_note' => 'Master Asuransi Owner',
        ]);

        $extraMsg = '';
        if ($request->boolean('also_add_to_period')) {
            $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null);
            if ($selectedPeriod && !$this->existsInPeriod($selectedPeriod->id, $master)) {
                $this->attachMasterToPeriod($selectedPeriod, $master);
                TopsisService::clearPublicPartnersCache();
                $extraMsg = " dan langsung dimasukkan ke periode {$selectedPeriod->name}";
            }
        }

        return back()->with('success', "Perusahaan \"{$master->brand_name}\" berhasil ditambahkan ke Master Asuransi{$extraMsg}.");
    }

    /**
     * Perbarui profil & nilai template standar di data induk Master Asuransi
     * (tidak mengubah histori periode yang sudah ada).
     */
    public function update(Request $request, OjkReference $masterInsurance): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('dss_ojk_references', 'brand_name')->ignore($masterInsurance->id),
            ],
            'company_name' => ['required', 'string', 'max:180'],
            'ojk_status' => ['nullable', 'string', 'max:140'],
            'ojk_verified' => ['nullable', 'boolean'],
            'category' => ['nullable', 'string', 'max:60'],
            'contact_info' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:1500'],
            'suggested_c1' => ['required', 'integer', 'min:1', 'max:5'],
            'suggested_c2' => ['required', 'integer', 'min:1', 'max:5'],
            'suggested_c3' => ['required', 'integer', 'min:1', 'max:5'],
            'suggested_c4' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $masterInsurance->update([
            'brand_name' => trim($validated['brand_name']),
            'company_name' => trim($validated['company_name']),
            'ojk_status' => $validated['ojk_status'] ?: 'Terdaftar & Diawasi OJK — Asuransi Umum',
            'ojk_verified' => $request->boolean('ojk_verified', false),
            'category' => $validated['category'] ?: 'Asuransi Umum',
            'contact_info' => $validated['contact_info'] ?: null,
            'website' => $validated['website'] ?: null,
            'description' => $validated['description'] ?: null,
            'suggested_c1' => (int) $validated['suggested_c1'],
            'suggested_c2' => (int) $validated['suggested_c2'],
            'suggested_c3' => (int) $validated['suggested_c3'],
            'suggested_c4' => (int) $validated['suggested_c4'],
        ]);

        return back()->with('success', "Data induk Master \"{$masterInsurance->brand_name}\" berhasil diperbarui (histori periode sebelumnya tetap terjaga).");
    }

    /**
     * Hapus perusahaan dari data induk Master Asuransi (riwayat periode sebelumnya tetap aman).
     */
    public function destroy(OjkReference $masterInsurance): RedirectResponse
    {
        $name = $masterInsurance->brand_name;
        $masterInsurance->delete();

        return back()->with('success', "Perusahaan \"{$name}\" berhasil dihapus dari Master Asuransi.");
    }

    private function existsInPeriod(int $periodId, OjkReference $master): bool
    {
        return Alternative::query()
            ->where('period_id', $periodId)
            ->where(function ($q) use ($master) {
                $q->where('ojk_reference_id', $master->id)
                    ->orWhereRaw('LOWER(name) = ?', [mb_strtolower(trim($master->brand_name))]);
            })
            ->exists();
    }

    private function attachMasterToPeriod(DssPeriod $period, OjkReference $master): Alternative
    {
        return DB::transaction(function () use ($period, $master) {
            $criteria = Criterion::query()
                ->where('period_id', $period->id)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $code = $this->generateNextCode($period->id);
            $maxSort = (int) (Alternative::where('period_id', $period->id)->max('sort_order') ?? 0);

            $alternative = Alternative::create([
                'period_id' => $period->id,
                'ojk_reference_id' => $master->id,
                'code' => $code,
                'name' => $master->brand_name,
                'short_description' => $master->description,
                'contact_info' => $master->contact_info,
                'ojk_license_number' => trim($master->ojk_status . ($master->company_name ? ' (' . $master->company_name . ')' : '')),
                'ojk_verified' => (bool) $master->ojk_verified,
                'data_source' => 'Master Asuransi',
                'is_active' => true,
                'is_official_partner' => false,
                'sort_order' => $maxSort + 1,
            ]);

            foreach ($criteria as $crit) {
                Evaluation::updateOrCreate(
                    [
                        'alternative_id' => $alternative->id,
                        'criterion_id' => $crit->id,
                    ],
                    [
                        'score' => $master->scoreForCode($crit->code),
                        'notes' => 'Nilai template otomatis dari Master Asuransi',
                    ]
                );
            }

            return $alternative;
        });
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
