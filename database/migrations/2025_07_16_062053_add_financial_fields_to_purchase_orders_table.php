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
            $table->text('remarks')->nullable()->after('keterangan');
            $table->text('payment_remarks')->nullable()->after('remarks');
            $table->decimal('ppn_percentage', 5, 2)->default(0)->after('payment_remarks'); // PPN (%)
            $table->decimal('pph23_amount', 15, 2)->default(0)->after('ppn_percentage'); // PPH23
            $table->decimal('discount_percentage', 5, 2)->default(0)->after('pph23_amount'); // Discount (%)
            $table->decimal('discount_amount', 15, 2)->default(0)->after('discount_percentage'); // Discount Amount
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn([
                'remarks',
                'payment_remarks', 
                'ppn_percentage',
                'pph23_amount',
                'discount_percentage',
                'discount_amount'
            ]);
        });
    }
};
