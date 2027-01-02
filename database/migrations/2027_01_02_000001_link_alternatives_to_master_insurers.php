<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dss_ojk_references', function (Blueprint $table) {
            $table->boolean('ojk_verified')->default(true)->after('ojk_status');
            $table->json('extra_scores')->nullable()->after('suggested_c4');
        });

        Schema::table('dss_alternatives', function (Blueprint $table) {
            $table->unsignedBigInteger('ojk_reference_id')->nullable()->after('period_id');
            $table->index(['period_id', 'ojk_reference_id'], 'dss_alt_period_master_idx');
            $table->foreign('ojk_reference_id', 'dss_alt_ojk_reference_fk')
                ->references('id')
                ->on('dss_ojk_references')
                ->nullOnDelete();
        });

        // Hubungkan data alternatif yang sudah ada ke data induk Master Asuransi berdasarkan nama
        $masters = DB::table('dss_ojk_references')->get(['id', 'brand_name']);
        $masterMap = [];
        foreach ($masters as $m) {
            $masterMap[mb_strtolower(trim((string) $m->brand_name))] = $m->id;
        }

        $alternatives = DB::table('dss_alternatives')->whereNull('ojk_reference_id')->get(['id', 'name']);
        foreach ($alternatives as $alt) {
            $key = mb_strtolower(trim((string) $alt->name));
            if (isset($masterMap[$key])) {
                DB::table('dss_alternatives')
                    ->where('id', $alt->id)
                    ->update(['ojk_reference_id' => $masterMap[$key]]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('dss_alternatives', function (Blueprint $table) {
            $table->dropForeign('dss_alt_ojk_reference_fk');
            $table->dropIndex('dss_alt_period_master_idx');
            $table->dropColumn('ojk_reference_id');
        });

        Schema::table('dss_ojk_references', function (Blueprint $table) {
            $table->dropColumn(['ojk_verified', 'extra_scores']);
        });
    }
};
