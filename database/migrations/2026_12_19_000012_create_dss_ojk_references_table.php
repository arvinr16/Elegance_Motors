<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_ojk_references', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name', 120)->unique();
            $table->string('company_name', 180);
            $table->string('ojk_status', 140)->default('Terdaftar & Diawasi OJK (Asuransi Umum)');
            $table->string('category', 60)->default('Asuransi Umum');
            $table->string('website', 180)->nullable();
            $table->string('contact_info', 150)->nullable();
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('suggested_c1')->nullable();
            $table->unsignedTinyInteger('suggested_c2')->nullable();
            $table->unsignedTinyInteger('suggested_c3')->nullable();
            $table->unsignedTinyInteger('suggested_c4')->nullable();
            $table->string('source_note', 180)->default('Direktori IKNB OJK — Perusahaan Asuransi Umum');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_ojk_references');
    }
};
