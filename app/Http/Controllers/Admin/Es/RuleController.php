<?php

namespace App\Http\Controllers\Admin\Es;

use App\Http\Controllers\Controller;
use App\Models\CarType;
use App\Models\Fact;
use App\Models\Rule as EsRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RuleController extends Controller
{
    public function index(Request $request): View
    {
        $carTypeId = $request->query('car_type');
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $rules = EsRule::with(['carType', 'facts'])
            ->when($carTypeId, fn ($q) => $q->where('car_type_id', $carTypeId))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByRaw('LENGTH(code), code')
            ->get();

        $carTypes = CarType::orderBy('code')->get();

        return view('admin.es.rules.index', compact(
            'rules',
            'carTypes',
            'carTypeId',
            'status',
            'search'
        ));
    }

    public function create(): View
    {
        $carTypes = CarType::orderBy('code')->get();
        $factsByStep = Fact::orderBy('step_number')->orderBy('sort_order')->get()->groupBy('step_number');

        return view('admin.es.rules.form', [
            'rule' => null,
            'suggestedCode' => $this->generateNextCode(),
            'carTypes' => $carTypes,
            'factsByStep' => $factsByStep,
            'selectedFactIds' => [],
            'stepLabels' => FactController::STEP_LABELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:15', 'unique:rules,code'],
            'car_type_id' => ['required', 'exists:car_types,id'],
            'cf_pakar' => ['required', 'numeric', 'min:0.1', 'max:1.0'],
            'fact_ids' => ['required', 'array', 'min:1'],
            'fact_ids.*' => ['integer', 'exists:facts,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'fact_ids.required' => 'Pilih minimal satu fakta premis (IF) untuk aturan ini.',
            'fact_ids.min' => 'Pilih minimal satu fakta premis (IF) untuk aturan ini.',
        ]);

        $code = strtoupper(trim($validated['code']));
        $carType = CarType::findOrFail($validated['car_type_id']);
        $facts = Fact::whereIn('id', $validated['fact_ids'])->orderBy('step_number')->orderBy('sort_order')->get();
        $description = trim((string) ($validated['description'] ?? ''));

        if ($description === '') {
            $description = $this->buildRuleDescription($facts, $carType);
        }

        DB::transaction(function () use ($code, $validated, $description, $request) {
            $rule = EsRule::create([
                'code' => $code,
                'car_type_id' => $validated['car_type_id'],
                'cf_pakar' => round((float) $validated['cf_pakar'], 2),
                'description' => $description,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $rule->facts()->sync($validated['fact_ids']);
        });

        return redirect()
            ->route('admin.es.rules.index')
            ->with('success', "Aturan {$code} berhasil ditambahkan ke basis pengetahuan Certainty Factor.");
    }

    public function edit(EsRule $rule): View
    {
        $rule->load('facts');
        $carTypes = CarType::orderBy('code')->get();
        $factsByStep = Fact::orderBy('step_number')->orderBy('sort_order')->get()->groupBy('step_number');

        return view('admin.es.rules.form', [
            'rule' => $rule,
            'suggestedCode' => $rule->code,
            'carTypes' => $carTypes,
            'factsByStep' => $factsByStep,
            'selectedFactIds' => $rule->facts->pluck('id')->all(),
            'stepLabels' => FactController::STEP_LABELS,
        ]);
    }

    public function update(Request $request, EsRule $rule): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:15', Rule::unique('rules', 'code')->ignore($rule->id)],
            'car_type_id' => ['required', 'exists:car_types,id'],
            'cf_pakar' => ['required', 'numeric', 'min:0.1', 'max:1.0'],
            'fact_ids' => ['required', 'array', 'min:1'],
            'fact_ids.*' => ['integer', 'exists:facts,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'fact_ids.required' => 'Pilih minimal satu fakta premis (IF) untuk aturan ini.',
            'fact_ids.min' => 'Pilih minimal satu fakta premis (IF) untuk aturan ini.',
        ]);

        $code = strtoupper(trim($validated['code']));
        $carType = CarType::findOrFail($validated['car_type_id']);
        $facts = Fact::whereIn('id', $validated['fact_ids'])->orderBy('step_number')->orderBy('sort_order')->get();
        $description = trim((string) ($validated['description'] ?? ''));

        if ($description === '') {
            $description = $this->buildRuleDescription($facts, $carType);
        }

        DB::transaction(function () use ($rule, $code, $validated, $description, $request) {
            $rule->update([
                'code' => $code,
                'car_type_id' => $validated['car_type_id'],
                'cf_pakar' => round((float) $validated['cf_pakar'], 2),
                'description' => $description,
                'is_active' => $request->boolean('is_active'),
            ]);

            $rule->facts()->sync($validated['fact_ids']);
        });

        return redirect()
            ->route('admin.es.rules.index')
            ->with('success', "Aturan {$code} berhasil diperbarui.");
    }

    public function toggleActive(EsRule $rule): RedirectResponse
    {
        $rule->update(['is_active' => !$rule->is_active]);
        $statusText = $rule->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        return back()->with('success', "Aturan {$rule->code} berhasil {$statusText}.");
    }

    public function destroy(EsRule $rule): RedirectResponse
    {
        $code = $rule->code;
        $rule->facts()->detach();
        $rule->delete();

        return redirect()
            ->route('admin.es.rules.index')
            ->with('success', "Aturan {$code} berhasil dihapus.");
    }

    private function generateNextCode(): string
    {
        $num = EsRule::count() + 1;
        do {
            $code = 'R' . $num;
            $num++;
        } while (EsRule::where('code', $code)->exists());

        return $code;
    }

    private function buildRuleDescription($facts, CarType $carType): string
    {
        $premises = $facts->map(fn (Fact $f) => "{$f->category}: {$f->label}")->implode(' AND ');

        return "IF {$premises} THEN {$carType->name}";
    }
}
