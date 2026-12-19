<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // T01..T05
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('characteristics', 255);
            $table->text('description')->nullable();
            $table->string('badge_color', 20)->default('#e23644');
            $table->string('icon', 50)->default('directions_car');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_types');
    }
};
