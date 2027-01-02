<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternative extends Model
{
    use HasFactory;

    protected $table = 'dss_alternatives';

    protected $fillable = [
        'period_id',
        'ojk_reference_id',
        'code',
        'name',
        'short_description',
        'contact_info',
        'ojk_license_number',
        'ojk_verified',
        'data_source',
        'is_active',
        'is_official_partner',
        'sort_order',
    ];

    protected $casts = [
        'period_id' => 'integer',
        'ojk_reference_id' => 'integer',
        'ojk_verified' => 'boolean',
        'is_active' => 'boolean',
        'is_official_partner' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(DssPeriod::class, 'period_id');
    }

    public function masterReference(): BelongsTo
    {
        return $this->belongsTo(OjkReference::class, 'ojk_reference_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'alternative_id');
    }

    public function scoreForCriterion(int $criterionId): ?int
    {
        $eval = $this->evaluations->firstWhere('criterion_id', $criterionId);
        return $eval ? (int) $eval->score : null;
    }
}
