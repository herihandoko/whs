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
        Schema::table('master_biaya_tambahan', function (Blueprint $table) {
            $table->dropColumn(['kode_biaya', 'nominal', 'satuan', 'aktif']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_biaya_tambahan', function (Blueprint $table) {
            $table->string('kode_biaya', 50)->nullable();
            $table->decimal('nominal', 15, 2)->default(0);
            $table->string('satuan', 50)->nullable();
            $table->boolean('aktif')->default(1);
        });
    }
};
