<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('master_data_lokasi', function (Blueprint $table) {
            $table->dropColumn(['country_supplier', 'city_supplier', 'province_supplier']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_data_lokasi', function (Blueprint $table) {
            $table->string('country_supplier', 50)->after('lokasi_kota');
            $table->string('city_supplier', 50)->after('country_supplier');
            $table->string('province_supplier', 50)->after('city_supplier');
        });
    }
};
