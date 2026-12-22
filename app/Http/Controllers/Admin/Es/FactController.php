<?php

namespace App\Http\Controllers\Admin\Es;

use App\Http\Controllers\Controller;
use App\Models\Fact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FactController extends Controller
{
    public const STEP_LABELS = [
        1 => 'Langkah 1 — Rentang Budget',
        2 => 'Langkah 2 — Kapasitas Penumpang',
        3 => 'Langkah 3 — Tujuan Penggunaan',
        4 => 'Langkah 4 — Prioritas Tambahan',
    ];

    public function index(Request $request): View
    {
        $stepFilter = $request->query('step');
        $search = trim((string) $request->query('q', ''));

        $facts = Fact::withCount('rules')
            ->when($stepFilter && in_array((int) $stepFilter, [1, 2, 3, 4], true), fn ($q) => $q->where('step_number', (int) $stepFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('label', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->orderBy('step_number')
            ->orderBy('sort_order')
            ->orderBy('code')
            ->get();

        return view('admin.es.facts.index', [
            'facts' => $facts,
            'stepLabels' => self::STEP_LABELS,
            'stepFilter' => $stepFilter,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.es.facts.form', [
            'fact' => null,
            'suggestedCode' => $this->generateNextCode(),
            'suggestedOrder' => (int) (Fact::max('sort_order') ?? 0) + 1,
            'stepLabels' => self::STEP_LABELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:facts,code'],
            'category' => ['required', 'string', 'max:60'],
            'label' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'step_number' => ['required', 'integer', 'in:1,2,3,4'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['input_type'] = in_array((int) $validated['step_number'], [1, 2], true) ? 'single' : 'multi';

        Fact::create($validated);

        return redirect()
            ->route('admin.es.facts.index')
            ->with('success', "Fakta {$validated['code']} ({$validated['label']}) berhasil ditambahkan ke wizard konsultasi.");
    }

    public function edit(Fact $fact): View
    {
        return view('admin.es.facts.form', [
            'fact' => $fact,
            'suggestedCode' => $fact->code,
            'suggestedOrder' => $fact->sort_order,
            'stepLabels' => self::STEP_LABELS,
        ]);
    }

    public function update(Request $request, Fact $fact): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', Rule::unique('facts', 'code')->ignore($fact->id)],
            'category' => ['required', 'string', 'max:60'],
            'label' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'step_number' => ['required', 'integer', 'in:1,2,3,4'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['input_type'] = in_array((int) $validated['step_number'], [1, 2], true) ? 'single' : 'multi';

        $fact->update($validated);

        return redirect()
            ->route('admin.es.facts.index')
            ->with('success', "Fakta {$fact->code} ({$fact->label}) berhasil diperbarui.");
    }

    public function destroy(Fact $fact): RedirectResponse
    {
        $rulesCount = $fact->rules()->count();
        if ($rulesCount > 0) {
            return back()->with('error', "Fakta {$fact->code} masih terhubung pada {$rulesCount} aturan CF. Edit atau hapus aturan tersebut terlebih dahulu.");
        }

        $code = $fact->code;
        $fact->delete();

        return redirect()
            ->route('admin.es.facts.index')
            ->with('success', "Fakta {$code} berhasil dihapus.");
    }

    private function generateNextCode(): string
    {
        $num = Fact::count() + 1;
        do {
            $code = 'F' . str_pad((string) $num, 2, '0', STR_PAD_LEFT);
            $num++;
        } while (Fact::where('code', $code)->exists());

        return $code;
    }
}
