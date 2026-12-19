<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_code',
        'customer_name',
        'customer_phone',
        'top_car_type_id',
        'top_cf_percentage',
        'results_json',
    ];

    protected $casts = [
        'top_cf_percentage' => 'float',
        'results_json' => 'array',
    ];

    public function topCarType(): BelongsTo
    {
        return $this->belongsTo(CarType::class, 'top_car_type_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ConsultationAnswer::class);
    }
}
