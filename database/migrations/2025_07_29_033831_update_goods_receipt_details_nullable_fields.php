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
        Schema::table('goods_receipt_details', function (Blueprint $table) {
            // Make purchase_order_detail_id nullable (for DO-based GR details)
            $table->unsignedBigInteger('purchase_order_detail_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goods_receipt_details', function (Blueprint $table) {
            // Revert purchase_order_detail_id to not nullable
            $table->unsignedBigInteger('purchase_order_detail_id')->nullable(false)->change();
        });
    }
};
