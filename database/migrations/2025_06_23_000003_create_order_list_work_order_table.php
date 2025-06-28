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
        Schema::create('order_list_work_order', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_list_id');
            $table->unsignedBigInteger('permohonan_barang_id');
            $table->timestamps();
            
            $table->foreign('order_list_id')->references('id')->on('order_list')->onDelete('cascade');
            $table->foreign('permohonan_barang_id')->references('id')->on('permohonan_barang')->onDelete('cascade');
            
            // Ensure unique combination
            $table->unique(['order_list_id', 'permohonan_barang_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_list_work_order');
    }
}; 