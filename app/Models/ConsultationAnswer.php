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

    public function getDisplayCfLabelAttribute(): string
    {
        $clean = trim((string) preg_replace('/\s*\(CF[^)]*\)/i', '', (string) $this->cf_label));

        return match (mb_strtolower($clean)) {
            'sangat yakin', 'very certain' => 'Very Certain',
            'cukup yakin', 'confident' => 'Confident',
            'kurang yakin', 'somewhat sure' => 'Somewhat Sure',
            'tidak yakin', 'unsure' => 'Unsure',
            default => $clean !== '' ? $clean : 'Confident',
        };
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function fact(): BelongsTo
    {
        return $this->belongsTo(Fact::class);
    }
}
