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
            // Drop the old column
            $table->dropColumn('pph23_amount');
            
            // Add the new column
            $table->decimal('pph23_percentage', 8, 2)->default(0)->after('ppn_percentage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            // Drop the new column
            $table->dropColumn('pph23_percentage');
            
            // Add back the old column
            $table->decimal('pph23_amount', 15, 2)->default(0)->after('ppn_percentage');
        });
    }
};
