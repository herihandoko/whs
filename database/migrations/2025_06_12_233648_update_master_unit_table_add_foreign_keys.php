<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('master_unit', function (Blueprint $table) {
            // Hanya tambahkan foreign key constraints, kolom sudah ada
            $table->foreign('kode_merek')->references('kode_merek')->on('master_merek')->onDelete('restrict');
            $table->foreign('id_jenis_unit')->references('id')->on('master_jenis_unit')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('master_unit', function (Blueprint $table) {
            $table->dropForeign(['kode_merek']);
            $table->dropForeign(['id_jenis_unit']);
        });
    }
};
