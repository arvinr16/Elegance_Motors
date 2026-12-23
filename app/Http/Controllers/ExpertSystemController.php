<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarType;
use App\Models\Consultation;
use App\Models\ConsultationAnswer;
use App\Models\Fact;
use App\Services\CertaintyFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;

class ExpertSystemController extends Controller
{
    private const SESSION_KEY = 'es_consultation_draft';

    public function __construct(
        private readonly CertaintyFactorService $cfService
    ) {}

    public function landing(): View
    {
        $carTypes = CarType::withCount('availableCars')->orderBy('code')->get();
        $totalCars = Car::where('status', 'available')->count();
        $featuredCar = Car::with(['brand', 'primaryImage'])
            ->where('status', 'available')
            ->latest()
            ->first();

        return view('expert-system.landing', compact(
            'carTypes',
            'totalCars',
            'featuredCar'
        ));
    }

    public function reset(): RedirectResponse
    {
        session()->forget(self::SESSION_KEY);

        return redirect()->route('es.step1');
    }

    /**
     * Unified Instant Wizard (Steps 1-5 in a single zero-lag view)
     */
    public function step1(): View
    {
        return $this->renderWizard(1);
    }

    public function step2(): View
    {
        return $this->renderWizard(2);
    }

    public function step3(): View
    {
        return $this->renderWizard(3);
    }

    public function step4(): View
    {
        return $this->renderWizard(4);
    }

    public function review(): View
    {
        return $this->renderWizard(5);
    }

    private function renderWizard(int $initialStep = 1): View
    {
        $allFacts = Fact::orderBy('step_number')->orderBy('sort_order')->get()->groupBy('step_number');
        $draft = session(self::SESSION_KEY, []);
        $cfOptions = CertaintyFactorService::CF_USER_OPTIONS;

        // Guard initialStep if draft is empty
        if ($initialStep > 1 && empty($draft['step1'])) {
            $initialStep = 1;
        }

        return view('expert-system.wizard', [
            'step1Facts' => $allFacts->get(1, collect()),
            'step2Facts' => $allFacts->get(2, collect()),
            'step3Facts' => $allFacts->get(3, collect()),
            'step4Facts' => $allFacts->get(4, collect()),
            'draft' => $draft,
            'cfOptions' => $cfOptions,
            'initialStep' => $initialStep,
        ]);
    }

