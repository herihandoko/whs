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
        Schema::create('inquiry_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inquiry_id');
            $table->unsignedBigInteger('order_list_id')->nullable(); // Made nullable
            $table->unsignedBigInteger('order_list_detail_id')->nullable(); // Made nullable
            $table->unsignedBigInteger('sparepart_id');
            $table->integer('qty');
            $table->unsignedBigInteger('satuan_id');
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('lokasi_id');
            $table->timestamps();

            $table->foreign('inquiry_id')->references('id')->on('inquiries')->onDelete('cascade');
            $table->foreign('order_list_id')->references('id')->on('order_list')->onDelete('restrict');
            $table->foreign('order_list_detail_id')->references('id')->on('order_list_detail')->onDelete('restrict');
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('restrict');
            $table->foreign('satuan_id')->references('id')->on('master_satuan')->onDelete('restrict');
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry_details');
    }
};
