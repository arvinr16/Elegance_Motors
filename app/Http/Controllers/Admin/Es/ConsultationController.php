<?php

namespace App\Http\Controllers\Admin\Es;

use App\Http\Controllers\Controller;
use App\Models\CarType;
use App\Models\Consultation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $carTypeId = $request->query('car_type');

        $consultations = Consultation::with(['topCarType', 'answers.fact'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('session_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->when($carTypeId, fn ($q) => $q->where('top_car_type_id', $carTypeId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $carTypes = CarType::orderBy('code')->get();

        return view('admin.es.consultations.index', compact(
            'consultations',
            'carTypes',
            'search',
            'carTypeId'
        ));
    }

    public function show(Consultation $consultation): View
    {
        $consultation->load(['topCarType', 'answers.fact']);
        $results = $consultation->results_json ?? [];

        return view('admin.es.consultations.show', [
            'consultation' => $consultation,
            'primary' => $results['primary'] ?? null,
            'alternatives' => $results['alternatives'] ?? [],
            'allHypotheses' => $results['all_hypotheses'] ?? [],
            'ruleEvaluations' => $results['rule_evaluations'] ?? [],
        ]);
    }

    public function destroy(Consultation $consultation): RedirectResponse
    {
        $code = $consultation->session_code;
        $consultation->delete();

        return redirect()
            ->route('admin.es.consultations.index')
            ->with('success', "Riwayat konsultasi {$code} berhasil dihapus.");
    }
}