    /**
     * Submit wizard konsultasi secara dinamis mengikuti seluruh fakta aktif di database
     */
    public function submitAll(Request $request): RedirectResponse
    {
        $factsByStep = Fact::orderBy('step_number')->orderBy('sort_order')->get()->groupBy('step_number');
        $step1Codes = $factsByStep->get(1, collect())->pluck('code')->all();
        $step2Codes = $factsByStep->get(2, collect())->pluck('code')->all();
        $step3Codes = $factsByStep->get(3, collect())->pluck('code')->all();
        $step4Codes = $factsByStep->get(4, collect())->pluck('code')->all();

        $validated = $request->validate([
            'step1_fact' => ['required', 'string', ValidationRule::in($step1Codes)],
            'step1_cf' => ['required', 'numeric', 'min:0.2', 'max:1.0'],
            'step2_fact' => ['required', 'string', ValidationRule::in($step2Codes)],
            'step2_cf' => ['required', 'numeric', 'min:0.2', 'max:1.0'],
            'step3_facts' => ['required', 'array', 'min:1'],
            'step3_facts.*' => ['string', ValidationRule::in($step3Codes)],
            'step3_cfs' => ['required', 'array'],
            'step3_cfs.*' => ['nullable', 'numeric', 'min:0.2', 'max:1.0'],
            'include_f10' => ['nullable', 'in:yes,no'],
            'step4_fact' => ['nullable', 'string', ValidationRule::in($step4Codes)],
            'step4_cf' => ['nullable', 'numeric', 'min:0.2', 'max:1.0'],
            'step4_facts' => ['nullable', 'array'],
            'step4_facts.*' => ['string', ValidationRule::in($step4Codes)],
            'step4_cfs' => ['nullable', 'array'],
            'step4_cfs.*' => ['nullable', 'numeric', 'min:0.2', 'max:1.0'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
        ], [
            'step1_fact.required' => 'Silakan pilih kisaran budget pembelian mobil Anda.',
            'step2_fact.required' => 'Silakan pilih kapasitas penumpang yang dibutuhkan.',
            'step3_facts.required' => 'Pilih minimal satu tujuan penggunaan mobil.',
            'step3_facts.min' => 'Pilih minimal satu tujuan penggunaan mobil.',
        ]);

        $factMap = [
            $validated['step1_fact'] => (float) $validated['step1_cf'],
            $validated['step2_fact'] => (float) $validated['step2_cf'],
        ];

        foreach ($validated['step3_facts'] as $code) {
            $factMap[$code] = (float) ($validated['step3_cfs'][$code] ?? 0.8);
        }

        // Dukung Step 4 mode multi-fakta (bila Admin menambah fakta baru di Step 4) maupun mode 1 fakta
        if (!empty($validated['step4_facts'])) {
            foreach ($validated['step4_facts'] as $code) {
                $factMap[$code] = (float) ($validated['step4_cfs'][$code] ?? 0.8);
            }
        } elseif (($validated['include_f10'] ?? 'no') === 'yes' && !empty($step4Codes)) {
            $targetCode = $validated['step4_fact'] ?? $step4Codes[0];
            $factMap[$targetCode] = (float) ($validated['step4_cf'] ?? 0.8);
        }

        $consultation = $this->persistConsultation(
            $factMap,
            $validated['customer_name'] ?? null,
            $validated['customer_phone'] ?? null
        );

        session()->forget(self::SESSION_KEY);

        return redirect()->route('es.result', ['sessionCode' => $consultation->session_code]);
    }

    // Handler per-step tetap didukung dengan validasi fakta dinamis dari database
    public function storeStep1(Request $request): RedirectResponse
    {
        $codes = Fact::where('step_number', 1)->pluck('code')->all();
        $validated = $request->validate([
            'fact_code' => ['required', 'string', ValidationRule::in($codes)],
            'cf_user' => ['required', 'numeric', 'min:0.2', 'max:1.0'],
        ]);

        $draft = session(self::SESSION_KEY, []);
        $draft['step1'] = [
            'fact_code' => $validated['fact_code'],
            'cf_user' => number_format((float) $validated['cf_user'], 1, '.', ''),
        ];
        session([self::SESSION_KEY => $draft]);

        return redirect()->route('es.step2');
    }

    public function storeStep2(Request $request): RedirectResponse
    {
        $codes = Fact::where('step_number', 2)->pluck('code')->all();
        $validated = $request->validate([
            'fact_code' => ['required', 'string', ValidationRule::in($codes)],
            'cf_user' => ['required', 'numeric', 'min:0.2', 'max:1.0'],
        ]);

        $draft = session(self::SESSION_KEY, []);
        $draft['step2'] = [
            'fact_code' => $validated['fact_code'],
            'cf_user' => number_format((float) $validated['cf_user'], 1, '.', ''),
        ];
        session([self::SESSION_KEY => $draft]);

        return redirect()->route('es.step3');
    }

    public function storeStep3(Request $request): RedirectResponse
    {
        $codes = Fact::where('step_number', 3)->pluck('code')->all();
        $validated = $request->validate([
            'facts' => ['required', 'array', 'min:1'],
            'facts.*' => ['string', ValidationRule::in($codes)],
            'cf_values' => ['required', 'array'],
            'cf_values.*' => ['nullable', 'numeric', 'min:0.2', 'max:1.0'],
        ]);

        $step3Data = [];
        foreach ($validated['facts'] as $factCode) {
            $cfVal = $validated['cf_values'][$factCode] ?? 0.8;
            $step3Data[$factCode] = number_format((float) $cfVal, 1, '.', '');
        }

        $draft = session(self::SESSION_KEY, []);
        $draft['step3'] = $step3Data;
        session([self::SESSION_KEY => $draft]);

        return redirect()->route('es.step4');
    }

    public function storeStep4(Request $request): RedirectResponse
    {
        $step4Codes = Fact::where('step_number', 4)->pluck('code')->all();
        $validated = $request->validate([
            'include_f10' => ['nullable', 'in:yes,no'],
            'fact_code' => ['nullable', 'string', ValidationRule::in($step4Codes)],
            'cf_user' => ['nullable', 'numeric', 'min:0.2', 'max:1.0'],
        ]);

        $draft = session(self::SESSION_KEY, []);
        if (($validated['include_f10'] ?? 'no') === 'yes' && !empty($step4Codes)) {
            $targetCode = $validated['fact_code'] ?? $step4Codes[0];
            $cfVal = $validated['cf_user'] ?? 0.8;
            $draft['step4'] = [$targetCode => number_format((float) $cfVal, 1, '.', '')];
        } else {
            $draft['step4'] = [];
        }
        session([self::SESSION_KEY => $draft]);

        return redirect()->route('es.review');
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
        ]);

        $draft = session(self::SESSION_KEY, []);
        if (empty($draft['step1']) || empty($draft['step2']) || empty($draft['step3'])) {
            return redirect()->route('es.step1');
        }

        $draft['customer_name'] = $validated['customer_name'] ?? null;
        $draft['customer_phone'] = $validated['customer_phone'] ?? null;
        session([self::SESSION_KEY => $draft]);

