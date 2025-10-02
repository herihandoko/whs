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
        Schema::table('purchase_invoice_details', function (Blueprint $table) {
            // Add PPN and PPH columns for item-level calculation
            $table->decimal('ppn_percentage', 5, 2)->nullable()->after('unit_price')->comment('PPN percentage per item');
            $table->decimal('pph23_percentage', 5, 2)->nullable()->after('ppn_percentage')->comment('PPH23 percentage per item');
            $table->decimal('ppn_amount', 15, 2)->default(0)->after('pph23_percentage')->comment('Calculated PPN amount per item');
            $table->decimal('pph23_amount', 15, 2)->default(0)->after('ppn_amount')->comment('Calculated PPH23 amount per item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_invoice_details', function (Blueprint $table) {
            // Drop the added columns
            $table->dropColumn([
                'ppn_percentage',
                'pph23_percentage', 
                'ppn_amount',
                'pph23_amount'
            ]);
        });
    }
};