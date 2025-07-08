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
            $table->dropForeign(['merek_id']);
            $table->dropForeign(['jenis_id']);
            $table->dropForeign(['satuan_id']);
            
            // Drop the columns
            $table->dropColumn(['merek_id', 'jenis_id', 'satuan_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_sparepart', function (Blueprint $table) {
            // Add the columns back
            $table->unsignedBigInteger('merek_id')->nullable();
            $table->unsignedBigInteger('jenis_id')->nullable();
            $table->unsignedBigInteger('satuan_id')->nullable();
            
            // Add foreign key constraints back
            $table->foreign('merek_id')->references('id')->on('master_merek');
            $table->foreign('jenis_id')->references('id')->on('master_jenis_barang');
            $table->foreign('satuan_id')->references('id')->on('master_satuan');
        });
    }
};
