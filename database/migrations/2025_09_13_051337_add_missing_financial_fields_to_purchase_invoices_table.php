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
        Schema::table('purchase_invoices', function (Blueprint $table) {
            // Add missing financial fields to match PO structure
            $table->decimal('ppn_percentage', 5, 2)->default(0)->after('tax_percentage');
            $table->decimal('ppn_amount', 15, 2)->default(0)->after('ppn_percentage');
            $table->decimal('pph23_percentage', 5, 2)->default(0)->after('ppn_amount');
            $table->decimal('pph23_amount', 15, 2)->default(0)->after('pph23_percentage');
            $table->decimal('subtotal_after_discount', 15, 2)->default(0)->after('pph23_amount');
            $table->decimal('biaya_tambahan_total', 15, 2)->default(0)->after('subtotal_after_discount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_invoices', function (Blueprint $table) {
            $table->dropColumn([
                'ppn_percentage',
                'ppn_amount',
                'pph23_percentage',
                'pph23_amount',
                'subtotal_after_discount',
                'biaya_tambahan_total'
            ]);
        });
    }
};