        return redirect()->route('es.loading');
    }

    public function loading(): View|RedirectResponse
    {
        $draft = session(self::SESSION_KEY, []);
        if (empty($draft['step1']) || empty($draft['step2']) || empty($draft['step3'])) {
            return redirect()->route('es.step1');
        }

        return view('expert-system.loading');
    }

    public function execute(): RedirectResponse
    {
        $draft = session(self::SESSION_KEY, []);
        if (empty($draft['step1']) || empty($draft['step2']) || empty($draft['step3'])) {
            return redirect()->route('es.step1');
        }

        $factMap = $this->extractFactMap($draft);
        $consultation = $this->persistConsultation(
            $factMap,
            $draft['customer_name'] ?? null,
            $draft['customer_phone'] ?? null
        );

        session()->forget(self::SESSION_KEY);

        return redirect()->route('es.result', ['sessionCode' => $consultation->session_code]);
    }

    public function result(string $sessionCode): View
    {
        $consultation = Consultation::with(['topCarType', 'answers.fact'])
            ->where('session_code', $sessionCode)
            ->firstOrFail();

        $results = $consultation->results_json ?? [];
        $primary = $results['primary'] ?? null;
        $alternatives = $results['alternatives'] ?? [];
        $allHypotheses = $results['all_hypotheses'] ?? [];

        $triggeredTypeIds = collect($allHypotheses)
            ->where('cf_combine', '>', 0)
            ->pluck('car_type_id')
            ->all();

        $carsByType = Car::with(['brand', 'primaryImage', 'carType'])
            ->whereIn('car_type_id', $triggeredTypeIds)
            ->where('status', 'available')
            ->orderBy('price')
            ->get()
            ->groupBy('car_type_id');

        return view('expert-system.result', compact(
            'consultation',
            'primary',
            'alternatives',
            'allHypotheses',
            'carsByType'
        ));
    }

    public function history(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $carTypeSlug = trim((string) $request->query('type', ''));

        $consultations = Consultation::with(['topCarType', 'answers.fact'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('session_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%");
                });
            })
            ->when($carTypeSlug !== '', function ($query) use ($carTypeSlug) {
                $query->whereHas('topCarType', fn ($q) => $q->where('slug', $carTypeSlug));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $carTypes = CarType::orderBy('code')->get();

        return view('expert-system.history', compact(
            'consultations',
            'carTypes',
            'search',
            'carTypeSlug'
        ));
    }

    public function destroyHistory(string $sessionCode): RedirectResponse
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403, 'Hanya Admin yang dapat menghapus riwayat konsultasi.');

        $consultation = Consultation::where('session_code', $sessionCode)->firstOrFail();
        $consultation->delete();

        return redirect()->route('es.history')
            ->with('success', "Riwayat konsultasi {$sessionCode} berhasil dihapus.");
    }

    /**
     * @param  array<string, float>  $factMap
     */
    private function persistConsultation(array $factMap, ?string $customerName, ?string $customerPhone): Consultation
    {
        $calculation = $this->cfService->calculate($factMap);

        return DB::transaction(function () use ($factMap, $calculation, $customerName, $customerPhone) {
            $sessionCode = 'EM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $consultation = Consultation::create([
                'session_code' => $sessionCode,
                'customer_name' => $customerName ?: 'Pelanggan Showroom',
                'customer_phone' => $customerPhone ?: null,
                'top_car_type_id' => $calculation['primary']['car_type_id'] ?? null,
                'top_cf_percentage' => $calculation['primary']['percentage'] ?? 0,
                'results_json' => $calculation,
            ]);

            $factsByCode = Fact::whereIn('code', array_keys($factMap))->get()->keyBy('code');

            foreach ($factMap as $code => $cfValue) {
                if (isset($factsByCode[$code])) {
                    ConsultationAnswer::create([
                        'consultation_id' => $consultation->id,
                        'fact_id' => $factsByCode[$code]->id,
                        'cf_user' => $cfValue,
                        'cf_label' => CertaintyFactorService::labelForCf($cfValue),
                    ]);
                }
            }

            return $consultation;
        });
    }

    /**
     * @param  array<string, mixed>  $draft
     * @return array<string, float>
     */
    private function extractFactMap(array $draft): array
    {
        $map = [];

        if (!empty($draft['step1']['fact_code'])) {
            $map[$draft['step1']['fact_code']] = (float) $draft['step1']['cf_user'];
        }
        if (!empty($draft['step2']['fact_code'])) {
            $map[$draft['step2']['fact_code']] = (float) $draft['step2']['cf_user'];
        }
        if (!empty($draft['step3']) && is_array($draft['step3'])) {
            foreach ($draft['step3'] as $factCode => $cfVal) {
                $map[$factCode] = (float) $cfVal;
            }
        }
        if (!empty($draft['step4']) && is_array($draft['step4'])) {
            foreach ($draft['step4'] as $factCode => $cfVal) {
                $map[$factCode] = (float) $cfVal;
            }
        }

        return $map;
    }
}
