<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fact extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'category',
        'label',
        'description',
        'step_number',
        'input_type',
        'sort_order',
    ];

    protected $casts = [
        'step_number' => 'integer',
        'sort_order' => 'integer',
    ];

    private const ENGLISH_FACTS = [
        'F01' => [
            'category' => 'Budget',
            'label' => 'Up to IDR 150,000,000',
            'description' => 'Entry-level budget up to IDR 150M focused on practical daily mobility and low ownership cost.',
        ],
        'F02' => [
            'category' => 'Budget',
            'label' => 'IDR 150,000,000 – IDR 300,000,000',
            'description' => 'Mid-range budget balancing modern safety features, cabin space, and everyday comfort.',
        ],
        'F03' => [
            'category' => 'Budget',
            'label' => 'Above IDR 300,000,000',
            'description' => 'Executive & luxury budget prioritizing flagship comfort, advanced technology, and performance.',
        ],
        'F04' => [
            'category' => 'Passengers',
            'label' => 'Up to 4 passengers',
            'description' => 'Ideal for solo driving, couples, or small families needing up to four seats.',
        ],
        'F05' => [
            'category' => 'Passengers',
            'label' => '5 – 7 passengers',
            'description' => 'Spacious multi-row seating required for larger families or group travel.',
        ],
        'F06' => [
            'category' => 'Usage',
            'label' => 'Daily city commuting',
            'description' => 'Work commutes, errands, and routine driving across busy metropolitan streets.',
        ],
        'F07' => [
            'category' => 'Usage',
            'label' => 'Family & long-distance travel',
            'description' => 'Out-of-town road trips and family holidays where ride comfort and luggage space come first.',
        ],
        'F08' => [
            'category' => 'Usage',
            'label' => 'Rough roads & all-terrain',
            'description' => 'Uneven roads, steep inclines, project sites, or light off-road routes.',
        ],
        'F09' => [
            'category' => 'Usage',
            'label' => 'Business & cargo transport',
            'description' => 'Commercial deliveries, equipment hauling, and high-payload business operations.',
        ],
        'F10' => [
            'category' => 'Priority',
            'label' => 'Fuel efficiency',
            'description' => 'Prioritizes low fuel consumption to keep routine running costs minimal.',
        ],
    ];

    public function getDisplayCategoryAttribute(): string
    {
        $code = strtoupper((string) $this->code);
        return self::ENGLISH_FACTS[$code]['category'] ?? (string) $this->category;
    }

    public function getDisplayLabelAttribute(): string
    {
        $code = strtoupper((string) $this->code);
        return self::ENGLISH_FACTS[$code]['label'] ?? (string) $this->label;
    }

    public function getDisplayDescriptionAttribute(): string
    {
        $code = strtoupper((string) $this->code);
        return self::ENGLISH_FACTS[$code]['description'] ?? (string) $this->description;
    }

    public function rules(): BelongsToMany
    {
        return $this->belongsToMany(Rule::class, 'rule_facts');
    }
}
