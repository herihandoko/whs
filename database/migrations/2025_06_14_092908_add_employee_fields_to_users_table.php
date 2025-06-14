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
        Schema::table('users', function (Blueprint $table) {
            $table->string('jabatan')->nullable();
            $table->unsignedBigInteger('id_lokasi')->nullable();
            $table->boolean('is_attn')->default(false);
            
            $table->foreign('id_lokasi')
                ->references('id')
                ->on('master_data_lokasi')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_lokasi']);
            $table->dropColumn(['jabatan', 'id_lokasi', 'is_attn']);
        });
    }
};
