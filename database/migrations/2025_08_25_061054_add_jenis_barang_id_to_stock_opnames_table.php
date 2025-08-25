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
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->unsignedBigInteger('jenis_barang_id')->nullable()->after('lokasi_id');
            $table->foreign('jenis_barang_id')->references('id')->on('master_jenis_barang')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {
            $table->dropForeign(['jenis_barang_id']);
            $table->dropColumn('jenis_barang_id');
        });
    }
};
