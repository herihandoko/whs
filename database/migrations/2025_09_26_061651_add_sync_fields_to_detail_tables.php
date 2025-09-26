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
        // Add sync fields to detail tables that use HasSync trait
        $detailTables = [
            'order_list_detail',
            'purchase_order_details',
            'delivery_order_details',
            'stock_opname_details'
        ];

        foreach ($detailTables as $table) {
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
        // Remove sync fields from detail tables
        $detailTables = [
            'order_list_detail',
            'purchase_order_details',
            'delivery_order_details',
            'stock_opname_details'
        ];

        foreach ($detailTables as $table) {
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
