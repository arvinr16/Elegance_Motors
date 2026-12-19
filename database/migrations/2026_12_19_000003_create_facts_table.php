<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // F01..F10
            $table->string('category', 50); // Budget, Penumpang, Tujuan, Prioritas
            $table->string('label', 150);
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('step_number'); // 1..4
            $table->enum('input_type', ['single', 'multi'])->default('single');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facts');
    }
};
