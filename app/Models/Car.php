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
            'available' => 'Tersedia',
            'sold' => 'Terjual',
            default => ucfirst((string) $this->status),
        };
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->price_formatted;
    }

    public function getComputedShortSpecsAttribute(): string
    {
        if (!empty($this->short_specs)) {
            return $this->short_specs;
        }

        $parts = array_filter([
            $this->engine_capacity,
            $this->transmission,
            $this->fuel_type,
            $this->seats ? $this->seats . ' Kursi' : null,
            $this->mileage !== null ? number_format($this->mileage, 0, ',', '.') . ' km' : null,
        ]);

        return !empty($parts) ? implode(' • ', $parts) : ($this->year . ' • ' . ($this->transmission ?? 'Standar Showroom'));
    }

    public function getImageUrlAttribute(): string
    {
        return $this->primary_image_url;
    }
}
