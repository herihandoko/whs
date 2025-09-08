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
        Schema::table('order_list_po', function (Blueprint $table) {
            $table->date('tanggal_po')->nullable()->after('qty_po');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_list_po', function (Blueprint $table) {
            $table->dropColumn('tanggal_po');
        });
    }
};
