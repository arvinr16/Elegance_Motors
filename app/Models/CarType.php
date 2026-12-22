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
