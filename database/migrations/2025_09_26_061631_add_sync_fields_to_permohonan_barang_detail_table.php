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
        Schema::table('permohonan_barang_detail', function (Blueprint $table) {
            $table->timestamp('created_at_sync')->nullable();
            $table->timestamp('updated_at_sync')->nullable();
            $table->enum('sync_status', ['pending', 'synced', 'conflict'])->default('synced');
            $table->string('sync_hash')->nullable();
            $table->boolean('is_offline_created')->default(false);

            $table->index(['sync_status', 'updated_at_sync']);
            $table->index('is_offline_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan_barang_detail', function (Blueprint $table) {
            $table->dropColumn([
                'created_at_sync',
                'updated_at_sync',
                'sync_status',
                'sync_hash',
                'is_offline_created'
            ]);
        });
    }
};
