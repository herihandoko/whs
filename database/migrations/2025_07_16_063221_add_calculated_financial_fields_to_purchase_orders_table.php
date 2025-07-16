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
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->decimal('calculated_subtotal', 15, 2)->default(0)->after('discount_amount');
            $table->decimal('calculated_discount_total', 15, 2)->default(0)->after('calculated_subtotal');
            $table->decimal('calculated_subtotal_after_discount', 15, 2)->default(0)->after('calculated_discount_total');
            $table->decimal('calculated_ppn_amount', 15, 2)->default(0)->after('calculated_subtotal_after_discount');
            $table->decimal('calculated_grand_total', 15, 2)->default(0)->after('calculated_ppn_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn([
                'calculated_subtotal',
                'calculated_discount_total', 
                'calculated_subtotal_after_discount',
                'calculated_ppn_amount',
                'calculated_grand_total'
            ]);
        });
    }
};
