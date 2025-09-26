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
        Schema::create('sync_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('site_id')->unique();
            $table->integer('sync_start_hour')->default(0);
            $table->integer('sync_start_minute')->default(0);
            $table->integer('sync_duration_minutes')->default(30);
            $table->boolean('sync_enabled')->default(true);
            $table->json('sync_schedule')->nullable(); // For custom schedules
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('site_id');
            $table->index('sync_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sync_configurations');
    }
};
