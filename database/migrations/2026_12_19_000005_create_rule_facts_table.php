<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rule_facts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rule_id')->constrained('rules')->cascadeOnDelete();
            $table->foreignId('fact_id')->constrained('facts')->cascadeOnDelete();
            $table->unique(['rule_id', 'fact_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rule_facts');
    }
};
