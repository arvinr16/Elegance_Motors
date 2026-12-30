<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DecisionLog extends Model
{
    use HasFactory;

    protected $table = 'dss_decision_logs';

    protected $fillable = [
        'period_id',
        'title',
        'notes',
        'weights_snapshot',
        'results_snapshot',
        'top_alternative_code',
        'top_alternative_name',
        'top_preference_score',
    ];

    protected $casts = [
        'period_id' => 'integer',
        'weights_snapshot' => 'array',
        'results_snapshot' => 'array',
        'top_preference_score' => 'float',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(DssPeriod::class, 'period_id');
    }
}
