<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Evaluation;
use App\Models\OjkReference;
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
                'data_source' => $validated['data_source'] ?: 'Manual Entry',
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
            ->with('success', "Insurance partner candidate {$validated['name']} added to the decision matrix.");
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
            ->with('success', "Partner {$alternative->name} updated.");
    }

    public function downloadCsvTemplate(): StreamedResponse
    {
        $filename = 'EleganceMotors_Insurance_Partners_Template.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'code',
                'company_name',
                'ojk_license_number',
                'contact_info',
                'short_description',
                'c1',
                'c2',
                'c3',
                'c4',
                'official_partner',
            ]);

            fputcsv($handle, [
                'A16',
                'BCA Insurance',
                'Registered & Supervised by OJK - General Insurance',
                'Halo BCA 1 500 888',
                'Integrated motor insurance protection backed by BCA Group claim service.',
                4,
                5,
                3,
                4,
                0,
            ]);

            fputcsv($handle, [
                'A17',
                'Sompo Insurance Indonesia',
                'Registered & Supervised by OJK - General Insurance',
                '1 4051 / customer@sompo.co.id',
                'AutoFirst motor coverage with standardized partner body shop repairs.',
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

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'csv_file.required' => 'Please select a CSV file to import.',
            'csv_file.mimes' => 'File must be a valid .csv document.',
        ]);

        $file = $request->file('csv_file');
        $rawContent = file_get_contents($file->getRealPath());
        if ($rawContent === false || trim($rawContent) === '') {
            return back()->withErrors(['csv_file' => 'The uploaded CSV file is empty or unreadable.']);
        }

        $rawContent = preg_replace('/^\xEF\xBB\xBF/', '', $rawContent);
        $lines = preg_split('/\r\n|\r|\n/', trim($rawContent));
        if (!$lines || count($lines) < 2) {
            return back()->withErrors(['csv_file' => 'CSV file must contain a header row and at least one data row.']);
        }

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

                $name = $row['company_name'] ?? $row['nama_perusahaan'] ?? $row['nama'] ?? $row['name'] ?? '';
                if ($name === '') {
                    $skippedRows++;
                    continue;
                }

                $code = strtoupper($row['code'] ?? $row['kode'] ?? '');
                $existing = null;
                if ($code !== '') {
                    $existing = Alternative::where('code', $code)->first();
                }
                if (!$existing) {
                    $existing = Alternative::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first();
                }

                $license = $row['ojk_license_number'] ?? $row['nomor_izin_ojk'] ?? $row['status_ojk'] ?? 'Registered & Supervised by OJK - General Insurance';
                $contact = $row['contact_info'] ?? $row['kontak'] ?? null;
                $desc = $row['short_description'] ?? $row['deskripsi'] ?? null;
                $rawOfficial = $row['official_partner'] ?? $row['mitra_resmi'] ?? '0';
                $isOfficial = in_array(mb_strtolower($rawOfficial), ['1', 'ya', 'yes', 'true'], true);

                if ($existing) {
                    $existing->update([
                        'name' => $name,
                        'ojk_license_number' => $license ?: $existing->ojk_license_number,
                        'ojk_verified' => true,
                        'contact_info' => $contact !== '' ? $contact : $existing->contact_info,
                        'short_description' => $desc !== '' ? $desc : $existing->short_description,
                        'data_source' => 'OJK CSV Import',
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
                        'ojk_license_number' => $license ?: 'Registered & Supervised by OJK - General Insurance',
                        'ojk_verified' => true,
                        'contact_info' => $contact ?: null,
                        'short_description' => $desc ?: null,
                        'data_source' => 'OJK CSV Import',
                        'is_active' => true,
                        'is_official_partner' => $isOfficial,
                        'sort_order' => $maxSort,
                    ]);
                    $createdCount++;
                }

                foreach ($criteria as $codeLower => $crit) {
                    $rawScore = $row[$codeLower]
                        ?? $row[$codeLower . '_score']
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
                            'notes' => 'Imported from CSV',
                        ]
                    );
                }
            }
        });

        if ($createdCount === 0 && $updatedCount === 0) {
            return back()->withErrors(['csv_file' => 'No valid rows found. Please follow the CSV template column headers.']);
        }

        $msg = "CSV import completed: {$createdCount} added, {$updatedCount} updated.";
        if ($skippedRows > 0) {
            $msg .= " ({$skippedRows} skipped due to empty company name).";
        }

        return redirect()
            ->route('dss.alternatives.index')
            ->with('success', $msg);
    }

    public function toggleActive(Alternative $alternative): RedirectResponse
    {
        $alternative->update(['is_active' => !$alternative->is_active]);
        $statusText = $alternative->is_active ? 'enabled in TOPSIS matrix' : 'disabled from TOPSIS matrix';

        return back()->with('success', "{$alternative->name} {$statusText}.");
    }

    public function toggleOfficialPartner(Alternative $alternative): RedirectResponse
    {
        $alternative->update(['is_official_partner' => !$alternative->is_official_partner]);
        $statusText = $alternative->is_official_partner
            ? 'designated as an Official Showroom Partner'
            : 'removed from Official Showroom Partners';

        return back()->with('success', "{$alternative->name} {$statusText}.");
    }

    public function destroy(Alternative $alternative): RedirectResponse
    {
        $name = $alternative->name;
        $alternative->delete();

        return redirect()
            ->route('dss.alternatives.index')
            ->with('success', "Partner {$name} removed.");
    }

    public function resetBaseline(): RedirectResponse
    {
        DssBaselineSeeder::resetAllToBaseline();

        return redirect()
            ->route('dss.alternatives.index')
            ->with('success', 'All criteria and 15 insurance alternatives restored to the OJK/IKNB baseline dataset.');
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
