<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class IntegratedModulesSeeder extends Seeder
{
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
