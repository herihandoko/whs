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
        Schema::table('purchase_order_biaya_tambahan', function (Blueprint $table) {
            $table->boolean('is_offline_created')->default(false);
            $table->enum('sync_status', ['pending', 'synced', 'conflict'])->nullable();
            $table->timestamp('created_at_sync')->nullable();
            $table->timestamp('updated_at_sync')->nullable();
            $table->string('sync_hash')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_order_biaya_tambahan', function (Blueprint $table) {
            $table->dropColumn(['is_offline_created', 'sync_status', 'created_at_sync', 'updated_at_sync', 'sync_hash']);
        });
    }
};
