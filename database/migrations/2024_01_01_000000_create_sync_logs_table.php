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
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('sync_type', ['master_data', 'transaction', 'inventory']);
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id');
            $table->enum('action', ['create', 'update', 'delete', 'sync']);
            $table->enum('status', ['pending', 'success', 'failed', 'conflict'])->default('pending');
            $table->enum('sync_direction', ['ho_to_site', 'site_to_ho', 'bidirectional']);
            $table->json('data_payload');
            $table->text('error_message')->nullable();
            $table->timestamp('sync_timestamp')->nullable();
            $table->unsignedBigInteger('site_id')->nullable();
            $table->unsignedBigInteger('ho_id')->nullable();
            $table->timestamps();

            $table->index(['sync_type', 'status']);
            $table->index(['entity_type', 'entity_id']);
            $table->index(['sync_direction', 'status']);
            $table->index('sync_timestamp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
    }
};
