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
        // Add sync fields to all relevant models
        $tables = [
            'order_list',
            'purchase_orders',
            'delivery_orders',
            'stock_opnames',
            'inventory',
            'permohonan_barang',
            'master_sparepart',
            'master_data_lokasi',
            'master_suppliers',
            'users'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->timestamp('created_at_sync')->nullable();
                    $table->timestamp('updated_at_sync')->nullable();
                    $table->enum('sync_status', ['pending', 'synced', 'conflict'])->default('synced');
                    $table->string('sync_hash')->nullable();
                    $table->boolean('is_offline_created')->default(false);

                    $table->index(['sync_status', 'updated_at_sync']);
                    $table->index('is_offline_created');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'order_list',
            'purchase_orders',
            'delivery_orders',
            'stock_opnames',
            'inventory',
            'permohonan_barang',
            'master_sparepart',
            'master_data_lokasi',
            'master_suppliers',
            'users'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn([
                        'created_at_sync',
                        'updated_at_sync',
                        'sync_status',
                        'sync_hash',
                        'is_offline_created'
                    ]);
                });
            }
        }
    }
};
