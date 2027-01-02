<?php

namespace App\Http\Controllers\Dss;

use App\Http\Controllers\Controller;
use App\Models\DssPeriod;
use App\Services\TopsisService;
use Database\Seeders\DssBaselineSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeriodController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'year' => ['required', 'integer', 'min:2020', 'max:2050'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'status' => ['required', 'in:active,inactive'],
            'recipe_source' => ['required', 'in:clone,baseline,empty'],
            'source_period_id' => ['nullable', 'integer', 'exists:dss_periods,id'],
            'notes' => ['nullable', 'string', 'max:1500'],
            'redirect_to' => ['nullable', 'in:dashboard,custom'],
        ]);

        $code = $this->generateUniqueCode(
            (int) $validated['year'],
            isset($validated['month']) ? (int) $validated['month'] : null,
            $validated['name']
        );

        $period = null;

        DB::transaction(function () use ($validated, $code, &$period) {
            $period = DssPeriod::create([
                'name' => trim($validated['name']),
                'code' => $code,
                'year' => (int) $validated['year'],
                'month' => isset($validated['month']) && $validated['month'] !== '' ? (int) $validated['month'] : null,
                'status' => 'inactive',
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($validated['recipe_source'] === 'clone') {
                $source = !empty($validated['source_period_id'])
                    ? DssPeriod::find((int) $validated['source_period_id'])
                    : (DssPeriod::getActive() ?? DssPeriod::where('id', '!=', $period->id)->ordered()->first());

                if ($source) {
                    $period->cloneRecipeFrom($source);
                } else {
                    DssBaselineSeeder::seedBaseline($period);
                }
            } elseif ($validated['recipe_source'] === 'baseline') {
                DssBaselineSeeder::seedBaseline($period);
            } else {
                // Mode kustom penuh dari awal: sediakan 4 kriteria awal siap ubah, daftar asuransi kosong
                DssBaselineSeeder::seedBaselineCriteriaOnly($period);
            }

            if ($validated['status'] === 'active') {
                $period->activate();
            }
        });

        session(['dss_selected_period_id' => $period->id]);
        TopsisService::clearPublicPartnersCache();

        $recipeLabel = match ($validated['recipe_source']) {
            'clone' => 'dengan salinan racikan periode sebelumnya',
            'baseline' => 'dengan racikan acuan standar OJK',
            default => 'dengan racikan kosong siap kustom penuh',
        };

        $redirectTarget = $validated['redirect_to'] ?? 'custom';
        if ($validated['recipe_source'] === 'empty') {
            return redirect()
                ->route('dss.master.index', ['period' => $period->id])
                ->with('success', "Periode SPK \"{$period->name}\" berhasil dibuat {$recipeLabel}. Silakan pilih perusahaan dari Master Asuransi untuk langsung dimasukkan ke periode ini.");
        }

        if ($redirectTarget === 'dashboard') {
            return redirect()
                ->route('dss.dashboard', ['period' => $period->id])
                ->with('success', "Periode SPK \"{$period->name}\" berhasil dibuat {$recipeLabel}.");
        }

        return redirect()
            ->route('dss.custom', ['period' => $period->id, 'tab' => 'topsis'])
            ->with('success', "Periode SPK \"{$period->name}\" berhasil dibuat {$recipeLabel}. Silakan sesuaikan racikan asuransinya.");
    }

    public function update(Request $request, DssPeriod $period): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'year' => ['required', 'integer', 'min:2020', 'max:2050'],
            'month' => ['nullable', 'integer', 'min:1', 'max:12'],
            'status' => ['required', 'in:active,inactive'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);

        $period->update([
            'name' => trim($validated['name']),
            'year' => (int) $validated['year'],
            'month' => isset($validated['month']) && $validated['month'] !== '' ? (int) $validated['month'] : null,
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($validated['status'] === 'active') {
            $period->activate();
        } else {
            $period->deactivate();
        }

        session(['dss_selected_period_id' => $period->id]);

        return back()->with('success', "Periode \"{$period->name}\" berhasil diperbarui (Status: {$period->status_label}).");
    }

    public function toggleStatus(DssPeriod $period): RedirectResponse
    {
        if ($period->isActive()) {
            $period->deactivate();
            return back()->with('success', "Periode \"{$period->name}\" diubah menjadi Tidak Aktif.");
        }

        $period->activate();
        session(['dss_selected_period_id' => $period->id]);

        return back()->with('success', "Periode \"{$period->name}\" kini berstatus Aktif dan langsung tersinkronisasi ke Web Profile publik.");
    }

    public function clone(DssPeriod $period): RedirectResponse
    {
        $cloneName = 'Salinan ' . $period->name;
        $code = $this->generateUniqueCode($period->year, $period->month, $cloneName);

        $newPeriod = DssPeriod::create([
            'name' => $cloneName,
            'code' => $code,
            'year' => $period->year,
            'month' => $period->month,
            'status' => 'inactive',
            'notes' => $period->notes,
        ]);

        $newPeriod->cloneRecipeFrom($period);
        session(['dss_selected_period_id' => $newPeriod->id]);

        return redirect()
            ->route('dss.custom', ['period' => $newPeriod->id, 'tab' => 'criteria'])
            ->with('success', "Racikan periode \"{$period->name}\" berhasil diduplikasi ke \"{$newPeriod->name}\" (Status: Tidak Aktif).");
    }

    public function destroy(DssPeriod $period): RedirectResponse
    {
        if ($period->isActive()) {
            return back()->with('error', "Periode \"{$period->name}\" sedang berstatus Aktif. Ubah statusnya menjadi Tidak Aktif atau aktifkan periode lain terlebih dahulu sebelum menghapus.");
        }

        if (DssPeriod::count() <= 1) {
            return back()->with('error', 'Minimal harus terdapat 1 periode SPK di dalam sistem.');
        }

        $deletedName = $period->name;
        $deletedId = $period->id;
        $period->delete();
        TopsisService::clearPublicPartnersCache();

        $nextPeriod = DssPeriod::getActive() ?? DssPeriod::ordered()->first();
        if ((int) session('dss_selected_period_id') === $deletedId && $nextPeriod) {
            session(['dss_selected_period_id' => $nextPeriod->id]);
        }

        return redirect()
            ->route('dss.dashboard', $nextPeriod ? ['period' => $nextPeriod->id] : [])
            ->with('success', "Periode SPK \"{$deletedName}\" beserta racikannya berhasil dihapus.");
    }

    private function generateUniqueCode(int $year, ?int $month, string $name): string
    {
        $base = $month
            ? sprintf('%04d-%02d', $year, $month)
            : Str::slug($name);

        if ($base === '') {
            $base = 'periode-' . $year;
        }

        $code = substr($base, 0, 32);
        $counter = 2;
        while (DssPeriod::where('code', $code)->exists()) {
            $suffix = '-' . $counter++;
            $code = substr($base, 0, 38 - strlen($suffix)) . $suffix;
        }

        return $code;
    }
}
