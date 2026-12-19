<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dss_alternatives', function (Blueprint $table) {
            $table->string('ojk_license_number', 140)->nullable()->after('contact_info');
            $table->boolean('ojk_verified')->default(true)->after('ojk_license_number');
            $table->string('data_source', 80)->default('Acuan OJK / IKNB')->after('ojk_verified');
        });
    }

    public function down(): void
    {
        Schema::table('dss_alternatives', function (Blueprint $table) {
            $table->dropColumn(['ojk_license_number', 'ojk_verified', 'data_source']);
        });
    }
};
