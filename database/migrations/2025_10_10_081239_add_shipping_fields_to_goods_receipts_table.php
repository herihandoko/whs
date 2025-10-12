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
            $table->enum('jalur_pengiriman', ['darat', 'laut', 'udara'])->nullable()->after('remarks');
            $table->string('jasa_pengiriman', 100)->nullable()->after('jalur_pengiriman');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->dropColumn(['jalur_pengiriman', 'jasa_pengiriman']);
        });
    }
};
