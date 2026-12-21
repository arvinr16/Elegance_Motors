<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'slug',
        'characteristics',
        'description',
        'badge_color',
        'icon',
    ];

    private const ENGLISH_CATALOG = [
        'T01' => [
            'name' => 'City Car (Hatchback)',
            'characteristics' => 'Compact, fuel-efficient, 4–5 passengers',
            'description' => 'Nimble urban hatchback built for effortless daily commuting, tight city parking, low fuel consumption, and economical maintenance for up to five passengers.',
        ],
        'T02' => [
            'name' => 'Family MPV',
            'characteristics' => '7 passengers, spacious cabin, long-distance comfort',
            'description' => 'Versatile Multi-Purpose Vehicle offering generous three-row seating for 5 to 7 passengers, supple ride quality, and flexible cargo space for family journeys.',
        ],
        'T03' => [
            'name' => 'SUV',
            'characteristics' => 'Commanding stance, high ground clearance, all-terrain',
            'description' => 'Robust Sport Utility Vehicle engineered with high ground clearance, strong chassis rigidity, and confident torque for highways, steep grades, and rough terrain.',
        ],
        'T04' => [
            'name' => 'Executive Sedan',
            'characteristics' => 'Refined aerodynamics, quiet cabin, executive comfort',
            'description' => 'Sleek, composed sedan delivering poised handling, whisper-quiet cabin acoustics, and understated prestige for executive travel and urban driving.',
        ],
        'T05' => [
            'name' => 'Commercial Pickup',
            'characteristics' => 'High payload capacity, durable utility powertrain',
            'description' => 'Purpose-built commercial vehicle featuring a wide cargo bed, dependable high-torque engine, and low operating costs for business logistics and distribution.',
        ],
    ];

    public function getDisplayNameAttribute(): string
    {
        $code = strtoupper((string) $this->code);
        if (isset(self::ENGLISH_CATALOG[$code])) {
            return self::ENGLISH_CATALOG[$code]['name'];
        }

        return (string) $this->name;
    }

    public function getDisplayCharacteristicsAttribute(): string
    {
        $code = strtoupper((string) $this->code);
        if (isset(self::ENGLISH_CATALOG[$code])) {
            return self::ENGLISH_CATALOG[$code]['characteristics'];
        }

        return (string) $this->characteristics;
    }

    public function getDisplayDescriptionAttribute(): string
    {
        $code = strtoupper((string) $this->code);
        if (isset(self::ENGLISH_CATALOG[$code])) {
            return self::ENGLISH_CATALOG[$code]['description'];
        }

        return (string) $this->description;
    }

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }

    public function availableCars(): HasMany
    {
        return $this->hasMany(Car::class)->where('status', 'available');
    }

    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'top_car_type_id');
    }
}
