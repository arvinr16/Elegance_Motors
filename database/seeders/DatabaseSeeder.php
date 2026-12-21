<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\Category;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@elegance.com'],
            [
                'name' => 'Admin',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'paijo@gmail.com'],
            [
                'name' => 'Paijo',
                'email_verified_at' => now(),
                'password' => Hash::make('paijo123'),
                'is_admin' => false,
            ]
        );

        $brands = [];
        foreach (['Toyota', 'Honda', 'BMW', 'Mercedes-Benz', 'Mitsubishi'] as $name) {
            $brands[] = Brand::firstOrCreate(['name' => $name], ['logo' => null]);
        }

        foreach (['Automotive News', 'Reviews', 'Maintenance Tips', 'Lifestyle'] as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        Page::updateOrCreate(
            ['slug' => 'about-us'],
            [
                'title' => 'About Us',
                'content' => "Elegance Motors is Indonesia's trusted destination for curated luxury and performance automobiles. Established for discerning drivers and collectors, our Jakarta and Surabaya galleries bring together rigorously inspected vehicles, transparent provenance, and dedicated private concierge service.\n\nEvery vehicle in our collection passes a 200-point technical evaluation and is backed by official OJK-registered after-sales insurance partners to ensure lasting peace of mind throughout your ownership journey.",
                'image' => null,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'content' => "This Privacy Policy outlines how Elegance Motors collects, uses, and safeguards your personal information when you browse our inventory, use our Car Advisor consultation service, or submit a private concierge inquiry.\n\nInformation such as your name, email address, and telephone number is used strictly to deliver personalized vehicle recommendations, schedule private viewings or test drives, and respond to your inquiries. We never sell or disclose client records to unauthorized third parties.",
                'image' => null,
            ]
        );

        $carsData = [
            ['brand' => 0, 'name' => 'Alphard HEV', 'price' => 2500000000, 'year' => 2024, 'desc' => 'First-class executive MPV featuring hybrid efficiency, lounge-grade captain seats, and serene ride quality.', 'status' => 'available', 'trans' => 'Automatic', 'mileage' => 0],
            ['brand' => 1, 'name' => 'Civic Type R', 'price' => 1500000000, 'year' => 2023, 'desc' => 'Track-bred flagship performance hatchback powered by Honda VTEC Turbo engineering.', 'status' => 'available', 'trans' => 'Manual', 'mileage' => 1500],
            ['brand' => 2, 'name' => 'M4 Competition', 'price' => 3200000000, 'year' => 2023, 'desc' => 'High-performance luxury coupe equipped with a twin-turbocharged inline-six engine.', 'status' => 'sold', 'trans' => 'Automatic', 'mileage' => 5000],
            ['brand' => 3, 'name' => 'S-Class 580', 'price' => 4500000000, 'year' => 2024, 'desc' => 'Flagship executive luxury sedan combining whisper-quiet acoustics and first-class rear cabin comfort.', 'status' => 'available', 'trans' => 'Automatic', 'mileage' => 0],
        ];

        foreach ($carsData as $data) {
            $slug = Str::slug($data['name'] . '-' . $data['year']);
            Car::firstOrCreate(
                ['slug' => $slug],
                [
                    'brand_id' => $brands[$data['brand']]->id,
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'year' => $data['year'],
                    'image' => null,
                    'description' => $data['desc'],
                    'status' => $data['status'],
                    'transmission' => $data['trans'],
                    'mileage' => $data['mileage'],
                ]
            );
        }

        $this->call([
            IntegratedModulesSeeder::class,
            ContentRefreshSeeder::class,
        ]);
    }
}
