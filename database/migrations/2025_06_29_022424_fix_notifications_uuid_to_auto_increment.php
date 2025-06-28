<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop existing table and recreate with auto-increment ID
        Schema::dropIfExists('notifications');
        
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('message')->nullable();
            $table->unsignedBigInteger('lokasi_id')->nullable();
            $table->string('type');
            $table->unsignedBigInteger('permohonan_barang_id')->nullable();
            $table->string('action')->nullable();
            $table->morphs('notifiable');
            $table->json('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
            $table->foreign('permohonan_barang_id')->references('id')->on('permohonan_barang')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
