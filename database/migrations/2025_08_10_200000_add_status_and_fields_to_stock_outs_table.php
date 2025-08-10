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
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->string('status')->default('draft')->after('keterangan');
            $table->unsignedBigInteger('lokasi_id')->after('kelompok_id');
            $table->string('nomor_barang_keluar', 50)->unique()->after('nomor_transaksi');
            
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn(['status', 'lokasi_id', 'nomor_barang_keluar']);
        });
    }
};
