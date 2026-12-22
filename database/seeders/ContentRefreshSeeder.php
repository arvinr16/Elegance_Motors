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

        // Hapus seluruh artikel lama
        Article::query()->delete();

        $newArticles = [
            [
                'category_id' => $newsCat->id,
                'title' => 'Tren Kendaraan Hybrid Eksekutif di Indonesia: Efisiensi Tanpa Kompromi Kemewahan',
                'image' => 'articles/tren-hybrid-eksekutif.jpg',
                'content' => "Transformasi mobilitas kelas atas di Indonesia kini memasuki babak baru. Para eksekutif dan kolektor otomotif modern tidak lagi hanya melihat kapasitas mesin semata, melainkan bagaimana perpaduan motor listrik dan mesin pembakaran internal mampu menghadirkan akselerasi instan dalam keheningan kabin yang paripurna.\n\nDi koridor utama Yogyakarta seperti Jl. Magelang dan Ring Road Utara, kendaraan hybrid eksekutif menawarkan keunggulan nyata untuk mobilitas harian. Sistem regeneratif bekerja optimal dalam lalu lintas perkotaan yang padat, menjaga efisiensi konsumsi bahan bakar tetap rendah tanpa mengorbankan respons tenaga ketika melaju di jalan bebas hambatan.\n\nSelain efisiensi operasional, faktor kenyamanan akustik menjadi alasan utama meningkatnya permintaan segmen ini di showroom Elegance Motors. Saat melaju pada kecepatan rendah, kabin terasa sangat senyap layaknya ruang kerja pribadi yang berjalan, didukung peredaman sasis presisi serta tata suara kelas audiophile.\n\nElegance Motors terus mengkurasi lini kendaraan modern—mulai dari sedan flagship, SUV tangguh, hingga MPV keluarga premium—yang telah melewati seleksi ketat agar setiap pelanggan memperoleh keseimbangan ideal antara prestise, teknologi mutakhir, dan nilai investasi jangka panjang.",
            ],
            [
                'category_id' => $tipsCat->id,
                'title' => 'Standar Inspeksi 200 Titik & Perawatan Berkala agar Performa serta Nilai Jual Tetap Optimal',
                'image' => 'articles/panduan-inspeksi-200-titik.jpg',
                'content' => "Membeli kendaraan berkualitas tinggi membutuhkan kepastian teknis yang menyeluruh. Di Elegance Motors, setiap unit yang masuk ke ruang pamer wajib melewati protokol inspeksi 200 titik yang mencakup sektor mesin, transmisi, kelistrikan, struktur rangka, hingga keaslian riwayat servis berkala.\n\nLangkah pertama yang selalu diperiksa oleh tim spesialis kami adalah kesehatan sistem penggerak melalui pemindaian diagnostik OBD menyeluruh. Parameter suhu kerja mesin, tekanan oli, respons perpindahan gigi transmisi otomatis maupun manual, serta kondisi sistem pengereman diuji secara presisi untuk memastikan tidak ada anomali tersembunyi.\n\nBagi pemilik kendaraan, menjaga performa showroom setelah pembelian dapat dilakukan melalui tiga disiplin utama: menggunakan bahan bakar sesuai rekomendasi rasio kompresi pabrikan, mengganti pelumas sintetis tepat waktu sebelum batas kilometer maksimal, serta rutin memeriksa tekanan ban dan keseimbangan kaki-kaki setiap tiga bulan.\n\nPerawatan interior dan eksterior juga berperan besar dalam mempertahankan nilai jual kembali (resale value). Perlindungan cat dengan lapisan coating berkualitas serta perawatan berkala pada material kulit kabin akan menjaga estetika kendaraan tetap segar seperti baru keluar dari showroom.",
            ],
            [
                'category_id' => $lifestyleCat->id,
                'title' => 'Panduan Memilih Proteksi Asuransi Kendaraan Terdaftar OJK untuk Ketenangan Berkendara',
                'image' => 'articles/proteksi-asuransi-ojk-kendaraan-premium.jpg',
                'content' => "Memiliki kendaraan impian—baik untuk mobilitas keluarga, representasi bisnis eksekutif, maupun operasional usaha—tentu perlu diimbangi dengan perlindungan finansial yang terpercaya. Memilih mitra asuransi kendaraan yang telah terdaftar dan diawasi secara resmi oleh Otoritas Jasa Keuangan (OJK) merupakan langkah krusial bagi setiap pemilik mobil.\n\nIndikator utama kesehatan perusahaan asuransi dapat dilihat dari rasio solvabilitas atau Risk-Based Capital (RBC) yang berada jauh di atas ambang batas ketentuan regulator, jaringan bengkel rekanan resmi yang tersebar luas, serta kemudahan layanan klaim digital dan bantuan darurat jalan raya 24 jam.\n\nUntuk kendaraan berusia muda atau bernilai tinggi, perlindungan Comprehensive (All Risk) sangat disarankan karena menanggung risiko kerusakan ringan akibat gesekan di lalu lintas padat hingga kerusakan besar. Pelanggan juga disarankan menambahkan perluasan jaminan terhadap risiko banjir, cuaca ekstrem, serta tanggung jawab hukum pihak ketiga.\n\nSebagai bagian dari komitmen layanan terpadu, Elegance Motors mengevaluasi dan merekomendasikan jajaran Mitra Resmi Asuransi berkinerja terbaik agar setiap pelanggan dapat berkendara dengan rasa aman, nyaman, dan terlindungi sepenuhnya di setiap perjalanan.",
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

            // Urutkan waktu publikasi agar tampil rapi terbaru ke terlama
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
            $cleaned = trim((string) preg_replace('/\s*\(CF[^)]*\)/i', '', (string) $ans->cf_label));
            if ($cleaned !== '' && $cleaned !== $ans->cf_label) {
                $ans->update(['cf_label' => $cleaned]);
            }
        }
    }
}
