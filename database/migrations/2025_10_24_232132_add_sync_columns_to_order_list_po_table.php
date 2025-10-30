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
        Schema::table('order_list_po', function (Blueprint $table) {
            $table->boolean('is_offline_created')->default(0)->after('updated_at');
            $table->enum('sync_status', ['pending', 'synced', 'conflict'])->nullable()->after('is_offline_created');
            $table->timestamp('created_at_sync')->nullable()->after('sync_status');
            $table->timestamp('updated_at_sync')->nullable()->after('created_at_sync');
            $table->string('sync_hash', 255)->nullable()->after('updated_at_sync');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_list_po', function (Blueprint $table) {
            $table->dropColumn([
                'is_offline_created',
                'sync_status',
                'created_at_sync',
                'updated_at_sync',
                'sync_hash'
            ]);
        });
    }
};
