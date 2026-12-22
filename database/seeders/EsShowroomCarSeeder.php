<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\CarType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EsShowroomCarSeeder extends Seeder
{
    public function run(): void
    {
        $types = CarType::all()->keyBy('code');
        if ($types->isEmpty()) {
            return;
        }

        // 1. Auto-mapping untuk data mobil showroom yang sudah ada namun belum memiliki car_type_id
        $unmappedCars = Car::whereNull('car_type_id')->get();
        foreach ($unmappedCars as $car) {
            $detectedCode = $this->detectCarTypeCode($car->name, $car->description ?? '', (float) $car->price);
            if (!isset($types[$detectedCode])) {
                continue;
            }

            $defaultSeats = match ($detectedCode) {
                'T02', 'T03' => 7,
                'T05' => 3,
                default => 5,
            };

            $car->update([
                'car_type_id' => $types[$detectedCode]->id,
                'seats' => $car->seats ?: $defaultSeats,
                'fuel_type' => $car->fuel_type ?: 'Bensin',
            ]);
        }

        // 2. Pastikan setiap kategori (T01-T05) memiliki unit showroom tersedia
        $referenceCars = [
            // T01: City Car (Hatchback)
            [
                'car_type_code' => 'T01',
                'brand' => 'Honda',
                'name' => 'Honda Brio RS CVT',
                'year' => 2023,
                'price' => 148000000,
                'transmission' => 'Matic',
                'fuel_type' => 'Bensin',
                'seats' => 5,
                'engine_capacity' => '1.2L i-VTEC',
                'short_specs' => '1.2L i-VTEC • CVT • Konsumsi 20 km/L • 5 Kursi',
                'mileage' => 8500,
                'description' => 'Hatchback lincah dengan desain sporty, sangat irit BBM, dan mudah bermanuver di kemacetan perkotaan.',
                'external_image_url' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'car_type_code' => 'T01',
                'brand' => 'Toyota',
                'name' => 'Toyota Agya GR Sport',
                'year' => 2023,
                'price' => 139000000,
                'transmission' => 'Matic',
                'fuel_type' => 'Bensin',
                'seats' => 5,
                'engine_capacity' => '1.2L Dual VVT-i',
                'short_specs' => '1.2L Dual VVT-i • Irit BBM • Head Unit 8" • 5 Kursi',
                'mileage' => 6200,
                'description' => 'Pilihan paling ekonomis untuk harian dalam kota dengan perawatan terjangkau dan jaringan servis luas.',
                'external_image_url' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=900&q=80',
            ],

            // T02: MPV Keluarga
            [
                'car_type_code' => 'T02',
                'brand' => 'Toyota',
                'name' => 'Toyota Avanza Veloz Q TSS',
                'year' => 2023,
                'price' => 275000000,
                'transmission' => 'Matic',
                'fuel_type' => 'Bensin',
                'seats' => 7,
                'engine_capacity' => '1.5L Dual VVT-i',
                'short_specs' => '1.5L • 7 Penumpang • Toyota Safety Sense • Long Sofa Mode',
                'mileage' => 11000,
                'description' => 'MPV keluarga modern dengan fitur keselamatan aktif lengkap, kabin lega, dan efisiensi bahan bakar unggulan.',
                'image' => 'cars/gallery/toyota-avanza-veloz-2023.jpg',
                'external_image_url' => null,
            ],
            [
                'car_type_code' => 'T02',
                'brand' => 'Mitsubishi',
                'name' => 'Mitsubishi Xpander Ultimate',
                'year' => 2023,
                'price' => 268000000,
                'transmission' => 'Matic',
                'fuel_type' => 'Bensin',
                'seats' => 7,
                'engine_capacity' => '1.5L MIVEC',
                'short_specs' => '1.5L MIVEC • Suspensi Nyaman • Kabin Senyap • 7 Kursi',
                'mileage' => 9800,
                'description' => 'Kenyamanan suspensi terbaik di kelasnya untuk perjalanan jauh bersama seluruh anggota keluarga.',
                'image' => 'cars/gallery/mitsubishi-xpander-ultimate-2023.jpg',
                'external_image_url' => null,
            ],

            // T03: SUV
            [
                'car_type_code' => 'T03',
                'brand' => 'Toyota',
                'name' => 'Toyota Fortuner 2.8 GR Sport 4x4',
                'year' => 2023,
                'price' => 595000000,
                'transmission' => 'Matic',
                'fuel_type' => 'Diesel',
                'seats' => 7,
                'engine_capacity' => '2.8L 1GD-FTV Diesel',
                'short_specs' => '2.8L Diesel 4x4 • Ground Clearance 225mm • 7 Kursi',
                'mileage' => 12400,
                'description' => 'SUV ladder-frame tangguh bertenaga besar dengan tampilan gagah untuk medan berat maupun jalan tol.',
                'image' => 'cars/gallery/fortuner-2023.jpg',
                'external_image_url' => null,
            ],
            [
                'car_type_code' => 'T03',
                'brand' => 'Mitsubishi',
                'name' => 'Mitsubishi Pajero Sport Dakar Ultimate',
                'year' => 2023,
                'price' => 580000000,
                'transmission' => 'Matic',
                'fuel_type' => 'Diesel',
                'seats' => 7,
                'engine_capacity' => '2.4L MIVEC Turbo Diesel',
                'short_specs' => '2.4L Turbo Diesel • 8-Speed AT • Off-Road Mode • 7 Kursi',
                'mileage' => 14000,
                'description' => 'Perpaduan kemewahan kabin dan ketangguhan off-road dengan torsi melimpah serta fitur keselamatan canggih.',
                'external_image_url' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=900&q=80',
            ],

            // T04: Sedan
            [
                'car_type_code' => 'T04',
                'brand' => 'Honda',
                'name' => 'Honda Civic RS Turbo',
                'year' => 2023,
                'price' => 515000000,
                'transmission' => 'Matic',
                'fuel_type' => 'Bensin',
                'seats' => 5,
                'engine_capacity' => '1.5L VTEC Turbo',
                'short_specs' => '1.5L Turbo 178 PS • Honda Sensing • Sporty Sedan',
                'mileage' => 7500,
                'description' => 'Sedan modern dengan aura sporty dan elegan, performa mesin turbo bertenaga, serta kabin driver-oriented.',
                'external_image_url' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'car_type_code' => 'T04',
                'brand' => 'Toyota',
                'name' => 'Toyota Camry 2.5 Hybrid',
                'year' => 2022,
                'price' => 640000000,
                'transmission' => 'Matic',
                'fuel_type' => 'Hybrid',
                'seats' => 5,
                'engine_capacity' => '2.5L Hybrid',
                'short_specs' => '2.5L Hybrid • Executive Cabin • Super Senyap • 5 Kursi',
                'mileage' => 15200,
                'description' => 'Sedan eksekutif premium yang menawarkan ketenangan kabin luar biasa, kemewahan, dan efisiensi hybrid.',
                'external_image_url' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=900&q=80',
            ],

            // T05: Pickup / Mobil Niaga
            [
                'car_type_code' => 'T05',
                'brand' => 'Mitsubishi',
                'name' => 'Mitsubishi Colt L300 Euro 4',
                'year' => 2023,
                'price' => 218000000,
                'transmission' => 'Manual',
                'fuel_type' => 'Diesel',
                'seats' => 3,
                'engine_capacity' => '2.2L Common Rail Diesel',
                'short_specs' => '2.2L Diesel • Bak Flat Deck Luas • Daya Angkut Besar',
                'mileage' => 18000,
                'description' => 'Rajanya mobil niaga dengan mesin diesel bandel, torsi kuat di tanjakan, dan bak ekstra luas untuk usaha.',
                'image' => 'cars/gallery/mitsubishi-colt-l300-2023.jpg',
                'external_image_url' => null,
            ],
            [
                'car_type_code' => 'T05',
                'brand' => 'Suzuki',
                'name' => 'Suzuki New Carry Pick Up FD',
                'year' => 2023,
                'price' => 149000000,
                'transmission' => 'Manual',
                'fuel_type' => 'Bensin',
                'seats' => 3,
                'engine_capacity' => '1.5L K15B-C',
                'short_specs' => '1.5L Bensin • Daya Angkut 1 Ton • Irit & Tangguh',
                'mileage' => 9500,
                'description' => 'Pickup niaga andalan UMKM dengan biaya operasional sangat rendah dan ketersediaan suku cadang melimpah.',
                'image' => 'cars/gallery/suzuki-new-carry-2023.jpg',
                'external_image_url' => null,
            ],
        ];

        $referenceByType = collect($referenceCars)->groupBy('car_type_code');

        foreach ($types as $code => $carType) {
            $availableCount = Car::where('car_type_id', $carType->id)
                ->where('status', 'available')
                ->count();

            // Jika kategori ini belum punya unit tersedia di showroom, isi otomatis dengan unit referensi
            if ($availableCount === 0 && isset($referenceByType[$code])) {
                foreach ($referenceByType[$code] as $item) {
                    $brand = Brand::firstOrCreate(
                        ['name' => $item['brand']],
                        ['logo' => null]
                    );

                    $slug = Str::slug($item['name'] . '-' . $item['year']);

                    Car::updateOrCreate(
                        ['slug' => $slug],
                        [
                            'brand_id' => $brand->id,
                            'car_type_id' => $carType->id,
                            'name' => $item['name'],
                            'price' => $item['price'],
                            'year' => $item['year'],
                            'image' => $item['image'] ?? null,
                            'external_image_url' => $item['external_image_url'] ?? null,
                            'description' => $item['description'],
                            'status' => 'available',
                            'transmission' => $item['transmission'],
                            'fuel_type' => $item['fuel_type'],
                            'seats' => $item['seats'],
                            'engine_capacity' => $item['engine_capacity'],
                            'short_specs' => $item['short_specs'],
                            'mileage' => $item['mileage'],
                        ]
                    );
                }
            }
        }
    }

    private function detectCarTypeCode(string $name, string $description, float $price): string
    {
        $haystack = mb_strtolower($name . ' ' . $description);

        $keywordMap = [
            'T05' => ['pickup', 'pick up', 'niaga', 'l300', 'carry', 'traga', 'hilux', 'gran max', 'triton', 'blind van'],
            'T03' => ['suv', 'fortuner', 'pajero', 'rush', 'terios', 'cr-v', 'crv', 'hr-v', 'hrv', 'raize', 'rocky', 'palisade', 'santa fe', 'x-trail', 'cx-5', 'g-class', 'gle', 'x5', 'x3', 'land cruiser'],
            'T02' => ['mpv', 'alphard', 'vellfire', 'avanza', 'veloz', 'xpander', 'innova', 'zenix', 'panther', 'ertiga', 'stargazer', 'serena', 'voxy', 'staria', 'calya', 'sigra', 'odyssey'],
            'T01' => ['city car', 'hatchback', 'brio', 'jazz', 'agya', 'ayla', 'yaris', 'ignis', 'sirion', 'type r', 'golf', 'mini', 'baleno'],
            'T04' => ['sedan', 'coupe', 'camry', 'civic', 'accord', 'vios', 'city', 'corolla', 'altis', 's-class', 'c-class', 'e-class', 'm4', 'm3', '320i', '520i'],
        ];

        foreach ($keywordMap as $code => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($haystack, $kw)) {
                    return $code;
                }
            }
        }

        if ($price <= 170000000) {
            return 'T01';
        }
        if ($price <= 350000000) {
            return 'T02';
        }

        return 'T04';
    }
}
