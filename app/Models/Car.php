<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'car_type_id',
        'name',
        'slug',
        'price',
        'year',
        'image',
        'external_image_url',
        'description',
        'status',
        'transmission',
        'fuel_type',
        'seats',
        'engine_capacity',
        'short_specs',
        'mileage',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'year' => 'integer',
        'seats' => 'integer',
        'mileage' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function carType(): BelongsTo
    {
        return $this->belongsTo(CarType::class);
    }

    public function images()
    {
        return $this->hasMany(CarImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        if ($this->primaryImage) {
            return $this->primaryImage->image_url;
        }
        if ($this->image) {
            return Storage::url($this->image);
        }
        if ($this->external_image_url) {
            return $this->external_image_url;
        }

        return 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80';
    }

    public function getHasGalleryAttribute(): bool
    {
        return $this->images->count() > 0;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'available' => 'Available',
            'sold' => 'Sold',
            default => ucfirst((string) $this->status),
        };
    }

    public function getTransmissionLabelAttribute(): string
    {
        return match (mb_strtolower(trim((string) $this->transmission))) {
            'matic', 'automatic', 'at', 'cvt' => 'Automatic',
            'manual', 'mt' => 'Manual',
            '' => 'N/A',
            default => (string) $this->transmission,
        };
    }

    public function getFuelLabelAttribute(): string
    {
        return match (mb_strtolower(trim((string) $this->fuel_type))) {
            'bensin', 'petrol', 'gasoline' => 'Gasoline',
            'diesel' => 'Diesel',
            'hybrid' => 'Hybrid',
            'listrik (ev)', 'listrik', 'electric', 'electric (ev)', 'ev' => 'Electric (EV)',
            '' => 'Gasoline',
            default => (string) $this->fuel_type,
        };
    }

    public function getDisplayDescriptionAttribute(): string
    {
        $raw = trim((string) $this->description);
        $lowerName = mb_strtolower((string) $this->name);

        $englishDefaults = [
            'fortuner' => 'Commanding ladder-frame SUV engineered with high-torque diesel performance, elevated ground clearance, and refined cabin comfort for both highway cruising and demanding terrain.',
            'civic type r' => 'Track-bred flagship performance hatchback powered by Honda VTEC Turbo engineering, delivering razor-sharp chassis balance and unmistakable motorsport pedigree.',
            'm4 competition' => 'High-performance luxury coupe equipped with a twin-turbocharged inline-six engine, precision M chassis tuning, and a driver-focused cockpit.',
            's-class' => 'Flagship executive luxury sedan combining whisper-quiet acoustic insulation, first-class rear cabin comfort, and effortless powertrain refinement.',
            'alphard' => 'First-class executive MPV featuring hybrid efficiency, lounge-grade captain seats, and serene ride quality tailored for VIP mobility.',
            'veloz' => 'Modern 7-seater family MPV equipped with Toyota Safety Sense active driver assistance, versatile Long Sofa cabin configuration, and dependable fuel economy.',
            'xpander' => 'Refined family MPV renowned for class-leading suspension comfort, quiet cabin acoustics, and generous three-row space for long-distance travel.',
            'l300' => 'Proven commercial flatbed pickup powered by a high-torque Euro 4 common-rail diesel engine with an expansive cargo deck built for heavy-duty business logistics.',
            'carry' => 'Dependable commercial utility pickup offering a 1-ton payload capacity, low daily operating costs, and exceptional maneuverability for growing enterprises.',
        ];

        $indonesianMarkers = ['dengan ', 'untuk ', 'mobil ', 'kendaraan ', 'keluarga', 'mesin ', 'nyaman', 'tangguh', 'usaha', 'kabin '];
        $looksIndonesian = false;
        $rawLower = mb_strtolower($raw);
        foreach ($indonesianMarkers as $marker) {
            if (str_contains($rawLower, $marker)) {
                $looksIndonesian = true;
                break;
            }
        }

        if ($looksIndonesian || $raw === '') {
            foreach ($englishDefaults as $keyword => $enText) {
                if (str_contains($lowerName, $keyword)) {
                    return $enText;
                }
            }
        }

        return $raw;
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'IDR ' . number_format((float) $this->price, 0, ',', '.');
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->price_formatted;
    }

    public function getComputedShortSpecsAttribute(): string
    {
        if (!empty($this->short_specs)) {
            return str_ireplace(
                ['Kursi', 'Penumpang', 'Matic', 'Bensin', 'Konsumsi', 'Irit BBM', 'Suspensi Nyaman', 'Kabin Senyap', 'Bak Flat Deck Luas', 'Daya Angkut Besar', 'Daya Angkut 1 Ton', 'Irit & Tangguh'],
                ['Seats', 'Passengers', 'Automatic', 'Gasoline', 'Fuel Economy', 'Fuel Efficient', 'Comfort Suspension', 'Quiet Cabin', 'Wide Flat Deck', 'Heavy Payload', '1-Ton Payload', 'Efficient & Durable'],
                $this->short_specs
            );
        }

        $parts = array_filter([
            $this->engine_capacity,
            $this->transmission ? $this->transmission_label : null,
            $this->fuel_type ? $this->fuel_label : null,
            $this->seats ? $this->seats . ' Seats' : null,
            $this->mileage !== null ? number_format($this->mileage, 0, ',', '.') . ' km' : null,
        ]);

        return !empty($parts) ? implode(' • ', $parts) : ($this->year . ' • ' . $this->transmission_label);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->primary_image_url;
    }
}
