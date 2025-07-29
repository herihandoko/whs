<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the foreign key constraint first
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->dropForeign(['delivery_order_id']);
        });
        
        // Modify the column to be nullable
        DB::statement('ALTER TABLE goods_receipts MODIFY delivery_order_id BIGINT UNSIGNED NULL');
        
        // Re-add the foreign key constraint with nullable
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->foreign('delivery_order_id')->references('id')->on('delivery_orders')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the foreign key constraint
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->dropForeign(['delivery_order_id']);
        });
        
        // Make it not nullable again
        DB::statement('ALTER TABLE goods_receipts MODIFY delivery_order_id BIGINT UNSIGNED NOT NULL');
        
        // Re-add the original foreign key constraint
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->foreign('delivery_order_id')->references('id')->on('delivery_orders')->onDelete('restrict');
        });
    }
}; 