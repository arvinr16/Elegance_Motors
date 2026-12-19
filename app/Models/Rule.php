<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Rule extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'car_type_id',
        'cf_pakar',
        'description',
        'is_active',
    ];

    protected $casts = [
        'cf_pakar' => 'float',
        'is_active' => 'boolean',
    ];

    public function carType(): BelongsTo
    {
        return $this->belongsTo(CarType::class);
    }

    public function facts(): BelongsToMany
    {
        return $this->belongsToMany(Fact::class, 'rule_facts');
    }
}
