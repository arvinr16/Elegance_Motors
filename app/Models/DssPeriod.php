<?php

namespace App\Models;

use App\Services\TopsisService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class DssPeriod extends Model
{
    use HasFactory;

    protected $table = 'dss_periods';

    protected $fillable = [
        'name',
        'code',
        'year',
        'month',
        'status',
        'notes',
    ];

    protected $casts = [
        'year' => 'integer',
        'month' => 'integer',
    ];

    public static function monthOptions(): array
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderByDesc('year')
            ->orderByRaw('COALESCE(month, 0) DESC')
            ->orderByDesc('id');
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(Criterion::class, 'period_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function alternatives(): HasMany
    {
        return $this->hasMany(Alternative::class, 'period_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function decisionLogs(): HasMany
    {
        return $this->hasMany(DecisionLog::class, 'period_id')->latest();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->isActive() ? 'Aktif' : 'Tidak Aktif';
    }

    public function getMonthNameAttribute(): ?string
    {
        return $this->month ? (self::monthOptions()[$this->month] ?? null) : null;
    }

    public static function getActive(): ?self
    {
        return self::query()
            ->where('status', 'active')
            ->ordered()
            ->first();
    }

    /**
     * Resolusi periode yang sedang dipilih admin secara sinkron antar halaman SPK.
     */
    public static function resolveSelected(?int $requestedId = null): ?self
    {
        if ($requestedId) {
            $found = self::find($requestedId);
            if ($found) {
                session(['dss_selected_period_id' => $found->id]);
                return $found;
            }
        }

        $sessionId = session('dss_selected_period_id');
        if ($sessionId) {
            $found = self::find($sessionId);
            if ($found) {
                return $found;
            }
        }

        $active = self::getActive() ?? self::ordered()->first();
        if ($active) {
            session(['dss_selected_period_id' => $active->id]);
        }

        return $active;
    }

    /**
     * Aktifkan periode ini dan otomatis nonaktifkan periode lain agar sinkron ke Web Profile.
     */
    public function activate(): void
    {
        DB::transaction(function () {
            self::query()
                ->where('id', '!=', $this->id)
                ->where('status', 'active')
                ->update(['status' => 'inactive']);

            $this->update(['status' => 'active']);
        });

        TopsisService::clearPublicPartnersCache();
    }

    /**
     * Nonaktifkan periode ini.
     */
    public function deactivate(): void
    {
        $this->update(['status' => 'inactive']);
        TopsisService::clearPublicPartnersCache();
    }

    /**
     * Salin seluruh racikan (kriteria, bobot, alternatif asuransi, skor evaluasi) dari periode sumber.
     */
    public function cloneRecipeFrom(self $source): void
    {
        DB::transaction(function () use ($source) {
            $sourceCriteria = $source->criteria()->get();
            $sourceAlternatives = $source->alternatives()->with('evaluations')->get();

            $criterionMap = [];
            foreach ($sourceCriteria as $crit) {
                $newCrit = Criterion::create([
                    'period_id' => $this->id,
                    'code' => $crit->code,
                    'name' => $crit->name,
                    'description' => $crit->description,
                    'weight' => $crit->weight,
                    'type' => $crit->type,
                    'score_5_label' => $crit->score_5_label,
                    'score_4_label' => $crit->score_4_label,
                    'score_3_label' => $crit->score_3_label,
                    'score_2_label' => $crit->score_2_label,
                    'score_1_label' => $crit->score_1_label,
                    'sort_order' => $crit->sort_order,
                ]);
                $criterionMap[$crit->id] = $newCrit->id;
            }

            foreach ($sourceAlternatives as $alt) {
                $newAlt = Alternative::create([
                    'period_id' => $this->id,
                    'ojk_reference_id' => $alt->ojk_reference_id,
                    'code' => $alt->code,
                    'name' => $alt->name,
                    'short_description' => $alt->short_description,
                    'contact_info' => $alt->contact_info,
                    'ojk_license_number' => $alt->ojk_license_number,
                    'ojk_verified' => $alt->ojk_verified,
                    'data_source' => $alt->data_source,
                    'is_active' => $alt->is_active,
                    'is_official_partner' => $alt->is_official_partner,
                    'sort_order' => $alt->sort_order,
                ]);

                foreach ($alt->evaluations as $eval) {
                    if (isset($criterionMap[$eval->criterion_id])) {
                        Evaluation::create([
                            'alternative_id' => $newAlt->id,
                            'criterion_id' => $criterionMap[$eval->criterion_id],
                            'score' => $eval->score,
                            'notes' => $eval->notes,
                        ]);
                    }
                }
            }
        });
    }
}
