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
        Schema::table('goods_receipts', function (Blueprint $table) {
            // Make purchase_order_id nullable (for DO-based GR)
            $table->unsignedBigInteger('purchase_order_id')->nullable()->change();
            
            // Make supplier_id nullable (for DO-based GR)
            $table->unsignedBigInteger('supplier_id')->nullable()->change();
            
            // Make supplier_name nullable (for DO-based GR)
            $table->string('supplier_name', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goods_receipts', function (Blueprint $table) {
            // Revert purchase_order_id to not nullable
            $table->unsignedBigInteger('purchase_order_id')->nullable(false)->change();
            
            // Revert supplier_id to not nullable
            $table->unsignedBigInteger('supplier_id')->nullable(false)->change();
            
            // Revert supplier_name to not nullable
            $table->string('supplier_name', 100)->nullable(false)->change();
        });
    }
};
