<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OjkReference extends Model
{
    use HasFactory;

    protected $table = 'dss_ojk_references';

    protected $fillable = [
        'brand_name',
        'company_name',
        'ojk_status',
        'ojk_verified',
        'category',
        'website',
        'contact_info',
        'description',
        'suggested_c1',
        'suggested_c2',
        'suggested_c3',
        'suggested_c4',
        'extra_scores',
        'source_note',
    ];

    protected $casts = [
        'ojk_verified' => 'boolean',
        'suggested_c1' => 'integer',
        'suggested_c2' => 'integer',
        'suggested_c3' => 'integer',
        'suggested_c4' => 'integer',
        'extra_scores' => 'array',
    ];

    public function alternatives(): HasMany
    {
        return $this->hasMany(Alternative::class, 'ojk_reference_id');
    }

    /**
     * Ambil skor template default untuk kode kriteria tertentu (C1..C4 atau kriteria kustom).
     */
    public function scoreForCode(string $code): int
    {
        $upper = strtoupper(trim($code));
        $standard = match ($upper) {
            'C1' => $this->suggested_c1,
            'C2' => $this->suggested_c2,
            'C3' => $this->suggested_c3,
            'C4' => $this->suggested_c4,
            default => null,
        };

        if ($standard !== null) {
            return max(1, min(5, (int) $standard));
        }

        $extra = $this->extra_scores ?? [];
        if (isset($extra[$upper])) {
            return max(1, min(5, (int) $extra[$upper]));
        }

        return 3;
    }

    /**
     * Cek apakah template nilai standar utama (C1-C4) sudah lengkap.
     */
    public function hasTemplateScores(): bool
    {
        return $this->suggested_c1 !== null
            && $this->suggested_c2 !== null
            && $this->suggested_c3 !== null
            && $this->suggested_c4 !== null;
    }
}
