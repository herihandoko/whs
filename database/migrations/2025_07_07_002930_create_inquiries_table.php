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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_inquiry')->unique();
            $table->date('tanggal_inquiry');
            $table->enum('category', ['urgent', 'normal']);
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('lokasi_id');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('restrict');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
