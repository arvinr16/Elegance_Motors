<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('weight', 5, 4);
            $table->enum('type', ['benefit', 'cost'])->default('benefit');
            $table->string('score_5_label', 120);
            $table->string('score_4_label', 120)->nullable();
            $table->string('score_3_label', 120)->nullable();
            $table->string('score_2_label', 120)->nullable();
            $table->string('score_1_label', 120);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_criteria');
    }
};
