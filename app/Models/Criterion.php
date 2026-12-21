<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    use HasFactory;

    protected $table = 'dss_criteria';

    protected $fillable = [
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
        'weight' => 'float',
        'sort_order' => 'integer',
    ];

    private const ENGLISH_DEFAULTS = [
        'C1' => [
            'name' => 'Claim Processing Speed',
            'description' => 'Turnaround speed from initial claim filing to workshop repair authorization (converted to a 1–5 benefit scale where faster turnaround earns a higher score).',
            'labels' => [
                5 => '1–3 Business Days',
                4 => '4–7 Business Days',
                3 => '8–14 Business Days',
                2 => '15–30 Business Days',
                1 => '>30 Business Days',
            ],
        ],
        'C2' => [
            'name' => 'Claim Approval Rate',
            'description' => 'Percentage of valid policyholder claims approved transparently without administrative friction.',
            'labels' => [
                5 => '91–100%',
                4 => '81–90%',
                3 => '71–80%',
                2 => '60–70%',
                1 => '<60%',
            ],
        ],
        'C3' => [
            'name' => 'Partnership Commission Rate',
            'description' => 'B2B commercial commission percentage earned by the dealership per issued motor policy (internal management metric).',
            'labels' => [
                5 => '>20%',
                4 => '16–20%',
                3 => '11–15%',
                2 => '5–10%',
                1 => '<5%',
            ],
        ],
        'C4' => [
            'name' => 'Authorized Workshop Network',
            'description' => 'Total number of authorized OEM and standardized partner body shops nationwide supporting after-sales repairs.',
            'labels' => [
                5 => '>1,000 Workshops',
                4 => '501–1,000 Workshops',
                3 => '201–500 Workshops',
                2 => '50–200 Workshops',
                1 => '<50 Workshops',
            ],
        ],
    ];

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'criterion_id');
    }

    public function getDisplayNameAttribute(): string
    {
        $code = strtoupper((string) $this->code);
        $raw = (string) $this->name;
        if (isset(self::ENGLISH_DEFAULTS[$code]) && preg_match('/klaim|komisi|jaringan|kecepatan|tingkat|besaran|luas/i', $raw)) {
            return self::ENGLISH_DEFAULTS[$code]['name'];
        }

        return $raw;
    }

    public function getDisplayDescriptionAttribute(): string
    {
        $code = strtoupper((string) $this->code);
        $raw = (string) $this->description;
        if (isset(self::ENGLISH_DEFAULTS[$code]) && preg_match('/klaim|bengkel|showroom|persentase|kecepatan|jumlah/i', $raw)) {
            return self::ENGLISH_DEFAULTS[$code]['description'];
        }

        return $raw;
    }

    public function getScoreLabelsAttribute(): array
    {
        $code = strtoupper((string) $this->code);
        $fallback = self::ENGLISH_DEFAULTS[$code]['labels'] ?? null;

        $rawLabels = [
            5 => $this->score_5_label,
            4 => $this->score_4_label ?: 'Good (Score 4)',
            3 => $this->score_3_label ?: 'Fair (Score 3)',
            2 => $this->score_2_label ?: 'Low (Score 2)',
            1 => $this->score_1_label,
        ];

        if ($fallback) {
            foreach ($rawLabels as $score => $text) {
                if (preg_match('/hari kerja|unit|baik|cukup|kurang/i', (string) $text)) {
                    $rawLabels[$score] = $fallback[$score];
                }
            }
        }

        return $rawLabels;
    }

    public function getWeightPercentAttribute(): float
    {
        return round($this->weight * 100, 2);
    }
}
