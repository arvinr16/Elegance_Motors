<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternative_id')
                ->constrained('dss_alternatives')
                ->cascadeOnDelete();
            $table->foreignId('criterion_id')
                ->constrained('dss_criteria')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->unique(['alternative_id', 'criterion_id'], 'dss_eval_alt_crit_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_evaluations');
    }
};
