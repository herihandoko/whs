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
        Schema::table('purchase_order_details', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['sparepart_id']);
            
            // Make sparepart_id nullable
            $table->unsignedBigInteger('sparepart_id')->nullable()->change();
            
            // Re-add foreign key constraint with nullable
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_order_details', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['sparepart_id']);
            
            // Make sparepart_id not nullable again
            $table->unsignedBigInteger('sparepart_id')->nullable(false)->change();
            
            // Re-add foreign key constraint without nullable
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('restrict');
        });
    }
};
