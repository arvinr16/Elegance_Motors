<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Car;
use App\Models\CarImage;
use App\Models\Category;
use App\Models\ConsultationAnswer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContentRefreshSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->syncCarImages();
            $this->replaceArticles();
            $this->cleanLegacyCfLabels();
        });
    }

    private function syncCarImages(): void
    {
        $cars = Car::all();

        foreach ($cars as $car) {
            $imagePath = $this->resolveCarImagePath($car->name);
            if (!$imagePath) {
                continue;
            }

            $car->update([
                'image' => $imagePath,
                'external_image_url' => null,
            ]);

            CarImage::where('car_id', $car->id)->delete();

            CarImage::create([
                'car_id' => $car->id,
                'image' => $imagePath,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }
    }

    private function resolveCarImagePath(string $carName): ?string
    {
        $lower = mb_strtolower($carName);

        return match (true) {
            str_contains($lower, 'fortuner') => 'cars/gallery/fortuner-2023.jpg',
            str_contains($lower, 'civic type r') || str_contains($lower, 'civic') => 'cars/gallery/civic-type-r-2023.jpg',
            str_contains($lower, 'm4 competition') || str_contains($lower, 'm4') => 'cars/gallery/bmw-m4-competition-2023.jpg',
            str_contains($lower, 's-class') || str_contains($lower, 's580') => 'cars/gallery/mercedes-s-class-580-2024.jpg',
            str_contains($lower, 'veloz') || str_contains($lower, 'avanza') => 'cars/gallery/toyota-avanza-veloz-2023.jpg',
            str_contains($lower, 'xpander') => 'cars/gallery/mitsubishi-xpander-ultimate-2023.jpg',
            str_contains($lower, 'l300') || str_contains($lower, 'colt') => 'cars/gallery/mitsubishi-colt-l300-2023.jpg',
            str_contains($lower, 'carry') => 'cars/gallery/suzuki-new-carry-2023.jpg',
            default => null,
        };
    }

    private function replaceArticles(): void
    {
        $newsCat = Category::firstOrCreate(
            ['slug' => 'automotive-news'],
            ['name' => 'Automotive News']
        );
        $tipsCat = Category::firstOrCreate(
            ['slug' => 'maintenance-tips'],
            ['name' => 'Maintenance Tips']
        );
        $lifestyleCat = Category::firstOrCreate(
            ['slug' => 'lifestyle'],
            ['name' => 'Lifestyle']
        );

        Article::query()->delete();

        $newArticles = [
            [
                'category_id' => $newsCat->id,
                'title' => 'Executive Hybrid Mobility in Indonesia: Efficiency Without Compromising Luxury',
                'image' => 'articles/tren-hybrid-eksekutif.jpg',
                'content' => "Indonesia's luxury mobility landscape has entered a defining chapter. Discerning executives and collectors no longer evaluate a flagship vehicle solely by displacement; instead, they look for the seamless interplay between electric torque and refined internal combustion within a whisper-quiet cabin.\n\nAcross Jakarta's central business corridors such as Sudirman and SCBD, executive hybrid vehicles deliver an undeniable everyday advantage. Regenerative braking thrives in dense metropolitan traffic, keeping fuel consumption remarkably composed while preserving effortless highway passing power.\n\nEqually compelling is the acoustic serenity inside the cabin. At urban cruising speeds, near-silent electric propulsion turns the rear seat into a calm private study—complemented by precision chassis damping and reference-grade audio systems.\n\nAt Elegance Motors, every hybrid sedan, SUV, and executive MPV is hand-selected to offer an enduring balance of craftsmanship, modern engineering, and long-term ownership value.",
            ],
            [
                'category_id' => $tipsCat->id,
                'title' => 'Our 200-Point Inspection Standard & Preventive Care to Preserve Showroom Value',
                'image' => 'articles/panduan-inspeksi-200-titik.jpg',
                'content' => "Acquiring a pre-owned or collector-grade vehicle demands complete mechanical transparency. Before any car takes its place on the Elegance Motors showroom floor, it must clear a 200-point technical inspection covering powertrain health, transmission calibration, electrical architecture, chassis integrity, and verified service provenance.\n\nOur master technicians begin with a full onboard diagnostic scan alongside road-load testing. Operating temperatures, oil pressure stability, shift smoothness across automatic and manual gearboxes, and braking balance are measured rigorously to rule out hidden wear.\n\nOnce in your garage, preserving that showroom feel comes down to three consistent habits: fueling according to the manufacturer's compression specification, scheduling synthetic lubricant changes ahead of severe-traffic intervals, and checking tire pressures and alignment every quarter.\n\nAttention to exterior paint protection and leather hydration also plays a decisive role in safeguarding resale value, keeping both finish and cabin ambiance immaculate for years to come.",
            ],
            [
                'category_id' => $lifestyleCat->id,
                'title' => 'Choosing OJK-Registered Motor Insurance Protection for Complete Peace of Mind',
                'image' => 'articles/proteksi-asuransi-ojk-kendaraan-premium.jpg',
                'content' => "Owning a finely engineered automobile—whether for executive representation, family touring, or business operations—deserves equally dependable financial protection. Selecting a general insurer officially registered and supervised by Indonesia's Financial Services Authority (OJK) is essential for every vehicle owner.\n\nKey indicators of a trustworthy insurer include a strong Risk-Based Capital (RBC) solvency ratio well above regulatory minimums, broad access to authorized manufacturer body shops, and responsive digital claim authorization backed by 24-hour roadside assistance.\n\nFor late-model and high-value vehicles, Comprehensive (All Risk) coverage remains the benchmark, protecting against minor urban scuffs as well as major incidents. Owners in tropical cities should also include extensions for flood, extreme weather, and third-party legal liability.\n\nAs part of our integrated ownership experience, Elegance Motors evaluates and partners exclusively with top-performing OJK-registered insurers so you can drive every kilometer with complete confidence.",
            ],
        ];

        foreach ($newArticles as $index => $item) {
            $article = Article::create([
                'category_id' => $item['category_id'],
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'image' => $item['image'],
                'content' => $item['content'],
            ]);

            $article->timestamps = false;
            $article->created_at = now()->subDays(2 - $index);
            $article->updated_at = now()->subDays(2 - $index);
            $article->save();
        }
    }

    private function cleanLegacyCfLabels(): void
    {
        $answers = ConsultationAnswer::all();
        foreach ($answers as $ans) {
            $cleaned = $ans->display_cf_label;
            if ($cleaned !== '' && $cleaned !== $ans->cf_label) {
                $ans->update(['cf_label' => $cleaned]);
            }
        }
    }
}
