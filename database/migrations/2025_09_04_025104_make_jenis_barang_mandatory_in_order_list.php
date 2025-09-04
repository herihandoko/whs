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
        Schema::table('order_list', function (Blueprint $table) {
            // Make jenis_barang field mandatory (NOT NULL)
            $table->string('jenis_barang', 100)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_list', function (Blueprint $table) {
            // Make jenis_barang field optional (nullable) again
            $table->string('jenis_barang', 100)->nullable()->change();
        });
    }
};
