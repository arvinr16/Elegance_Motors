<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->foreignId('car_type_id')
                ->nullable()
                ->after('brand_id')
                ->constrained('car_types')
                ->nullOnDelete();
            $table->string('external_image_url', 255)->nullable()->after('image');
            $table->string('fuel_type', 40)->nullable()->after('transmission');
            $table->unsignedTinyInteger('seats')->nullable()->after('fuel_type');
            $table->string('engine_capacity', 50)->nullable()->after('seats');
            $table->string('short_specs', 255)->nullable()->after('engine_capacity');
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropForeign(['car_type_id']);
            $table->dropColumn([
                'car_type_id',
                'external_image_url',
                'fuel_type',
                'seats',
                'engine_capacity',
                'short_specs',
            ]);
        });
    }
};
