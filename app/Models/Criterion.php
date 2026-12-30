<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    use HasFactory;

    protected $table = 'dss_criteria';

    protected $fillable = [
        'period_id',
        'code',
        'name',
        'description',
        'weight',
        'type',
        'score_5_label',
        'score_4_label',
        'score_3_label',
        'score_2_label',
        'score_1_label',
        'sort_order',
    ];

    protected $casts = [
        'period_id' => 'integer',
        'weight' => 'float',
        'sort_order' => 'integer',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(DssPeriod::class, 'period_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'criterion_id');
    }

    public function getScoreLabelsAttribute(): array
    {
        return [
            5 => $this->score_5_label,
            4 => $this->score_4_label ?: 'Baik (Skor 4)',
            3 => $this->score_3_label ?: 'Cukup (Skor 3)',
            2 => $this->score_2_label ?: 'Kurang (Skor 2)',
            1 => $this->score_1_label,
        ];
    }

    public function getWeightPercentAttribute(): float
    {
        return round($this->weight * 100, 2);
    }
}
