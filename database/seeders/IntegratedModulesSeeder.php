<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class IntegratedModulesSeeder extends Seeder
{
    /**
     * Seeder aman (idempotent) untuk mengisi basis pengetahuan Sistem Pakar,
     * auto-mapping & pengisian tipe mobil showroom, serta referensi OJK & baseline DSS.
     * Aman dijalankan kapan pun pada database existing maupun fresh.
     */
    public function run(): void
    {
        $this->call([
            KnowledgeBaseSeeder::class,
            EsShowroomCarSeeder::class,
            OjkReferenceSeeder::class,
            DssBaselineSeeder::class,
        ]);
    }
}
