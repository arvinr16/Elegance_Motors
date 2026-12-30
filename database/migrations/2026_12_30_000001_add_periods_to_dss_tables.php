<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dss_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('code', 40)->unique();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['year', 'month'], 'dss_periods_year_month_idx');
            $table->index('status', 'dss_periods_status_idx');
        });

        Schema::table('dss_criteria', function (Blueprint $table) {
            $table->unsignedBigInteger('period_id')->nullable()->after('id');
        });

        Schema::table('dss_alternatives', function (Blueprint $table) {
            $table->unsignedBigInteger('period_id')->nullable()->after('id');
        });

        Schema::table('dss_decision_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('period_id')->nullable()->after('id');
        });

        // Buat periode aktif bawaan (Desember 2026) untuk menampung data SPK yang sudah ada
        $now = now();
        $defaultPeriodId = DB::table('dss_periods')->insertGetId([
            'name' => 'Desember 2026',
            'code' => '2026-12',
            'year' => 2026,
            'month' => 12,
            'status' => 'active',
            'notes' => 'Periode evaluasi aktif saat ini — racikan acuan resmi mitra asuransi Elegance Motors.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('dss_criteria')->whereNull('period_id')->update(['period_id' => $defaultPeriodId]);
        DB::table('dss_alternatives')->whereNull('period_id')->update(['period_id' => $defaultPeriodId]);
        DB::table('dss_decision_logs')->whereNull('period_id')->update(['period_id' => $defaultPeriodId]);

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE dss_criteria MODIFY period_id BIGINT UNSIGNED NOT NULL');
            DB::statement('ALTER TABLE dss_alternatives MODIFY period_id BIGINT UNSIGNED NOT NULL');
        }

        Schema::table('dss_criteria', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->unique(['period_id', 'code'], 'dss_criteria_period_code_unique');
            $table->foreign('period_id', 'dss_criteria_period_fk')
                ->references('id')
                ->on('dss_periods')
                ->cascadeOnDelete();
        });

        Schema::table('dss_alternatives', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->unique(['period_id', 'code'], 'dss_alternatives_period_code_unique');
            $table->foreign('period_id', 'dss_alternatives_period_fk')
                ->references('id')
                ->on('dss_periods')
                ->cascadeOnDelete();
        });

        Schema::table('dss_decision_logs', function (Blueprint $table) {
            $table->foreign('period_id', 'dss_decision_logs_period_fk')
                ->references('id')
                ->on('dss_periods')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('dss_decision_logs', function (Blueprint $table) {
            $table->dropForeign('dss_decision_logs_period_fk');
            $table->dropColumn('period_id');
        });

        Schema::table('dss_alternatives', function (Blueprint $table) {
            $table->dropForeign('dss_alternatives_period_fk');
            $table->dropUnique('dss_alternatives_period_code_unique');
            $table->dropColumn('period_id');
            $table->unique('code');
        });

        Schema::table('dss_criteria', function (Blueprint $table) {
            $table->dropForeign('dss_criteria_period_fk');
            $table->dropUnique('dss_criteria_period_code_unique');
            $table->dropColumn('period_id');
            $table->unique('code');
        });

        Schema::dropIfExists('dss_periods');
    }
};
