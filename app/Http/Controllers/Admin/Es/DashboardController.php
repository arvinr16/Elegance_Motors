<?php

namespace App\Http\Controllers\Admin\Es;

use App\Http\Controllers\Controller;
use App\Models\CarType;
use App\Models\Consultation;
use App\Models\Fact;
use App\Models\Rule;
use Database\Seeders\KnowledgeBaseSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCarTypes = CarType::count();
        $totalFacts = Fact::count();

        $ruleStats = Rule::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count')
            ->first();
        $totalRules = (int) ($ruleStats->total ?? 0);
        $activeRules = (int) ($ruleStats->active_count ?? 0);

        $totalConsultations = Consultation::count();

        $carTypes = CarType::withCount(['cars', 'availableCars', 'rules', 'consultations'])
            ->orderBy('code')
            ->get();

        $factsByStep = Fact::query()
            ->selectRaw('step_number, COUNT(*) as total')
            ->groupBy('step_number')
            ->pluck('total', 'step_number')
            ->all();

        $recentConsultations = Consultation::with('topCarType')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.es.dashboard', compact(
            'totalCarTypes',
            'totalFacts',
            'totalRules',
            'activeRules',
            'totalConsultations',
            'carTypes',
            'factsByStep',
            'recentConsultations'
        ));
    }

    /**
     * Pulihkan basis pengetahuan standar (5 segmen mobil, 10 fakta, 32 aturan) tanpa menghapus unit mobil atau riwayat.
     */
    public function resetBaseline(): RedirectResponse
    {
        (new KnowledgeBaseSeeder())->run();

        return redirect()
            ->route('admin.es.dashboard')
            ->with('success', 'Basis pengetahuan standar Sistem Pakar (5 segmen, 10 fakta, 32 aturan) berhasil dipulihkan.');
    }
}
