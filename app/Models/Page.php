<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getDisplayContentAttribute(): string
    {
        $raw = trim((string) $this->content);

        if ($this->slug === 'about-us' && str_contains(mb_strtolower($raw), 'showroom mobil premium terpercaya')) {
            return "Elegance Motors is Indonesia's trusted destination for curated luxury and performance automobiles. Established for discerning drivers and collectors, our Jakarta and Surabaya galleries bring together rigorously inspected vehicles, transparent provenance, and dedicated private concierge service.\n\nEvery vehicle in our collection passes a 200-point technical evaluation and is backed by official OJK-registered after-sales insurance partners to ensure lasting peace of mind throughout your ownership journey.";
        }

        if ($this->slug === 'privacy-policy' && str_contains(mb_strtolower($raw), 'kebijakan privasi ini menjelaskan')) {
            return "This Privacy Policy outlines how Elegance Motors collects, uses, and safeguards your personal information when you browse our inventory, use our Car Advisor consultation service, or submit a private concierge inquiry.\n\nInformation such as your name, email address, and telephone number is used strictly to deliver personalized vehicle recommendations, schedule private viewings or test drives, and respond to your inquiries. We never sell or disclose client records to unauthorized third parties.";
        }

        return $raw;
    }
}
