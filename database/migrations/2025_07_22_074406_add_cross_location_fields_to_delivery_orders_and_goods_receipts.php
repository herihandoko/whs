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
        // Add cross-location fields to delivery_orders table
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('sending_lokasi_id')->nullable()->after('lokasi_id');
            $table->unsignedBigInteger('receiving_lokasi_id')->nullable()->after('sending_lokasi_id');
            $table->foreign('sending_lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
            $table->foreign('receiving_lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });

        // Add cross-location fields to goods_receipts table
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->unsignedBigInteger('sending_lokasi_id')->nullable()->after('lokasi_id');
            $table->unsignedBigInteger('receiving_lokasi_id')->nullable()->after('sending_lokasi_id');
            $table->foreign('sending_lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
            $table->foreign('receiving_lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove cross-location fields from goods_receipts table
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->dropForeign(['sending_lokasi_id']);
            $table->dropForeign(['receiving_lokasi_id']);
            $table->dropColumn(['sending_lokasi_id', 'receiving_lokasi_id']);
        });

        // Remove cross-location fields from delivery_orders table
        Schema::table('delivery_orders', function (Blueprint $table) {
            $table->dropForeign(['sending_lokasi_id']);
            $table->dropForeign(['receiving_lokasi_id']);
            $table->dropColumn(['sending_lokasi_id', 'receiving_lokasi_id']);
        });
    }
};
