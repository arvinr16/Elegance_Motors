<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alternative extends Model
{
    use HasFactory;

    protected $table = 'dss_alternatives';

    protected $fillable = [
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
        'ojk_verified' => 'boolean',
        'is_active' => 'boolean',
        'is_official_partner' => 'boolean',
        'sort_order' => 'integer',
    ];

    private const ENGLISH_DESCRIPTIONS = [
        'A1' => 'Flagship Garda Oto motor protection renowned for rapid digital claim authorization and an extensive nationwide OEM workshop network.',
        'A2' => 'Top-balanced partner combining fast claim turnaround, high approval reliability, broad workshop coverage, and competitive commercial terms.',
        'A3' => 'Consistent, well-rounded performance across after-sales claim handling, partner body shops, and dealership partnership terms.',
        'A4' => 'Strong claim approval reliability and nationwide repair coverage paired with a moderate commercial commission tier.',
        'A5' => 'State-backed general insurer with dependable claim approval rates and wide national workshop reach.',
        'A6' => 'International-standard motor claim service quality with conservative dealership commission rates.',
        'A7' => 'Globally recognized insurer offering high claim approval consistency and reputable authorized body shop partners.',
        'A8' => 'Balanced service quality and commercial terms suited as a secondary partner for upper-midrange vehicles.',
        'A9' => 'Attractive dealership commission paired with mid-tier claim turnaround and workshop coverage.',
        'A10' => 'High commercial commission structure, though slower claim turnaround may impact showroom client satisfaction.',
        'A11' => 'High commission rate offset by more limited partner workshop coverage and longer claim processing times.',
        'A12' => 'Mid-range performance across all evaluation metrics without a standout after-sales advantage.',
        'A13' => 'Digital-first insurer delivering solid claim turnaround speed and reliable approval ratios.',
        'A14' => 'Competitive commercial terms, though claim approval consistency requires closer SLA monitoring.',
        'A15' => 'Maximum commission tier, but carries elevated client reputation risk due to slow claim turnaround and low approval rates.',
    ];

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'alternative_id');
    }

    public function scoreForCriterion(int $criterionId): ?int
    {
        $eval = $this->evaluations->firstWhere('criterion_id', $criterionId);
        return $eval ? (int) $eval->score : null;
    }

    public function getDisplayDescriptionAttribute(): ?string
    {
        $raw = trim((string) $this->short_description);
        $code = strtoupper((string) $this->code);

        if (isset(self::ENGLISH_DESCRIPTIONS[$code]) && ($raw === '' || preg_match('/klaim|bengkel|komisi|layanan|jaringan|performa|risiko/i', $raw))) {
            return self::ENGLISH_DESCRIPTIONS[$code];
        }

        return $raw !== '' ? $raw : null;
    }

    public function getDisplayOjkLicenseAttribute(): ?string
    {
        $raw = trim((string) $this->ojk_license_number);
        if ($raw === '') {
            return null;
        }

        return str_ireplace(
            [
                'Terdaftar & Diawasi OJK (IKNB Asuransi Umum)',
                'Terdaftar & Diawasi OJK — Asuransi Umum',
                'Terdaftar & Diawasi OJK',
            ],
            [
                'Registered & Supervised by OJK (General Insurance)',
                'Registered & Supervised by OJK - General Insurance',
                'Registered & Supervised by OJK',
            ],
            $raw
        );
    }

    public function getDisplayDataSourceAttribute(): string
    {
        $raw = trim((string) $this->data_source);
        return match (mb_strtolower($raw)) {
            'acuan ojk / iknb' => 'OJK / IKNB Baseline',
            'katalog ojk' => 'OJK Directory',
            'import csv ojk' => 'OJK CSV Import',
            'manual owner', '' => 'Manual Entry',
            default => $raw,
        };
    }
}
