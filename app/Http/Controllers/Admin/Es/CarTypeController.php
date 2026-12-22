<?php

namespace App\Http\Controllers\Admin\Es;

use App\Http\Controllers\Controller;
use App\Models\CarType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CarTypeController extends Controller
{
    public function index(): View
    {
        $carTypes = CarType::withCount(['cars', 'availableCars', 'rules', 'consultations'])
            ->orderByRaw('LENGTH(code), code')
            ->get();

        return view('admin.es.car-types.index', compact('carTypes'));
    }

    public function create(): View
    {
        $suggestedCode = $this->generateNextCode();

        return view('admin.es.car-types.form', [
            'carType' => null,
            'suggestedCode' => $suggestedCode,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:car_types,code'],
            'name' => ['required', 'string', 'max:120'],
            'characteristics' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'badge_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['badge_color'] = $validated['badge_color'] ?: '#e23644';

        CarType::create($validated);

        return redirect()
            ->route('admin.es.car-types.index')
            ->with('success', "Segmen mobil {$validated['code']} ({$validated['name']}) berhasil ditambahkan.");
    }

    public function edit(CarType $carType): View
    {
        return view('admin.es.car-types.form', [
            'carType' => $carType,
            'suggestedCode' => $carType->code,
        ]);
    }

    public function update(Request $request, CarType $carType): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', Rule::unique('car_types', 'code')->ignore($carType->id)],
            'name' => ['required', 'string', 'max:120'],
            'characteristics' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'badge_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['slug'] = $this->uniqueSlug($validated['name'], $carType->id);
        $validated['badge_color'] = $validated['badge_color'] ?: '#e23644';

        $carType->update($validated);

        return redirect()
            ->route('admin.es.car-types.index')
            ->with('success', "Segmen mobil {$carType->code} ({$carType->name}) berhasil diperbarui.");
    }

    public function destroy(CarType $carType): RedirectResponse
    {
        $rulesCount = $carType->rules()->count();
        if ($rulesCount > 0) {
            return back()->with('error', "Segmen {$carType->name} masih digunakan pada {$rulesCount} aturan CF. Hapus atau pindahkan aturan tersebut terlebih dahulu.");
        }

        // Lepaskan relasi unit mobil secara aman jika ada unit yang memakai segmen ini
        $carType->cars()->update(['car_type_id' => null]);
        $name = $carType->name;
        $carType->delete();

        return redirect()
            ->route('admin.es.car-types.index')
            ->with('success', "Segmen mobil {$name} berhasil dihapus.");
    }

    private function generateNextCode(): string
    {
        $num = CarType::count() + 1;
        do {
            $code = 'T' . str_pad((string) $num, 2, '0', STR_PAD_LEFT);
            $num++;
        } while (CarType::where('code', $code)->exists());

        return $code;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'segmen-mobil';
        $slug = $base;
        $counter = 2;

        while (CarType::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
