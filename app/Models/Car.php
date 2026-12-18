<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'name',
        'slug',
        'price',
        'year',
        'image',
        'description',
        'status',
        'transmission',
        'mileage'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'year' => 'integer',
        'mileage' => 'integer'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    // === RELASI BARU: Galeri Foto ===
    public function images()
    {
        return $this->hasMany(CarImage::class)->orderBy('sort_order');
    }

    // Ambil hanya foto utama
    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    // Accessor: URL foto utama (untuk katalog/listing)
    // Prioritas: primaryImage → image (kolom lama) → placeholder
    public function getPrimaryImageUrlAttribute(): string
    {
        if ($this->primaryImage) {
            return $this->primaryImage->image_url;
        }
        return $this->image ? Storage::url($this->image) : 'https://via.placeholder.com/800x500?text=No+Image';
    }

    // Accessor: Apakah mobil punya galeri foto?
    public function getHasGalleryAttribute(): bool
    {
        return $this->images->count() > 0;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'available' => 'Tersedia',
            'sold' => 'Terjual',
            default => ucfirst($this->status)
        };
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    // Accessor untuk URL gambar lama (backward compatible)
    public function getImageUrlAttribute(): string
    {
        return $this->image ? Storage::url($this->image) : 'https://via.placeholder.com/400x300?text=No+Image';
    }
}