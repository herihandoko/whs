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
        Schema::create('goods_receipt_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('goods_receipt_id');
            $table->unsignedBigInteger('delivery_order_detail_id');
            $table->unsignedBigInteger('purchase_order_detail_id');
            $table->unsignedBigInteger('sparepart_id');
            $table->string('nomor_part', 100);
            $table->string('nama_part', 255);
            $table->string('nama_merek', 100)->nullable();
            $table->unsignedBigInteger('satuan_id');
            $table->integer('qty_ordered')->default(0);
            $table->integer('qty_delivered')->default(0);
            $table->integer('qty_received')->default(0);
            $table->integer('qty_inspected')->default(0);
            $table->integer('qty_accepted')->default(0);
            $table->integer('qty_rejected')->default(0);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2)->default(0);
            $table->enum('inspection_status', ['pending', 'passed', 'failed', 'partial'])->default('pending');
            $table->text('inspection_notes')->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign Keys
            $table->foreign('goods_receipt_id')->references('id')->on('goods_receipts')->onDelete('cascade');
            $table->foreign('delivery_order_detail_id')->references('id')->on('delivery_order_details')->onDelete('restrict');
            $table->foreign('purchase_order_detail_id')->references('id')->on('purchase_order_details')->onDelete('restrict');
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('restrict');
            $table->foreign('satuan_id')->references('id')->on('master_satuan')->onDelete('restrict');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
            
            // Indexes
            $table->index(['goods_receipt_id', 'sparepart_id']);
            $table->index(['inspection_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goods_receipt_details');
    }
};
