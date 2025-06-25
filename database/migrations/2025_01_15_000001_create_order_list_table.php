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
        Schema::create('order_list', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_ol', 50)->unique();
            $table->string('unit_code', 50);
            $table->string('unit_name', 100);
            $table->string('serial_number', 100);
            $table->enum('category', ['urgent', 'normal'])->default('normal');
            $table->enum('status', ['draft', 'submitted', 'processed_to_po', 'outstanding_po', 'closed', 'cancelled'])->default('draft');
            $table->date('tanggal_ol');
            $table->date('masa_aktif');
            $table->text('keterangan')->nullable();
            $table->text('cancelled_reason')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_list');
    }
}; 