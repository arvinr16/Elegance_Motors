<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DecisionLog extends Model
{
    use HasFactory;

    protected $table = 'dss_decision_logs';

    protected $fillable = [
        'title',
        'notes',
        'weights_snapshot',
        'results_snapshot',
        'top_alternative_code',
        'top_alternative_name',
        'top_preference_score',
    ];

    protected $casts = [
        'weights_snapshot' => 'array',
        'results_snapshot' => 'array',
        'top_preference_score' => 'float',
    ];
}
