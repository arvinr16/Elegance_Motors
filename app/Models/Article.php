<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'image',
        'content',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getDisplayTitleAttribute(): string
    {
        $slug = (string) $this->slug;

        if (str_contains($slug, 'tren-kendaraan-hybrid')) {
            return 'Executive Hybrid Mobility in Indonesia: Efficiency Without Compromising Luxury';
        }
        if (str_contains($slug, 'standar-inspeksi-200-titik')) {
            return 'Our 200-Point Inspection Standard & Preventive Care to Preserve Showroom Value';
        }
        if (str_contains($slug, 'panduan-memilih-proteksi-asuransi')) {
            return 'Choosing OJK-Registered Motor Insurance Protection for Complete Peace of Mind';
        }

        return (string) $this->title;
    }

    public function getDisplayContentAttribute(): string
    {
        $slug = (string) $this->slug;

        if (str_contains($slug, 'tren-kendaraan-hybrid')) {
            return "Indonesia's luxury mobility landscape has entered a defining chapter. Discerning executives and collectors no longer evaluate a flagship vehicle solely by displacement; instead, they look for the seamless interplay between electric torque and refined internal combustion within a whisper-quiet cabin.\n\nAcross Jakarta's central business corridors such as Sudirman and SCBD, executive hybrid vehicles deliver an undeniable everyday advantage. Regenerative braking thrives in dense metropolitan traffic, keeping fuel consumption remarkably composed while preserving effortless highway passing power.\n\nEqually compelling is the acoustic serenity inside the cabin. At urban cruising speeds, near-silent electric propulsion turns the rear seat into a calm private study—complemented by precision chassis damping and reference-grade audio systems.\n\nAt Elegance Motors, every hybrid sedan, SUV, and executive MPV is hand-selected to offer an enduring balance of craftsmanship, modern engineering, and long-term ownership value.";
        }

        if (str_contains($slug, 'standar-inspeksi-200-titik')) {
            return "Acquiring a pre-owned or collector-grade vehicle demands complete mechanical transparency. Before any car takes its place on the Elegance Motors showroom floor, it must clear a 200-point technical inspection covering powertrain health, transmission calibration, electrical architecture, chassis integrity, and verified service provenance.\n\nOur master technicians begin with a full onboard diagnostic scan alongside road-load testing. Operating temperatures, oil pressure stability, shift smoothness across automatic and manual gearboxes, and braking balance are measured rigorously to rule out hidden wear.\n\nOnce in your garage, preserving that showroom feel comes down to three consistent habits: fueling according to the manufacturer's compression specification, scheduling synthetic lubricant changes ahead of severe-traffic intervals, and checking tire pressures and alignment every quarter.\n\nAttention to exterior paint protection and leather hydration also plays a decisive role in safeguarding resale value, keeping both finish and cabin ambiance immaculate for years to come.";
        }

        if (str_contains($slug, 'panduan-memilih-proteksi-asuransi')) {
            return "Owning a finely engineered automobile—whether for executive representation, family touring, or business operations—deserves equally dependable financial protection. Selecting a general insurer officially registered and supervised by Indonesia's Financial Services Authority (OJK) is essential for every vehicle owner.\n\nKey indicators of a trustworthy insurer include a strong Risk-Based Capital (RBC) solvency ratio well above regulatory minimums, broad access to authorized manufacturer body shops, and responsive digital claim authorization backed by 24-hour roadside assistance.\n\nFor late-model and high-value vehicles, Comprehensive (All Risk) coverage remains the benchmark, protecting against minor urban scuffs as well as major incidents. Owners in tropical cities should also include extensions for flood, extreme weather, and third-party legal liability.\n\nAs part of our integrated ownership experience, Elegance Motors evaluates and partners exclusively with top-performing OJK-registered insurers so you can drive every kilometer with complete confidence.";
        }

        return (string) $this->content;
    }
}
