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
        Schema::table('master_sparepart', function (Blueprint $table) {
            // Drop foreign key constraints first
            $table->dropForeign(['supplier_id']);
            $table->dropForeign(['kelompok_id']);

            // Drop the columns
            $table->dropColumn(['supplier_id', 'kelompok_id']);

            // Add jenis_barang_id column
            $table->unsignedBigInteger('jenis_barang_id')->after('description_sparepart');
            $table->foreign('jenis_barang_id')->references('id')->on('master_jenis_barang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_sparepart', function (Blueprint $table) {
            // Drop jenis_barang_id
            $table->dropForeign(['jenis_barang_id']);
            $table->dropColumn('jenis_barang_id');

            // Add back supplier_id and kelompok_id
            $table->unsignedBigInteger('supplier_id')->after('description_sparepart');
            $table->unsignedBigInteger('kelompok_id')->after('supplier_id');

            // Add foreign key constraints back
            $table->foreign('supplier_id')->references('id')->on('master_supplier');
            $table->foreign('kelompok_id')->references('id')->on('master_kelompok');
        });
    }
};
