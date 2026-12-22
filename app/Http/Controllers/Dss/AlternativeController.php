<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criterion;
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
    public function index(Request $request)
    {
        $criteria = Criterion::query()->orderBy('sort_order')->orderBy('id')->get();

        $query = Alternative::query()
            ->with('evaluations')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('ojk_license_number', 'like', "%{$search}%");
            });
        }

        if ($request->query('filter') === 'official') {
            $query->where('is_official_partner', true);
        } elseif ($request->query('filter') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->query('filter') === 'inactive') {
            $query->where('is_active', false);
        } elseif ($request->query('filter') === 'ojk') {
            $query->where('ojk_verified', true);
        }

        $alternatives = $query->get();
        $ojkCount = OjkReference::count();

        return view('dss.alternatives.index', compact('alternatives', 'criteria', 'ojkCount'));
    }

    public function create()
    {
        $criteria = Criterion::query()->orderBy('sort_order')->orderBy('id')->get();
        $suggestedCode = $this->generateNextCode();
        $ojkReferences = OjkReference::query()->orderBy('brand_name')->get();
        $existingNames = Alternative::pluck('name')
            ->map(fn (string $n) => mb_strtolower(trim($n)))
            ->all();

        $criteriaCodeToId = $criteria->pluck('id', 'code')->toArray();

        return view('dss.alternatives.form', [
            'alternative' => null,
            'criteria' => $criteria,
            'suggestedCode' => $suggestedCode,
            'existingScores' => [],
            'ojkReferences' => $ojkReferences,
            'existingNames' => $existingNames,
            'criteriaCodeToId' => $criteriaCodeToId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $criteria = Criterion::query()->orderBy('sort_order')->get();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:dss_alternatives,code'],
            'name' => ['required', 'string', 'max:150'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'contact_info' => ['nullable', 'string', 'max:150'],
            'ojk_license_number' => ['nullable', 'string', 'max:140'],
            'ojk_verified' => ['nullable', 'boolean'],
            'data_source' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
            'is_official_partner' => ['nullable', 'boolean'],
            'scores' => ['required', 'array'],
            'scores.*' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        DB::transaction(function () use ($validated, $criteria, $request) {
            $alternative = Alternative::create([
                'code' => strtoupper(trim($validated['code'])),
                'name' => trim($validated['name']),
                'short_description' => $validated['short_description'] ?? null,
                'contact_info' => $validated['contact_info'] ?? null,
                'ojk_license_number' => $validated['ojk_license_number'] ?: null,
                'ojk_verified' => $request->boolean('ojk_verified', false),
                'data_source' => $validated['data_source'] ?: 'Manual Owner',
                'is_active' => $request->boolean('is_active', true),
                'is_official_partner' => $request->boolean('is_official_partner', false),
                'sort_order' => (Alternative::max('sort_order') ?? 0) + 1,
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

        return redirect()
            ->route('dss.alternatives.index')
            ->with('success', "Alternatif asuransi {$validated['name']} berhasil ditambahkan ke matriks keputusan.");
    }

    public function edit(Alternative $alternative)
    {
        $alternative->load('evaluations');
        $criteria = Criterion::query()->orderBy('sort_order')->orderBy('id')->get();
        $existingScores = $alternative->evaluations->pluck('score', 'criterion_id')->toArray();
        $ojkReferences = OjkReference::query()->orderBy('brand_name')->get();
        $existingNames = Alternative::where('id', '!=', $alternative->id)
            ->pluck('name')
            ->map(fn (string $n) => mb_strtolower(trim($n)))
            ->all();
        $criteriaCodeToId = $criteria->pluck('id', 'code')->toArray();

        return view('dss.alternatives.form', [
            'alternative' => $alternative,
            'criteria' => $criteria,
            'suggestedCode' => $alternative->code,
            'existingScores' => $existingScores,
            'ojkReferences' => $ojkReferences,
            'existingNames' => $existingNames,
            'criteriaCodeToId' => $criteriaCodeToId,
        ]);
    }

    public function update(Request $request, Alternative $alternative): RedirectResponse
    {
        $criteria = Criterion::query()->orderBy('sort_order')->get();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', Rule::unique('dss_alternatives', 'code')->ignore($alternative->id)],
            'name' => ['required', 'string', 'max:150'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'contact_info' => ['nullable', 'string', 'max:150'],
            'ojk_license_number' => ['nullable', 'string', 'max:140'],
            'ojk_verified' => ['nullable', 'boolean'],
            'data_source' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
            'is_official_partner' => ['nullable', 'boolean'],
            'scores' => ['required', 'array'],
            'scores.*' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        DB::transaction(function () use ($validated, $alternative, $criteria, $request) {
            $alternative->update([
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

        return redirect()
            ->route('dss.alternatives.index')
            ->with('success', "Data alternatif {$alternative->name} berhasil diperbarui.");
    }

    /**
     * Download CSV template for importing OJK general insurance candidates.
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
     * Import one or many insurance alternatives from an OJK / Excel CSV file.
     * Supports both comma (,) and semicolon (;) delimiters for Indonesian Excel compatibility.
     */
    public function importCsv(Request $request): RedirectResponse
    {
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

        // Strip UTF-8 BOM if present
        $rawContent = preg_replace('/^\xEF\xBB\xBF/', '', $rawContent);
        $lines = preg_split('/\r\n|\r|\n/', trim($rawContent));
        if (!$lines || count($lines) < 2) {
            return back()->withErrors(['csv_file' => 'File CSV harus memiliki baris header dan minimal 1 baris data.']);
        }

        // Detect delimiter (semicolon vs comma) from header line
        $headerLine = $lines[0];
        $delimiter = substr_count($headerLine, ';') > substr_count($headerLine, ',') ? ';' : ',';

        $headers = array_map(
            fn ($h) => mb_strtolower(trim((string) $h)),
            str_getcsv($headerLine, $delimiter)
        );

        $criteria = Criterion::query()->orderBy('sort_order')->get()->keyBy(fn ($c) => mb_strtolower($c->code));

        $createdCount = 0;
        $updatedCount = 0;
        $skippedRows = 0;

        DB::transaction(function () use ($lines, $delimiter, $headers, $criteria, &$createdCount, &$updatedCount, &$skippedRows) {
            $maxSort = (int) (Alternative::max('sort_order') ?? 0);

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
                    $existing = Alternative::where('code', $code)->first();
                }
                if (!$existing) {
                    $existing = Alternative::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first();
                }

                $license = $row['nomor_izin_ojk'] ?? $row['status_ojk'] ?? $row['ojk_license_number'] ?? 'Terdaftar & Diawasi OJK — Asuransi Umum';
                $contact = $row['kontak'] ?? $row['contact_info'] ?? null;
                $desc = $row['deskripsi'] ?? $row['short_description'] ?? null;
                $isOfficial = in_array(mb_strtolower($row['mitra_resmi'] ?? '0'), ['1', 'ya', 'yes', 'true'], true);

                if ($existing) {
                    $existing->update([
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
                    if ($code === '' || Alternative::where('code', $code)->exists()) {
                        $code = $this->generateNextCode();
                    }
                    $maxSort++;
                    $alternative = Alternative::create([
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

                // Parse C1..C4 scores (clamped between 1 and 5, default 3 if omitted)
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

        if ($createdCount === 0 && $updatedCount === 0) {
            return back()->withErrors(['csv_file' => 'Tidak ada baris valid yang dapat diimpor. Pastikan nama kolom sesuai template CSV OJK.']);
        }

        $msg = "Import CSV OJK selesai: {$createdCount} alternatif baru ditambahkan, {$updatedCount} data diperbarui.";
        if ($skippedRows > 0) {
            $msg .= " ({$skippedRows} baris dilewati karena nama perusahaan kosong).";
        }

        return redirect()
            ->route('dss.alternatives.index')
            ->with('success', $msg);
    }

    public function toggleActive(Alternative $alternative): RedirectResponse
    {
        $alternative->update(['is_active' => !$alternative->is_active]);
        $statusText = $alternative->is_active ? 'diaktifkan kembali dalam perhitungan TOPSIS' : 'dinonaktifkan dari perhitungan TOPSIS';

        return back()->with('success', "{$alternative->name} berhasil {$statusText}.");
    }

    public function toggleOfficialPartner(Alternative $alternative): RedirectResponse
    {
        $alternative->update(['is_official_partner' => !$alternative->is_official_partner]);
        $statusText = $alternative->is_official_partner
            ? 'ditetapkan sebagai Mitra Resmi Showroom Elegance Motors'
            : 'dilepas dari daftar Mitra Resmi Showroom';

        return back()->with('success', "{$alternative->name} berhasil {$statusText}.");
    }

    public function destroy(Alternative $alternative): RedirectResponse
    {
        $name = $alternative->name;
        $alternative->delete();

        return redirect()
            ->route('dss.alternatives.index')
            ->with('success', "Alternatif {$name} berhasil dihapus.");
    }

    /**
     * Restore exact 15 OJK/validated baseline insurance companies and 4 criteria.
     */
    public function resetBaseline(): RedirectResponse
    {
        DssBaselineSeeder::resetAllToBaseline();
        TopsisService::clearPublicPartnersCache();

        return redirect()
            ->route('dss.alternatives.index')
            ->with('success', 'Seluruh data kriteria dan 15 alternatif asuransi berhasil dipulihkan ke Data Acuan Final (OJK/IKNB).');
    }

    private function generateNextCode(): string
    {
        $nextNumber = Alternative::count() + 1;
        $code = 'A' . $nextNumber;
        while (Alternative::where('code', $code)->exists()) {
            $nextNumber++;
            $code = 'A' . $nextNumber;
        }
        return $code;
    }
}
