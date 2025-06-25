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
        Schema::create('order_list_po', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_list_id');
            $table->unsignedBigInteger('order_list_detail_id');
            $table->string('nomor_po', 50);
            $table->string('supplier_name', 100);
            $table->integer('qty_po');
            $table->timestamps();
            
            $table->foreign('order_list_id')->references('id')->on('order_list')->onDelete('cascade');
            $table->foreign('order_list_detail_id')->references('id')->on('order_list_detail')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_list_po');
    }
}; 