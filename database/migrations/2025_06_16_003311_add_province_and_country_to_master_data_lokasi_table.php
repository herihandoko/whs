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
            $table->string('lokasi_provinsi')->nullable()->after('lokasi_kota');
            $table->string('lokasi_negara')->nullable()->after('lokasi_provinsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_data_lokasi', function (Blueprint $table) {
            $table->dropColumn(['lokasi_provinsi', 'lokasi_negara']);
        });
    }
};
