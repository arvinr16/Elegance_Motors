<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\DecisionLog;
use App\Models\DssPeriod;
use App\Services\TopsisService;
use Database\Seeders\DssBaselineSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private readonly TopsisService $topsis) {}

    public function index(Request $request)
    {
        $periods = DssPeriod::query()->ordered()->get();
        if ($periods->isEmpty()) {
            DssBaselineSeeder::ensureDefaultPeriod();
            $periods = DssPeriod::query()->ordered()->get();
        }

        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period') ?: null);
        $activePeriod = DssPeriod::getActive();
        $result = $this->topsis->calculate(null, true, $selectedPeriod);

        $scope = $request->query('scope', 'all');
        $logsQuery = DecisionLog::query()->with('period')->latest();
        if ($scope === 'period' && $selectedPeriod) {
            $logsQuery->where('period_id', $selectedPeriod->id);
        }
        $logs = $logsQuery->paginate(10)->withQueryString();

        return view('dss.reports.index', compact(
            'periods',
            'selectedPeriod',
            'activePeriod',
            'result',
            'logs',
            'scope'
        ));
    }

    public function storeSnapshot(Request $request): RedirectResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period_id') ?: null);
        if (!$selectedPeriod) {
            return back()->withErrors(['snapshot' => 'Periode SPK tidak ditemukan.']);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $result = $this->topsis->calculate(null, true, $selectedPeriod);
        if (!$result['is_valid'] || empty($result['rankings'])) {
            return back()->withErrors(['snapshot' => 'Tidak dapat menyimpan snapshot karena data perhitungan pada periode ini belum valid.']);
        }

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
            'period_id' => $selectedPeriod->id,
            'title' => trim($validated['title']),
            'notes' => $validated['notes'] ?? null,
            'weights_snapshot' => $weightsSnapshot,
            'results_snapshot' => $resultsSnapshot,
            'top_alternative_code' => $top['code'],
            'top_alternative_name' => $top['name'],
            'top_preference_score' => round($top['preference'], 6),
        ]);

        return redirect()
            ->route('dss.reports.index', ['period' => $selectedPeriod->id])
            ->with('success', "Snapshot keputusan periode {$selectedPeriod->name} berhasil diarsipkan ke Riwayat Keputusan Owner.");
    }

    public function showSnapshot(DecisionLog $decisionLog)
    {
        $decisionLog->load('period');
        return view('dss.reports.show', compact('decisionLog'));
    }

    public function destroySnapshot(DecisionLog $decisionLog): RedirectResponse
    {
        $decisionLog->delete();

        return redirect()
            ->route('dss.reports.index')
            ->with('success', 'Arsip snapshot keputusan berhasil dihapus.');
    }

    /**
     * Laporan eksekutif siap cetak A4 untuk periode terpilih.
     */
    public function printReport(Request $request)
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period') ?: null);
        $result = $this->topsis->calculate(null, true, $selectedPeriod);
        $generatedAt = now();

        return view('dss.reports.print', compact('result', 'selectedPeriod', 'generatedAt'));
    }

    /**
     * Export perhitungan TOPSIS lengkap periode terpilih ke CSV (Excel compatible).
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $selectedPeriod = DssPeriod::resolveSelected($request->integer('period') ?: null);
        $result = $this->topsis->calculate(null, true, $selectedPeriod);
        $periodSlug = $selectedPeriod ? Str::slug($selectedPeriod->name, '_') : 'periode';
        $filename = 'SPK_TOPSIS_' . $periodSlug . '_EleganceMotors_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($result) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            $headers = ['Peringkat', 'Kode', 'Nama Perusahaan Asuransi', 'Status Mitra Resmi'];
            foreach ($result['criteria'] as $crit) {
                $headers[] = "{$crit->code} (Skor X)";
            }
            foreach ($result['criteria'] as $crit) {
                $headers[] = "{$crit->code} (Norm R)";
            }
            foreach ($result['criteria'] as $crit) {
                $headers[] = "{$crit->code} (Terbobot Y)";
            }
            $headers = array_merge($headers, ['D+', 'D-', 'Nilai Preferensi (V)', 'Kategori Rekomendasi']);
            fputcsv($handle, $headers);

            foreach ($result['rankings'] as $row) {
                $altId = $row['alternative_id'];
                $line = [
                    $row['rank'],
                    $row['code'],
                    $row['name'],
                    $row['is_official_partner'] ? 'Mitra Resmi' : 'Kandidat',
                ];
                foreach ($result['criteria'] as $crit) {
                    $line[] = $result['matrix_x'][$altId][$crit->id];
                }
                foreach ($result['criteria'] as $crit) {
                    $line[] = number_format($result['matrix_r'][$altId][$crit->id], 4, '.', '');
                }
                foreach ($result['criteria'] as $crit) {
                    $line[] = number_format($result['matrix_y'][$altId][$crit->id], 4, '.', '');
                }
                $line[] = number_format($row['d_plus'], 4, '.', '');
                $line[] = number_format($row['d_minus'], 4, '.', '');
                $line[] = number_format($row['preference'], 4, '.', '');
                $line[] = $row['tier_label'];

                fputcsv($handle, $line);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
