<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'fact_id',
        'cf_user',
        'cf_label',
    ];

    protected $casts = [
        'cf_user' => 'float',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function fact(): BelongsTo
    {
        return $this->belongsTo(Fact::class);
    }
}
