<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Car;
use App\Models\Article;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin
        User::updateOrCreate(
            ['email' => 'admin@elegance.com'],
            [
                'name' => 'Admin',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // 2. Buat User Biasa (opsional, untuk testing)
        User::updateOrCreate(
            ['email' => 'paijo@gmail.com'],
            [
                'name' => 'Paijo',
                'email_verified_at' => now(),
                'password' => Hash::make('paijo123'),
                'is_admin' => false,
            ]
        );

        // 3. Buat Brand Mobil
        $brands = [];
        foreach (['Toyota', 'Honda', 'BMW', 'Mercedes-Benz', 'Mitsubishi'] as $name) {
            $brands[] = Brand::firstOrCreate(['name' => $name], ['logo' => null]);
        }

        // 4. Buat Kategori Artikel
        $categories = [];
        foreach (['Automotive News', 'Reviews', 'Maintenance Tips', 'Lifestyle'] as $name) {
            $categories[] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // 5. Buat Halaman Statis
        Page::firstOrCreate(
            ['slug' => 'about-us'],
            [
                'title' => 'About Us',
                'content' => 'Elegance Motors adalah showroom mobil premium terpercaya di Indonesia. Kami menyediakan koleksi kendaraan terpilih untuk pengguna dan penggemar otomotif.',
                'image' => null,
            ]
        );
        Page::firstOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'content' => 'Kebijakan privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi data pribadi Anda saat menggunakan layanan Elegance Motors.',
                'image' => null,
            ]
        );

        // 6. Buat Data Mobil Showroom Awal (jika belum ada)
        $carsData = [
            ['brand' => 0, 'name' => 'Alphard HEV', 'price' => 2500000000, 'year' => 2024, 'desc' => 'MPV premium dengan teknologi hybrid dan kenyamanan kelas pertama.', 'status' => 'available', 'trans' => 'Matic', 'mileage' => 0],
            ['brand' => 1, 'name' => 'Civic Type R', 'price' => 1500000000, 'year' => 2023, 'desc' => 'Hatchback performance tertinggi dari Honda dengan mesin VTEC Turbo.', 'status' => 'available', 'trans' => 'Manual', 'mileage' => 1500],
            ['brand' => 2, 'name' => 'M4 Competition', 'price' => 3200000000, 'year' => 2023, 'desc' => 'Coupe performance dengan mesin biturbo inline-6 yang bertenaga.', 'status' => 'sold', 'trans' => 'Matic', 'mileage' => 5000],
            ['brand' => 3, 'name' => 'S-Class 580', 'price' => 4500000000, 'year' => 2024, 'desc' => 'Sedan mewah flagship dengan teknologi otonom dan interior terbaik.', 'status' => 'available', 'trans' => 'Matic', 'mileage' => 0],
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

        // 7. Buat Artikel Dummy (jika belum ada)
        $articlesData = [
            ['cat' => 0, 'title' => 'Jakarta Motor Show 2026', 'content' => 'Pameran otomotif terbesar tahun ini kembali hadir dengan berbagai mobil konsep masa depan...'],
            ['cat' => 1, 'title' => 'Review BMW M4 Competition', 'content' => 'Bagaimana rasanya mengendarai M4 di jalanan Indonesia? Simak ulasan lengkap kami...'],
            ['cat' => 2, 'title' => 'Tips Merawat Mobil Matic', 'content' => 'Transmisi matic memerlukan perawatan khusus agar tetap awet dan performanya terjaga...'],
        ];

        foreach ($articlesData as $data) {
            Article::firstOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'category_id' => $categories[$data['cat']]->id,
                    'title' => $data['title'],
                    'image' => null,
                    'content' => $data['content'],
                ]
            );
        }

        // 8. Seed Modul Expert System (Basis Pengetahuan + Auto-Mapping Mobil) & DSS (OJK + Baseline TOPSIS)
        $this->call(IntegratedModulesSeeder::class);

        // 9. Sinkronisasi gambar unit lokal & 3 artikel editorial terbaru
        $this->call(ContentRefreshSeeder::class);
    }
}
