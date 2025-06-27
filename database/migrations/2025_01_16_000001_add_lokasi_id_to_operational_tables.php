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
        // 1. Add lokasi_id to permohonan_barang (Work Order)
        Schema::table('permohonan_barang', function (Blueprint $table) {
            $table->unsignedBigInteger('lokasi_id')->nullable()->after('id');
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });

        // 2. Add lokasi_id to order_list
        Schema::table('order_list', function (Blueprint $table) {
            $table->unsignedBigInteger('lokasi_id')->nullable()->after('id');
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });

        // 3. Add lokasi_id to purchase_orders
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('lokasi_id')->nullable()->after('id');
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });

        // 4. Add lokasi_id to master_sparepart (untuk stok per lokasi)
        Schema::table('master_sparepart', function (Blueprint $table) {
            $table->unsignedBigInteger('lokasi_id')->nullable()->after('id');
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });

        // 5. Add lokasi_id to activity_log
        Schema::table('activity_log', function (Blueprint $table) {
            $table->unsignedBigInteger('lokasi_id')->nullable()->after('id');
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });

        // 6. Add lokasi_id to notifications
        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('lokasi_id')->nullable()->after('id');
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove foreign keys first
        Schema::table('permohonan_barang', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn('lokasi_id');
        });

        Schema::table('order_list', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn('lokasi_id');
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn('lokasi_id');
        });

        Schema::table('master_sparepart', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn('lokasi_id');
        });

        Schema::table('activity_log', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn('lokasi_id');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn('lokasi_id');
        });
    }
}; 