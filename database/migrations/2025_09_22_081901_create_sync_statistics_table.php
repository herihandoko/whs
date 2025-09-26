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
        Schema::create('sync_statistics', function (Blueprint $table) {
            $table->id();
            $table->enum('sync_type', ['master_data', 'transaction', 'inventory']);
            $table->enum('sync_direction', ['ho_to_site', 'site_to_ho', 'bidirectional']);
            $table->unsignedBigInteger('site_id')->nullable();
            $table->date('sync_date');
            $table->integer('total_records')->default(0);
            $table->integer('successful_records')->default(0);
            $table->integer('failed_records')->default(0);
            $table->integer('conflict_records')->default(0);
            $table->decimal('success_rate', 5, 2)->default(0.00);
            $table->integer('avg_duration_seconds')->default(0);
            $table->integer('max_duration_seconds')->default(0);
            $table->integer('min_duration_seconds')->default(0);
            $table->timestamps();

            $table->index(['sync_type', 'sync_direction']);
            $table->index(['site_id', 'sync_date']);
            $table->index('sync_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sync_statistics');
    }
};
