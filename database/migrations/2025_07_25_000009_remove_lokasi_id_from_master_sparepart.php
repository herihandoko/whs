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
            // Drop foreign key constraint first
            $table->dropForeign(['lokasi_id']);
            
            // Drop the column
            $table->dropColumn('lokasi_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_sparepart', function (Blueprint $table) {
            // Add the column back
            $table->unsignedBigInteger('lokasi_id')->nullable()->after('id');
            
            // Add foreign key constraint back
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });
    }
}; 