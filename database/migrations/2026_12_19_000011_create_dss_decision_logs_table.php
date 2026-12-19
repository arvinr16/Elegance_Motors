<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_decision_logs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->text('notes')->nullable();
            $table->json('weights_snapshot');
            $table->json('results_snapshot');
            $table->string('top_alternative_code', 10)->nullable();
            $table->string('top_alternative_name', 150)->nullable();
            $table->decimal('top_preference_score', 8, 6)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dss_decision_logs');
    }
};
