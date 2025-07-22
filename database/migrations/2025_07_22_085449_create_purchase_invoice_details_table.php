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
        Schema::create('purchase_invoice_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_invoice_id');
            $table->unsignedBigInteger('purchase_order_detail_id')->nullable();
            $table->unsignedBigInteger('delivery_order_detail_id')->nullable();
            $table->unsignedBigInteger('goods_receipt_detail_id')->nullable();
            $table->unsignedBigInteger('sparepart_id')->nullable();
            $table->string('nomor_part', 50)->nullable();
            $table->string('nama_part', 255)->nullable();
            $table->string('nama_merek', 100)->nullable();
            $table->unsignedBigInteger('satuan_id')->nullable();
            $table->integer('qty_invoiced')->default(0);
            $table->integer('qty_received')->default(0);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('tax_percentage', 5, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('purchase_invoice_id')->references('id')->on('purchase_invoices')->onDelete('cascade');
            $table->foreign('purchase_order_detail_id')->references('id')->on('purchase_order_details')->onDelete('set null');
            $table->foreign('delivery_order_detail_id')->references('id')->on('delivery_order_details')->onDelete('set null');
            $table->foreign('goods_receipt_detail_id')->references('id')->on('goods_receipt_details')->onDelete('set null');
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('set null');
            $table->foreign('satuan_id')->references('id')->on('master_satuan')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_invoice_details');
    }
};
