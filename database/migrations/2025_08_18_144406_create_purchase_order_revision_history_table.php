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
        Schema::create('purchase_order_revision_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_order_id');
            $table->unsignedInteger('revisi_no');
            $table->unsignedBigInteger('sparepart_id');
            $table->string('nomor_part', 50);
            $table->string('nama_part', 255);
            $table->string('nama_merek', 100);
            $table->integer('qty_requested');
            $table->integer('qty_ordered_before');
            $table->integer('qty_ordered_after');
            $table->decimal('unit_price_before', 15, 2);
            $table->decimal('unit_price_after', 15, 2);
            $table->decimal('total_price_before', 15, 2);
            $table->decimal('total_price_after', 15, 2);
            $table->text('revision_reason')->nullable();
            $table->unsignedBigInteger('revised_by');
            $table->timestamp('revised_at');
            $table->timestamps();
            
            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')->onDelete('cascade');
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('restrict');
            $table->foreign('revised_by')->references('id')->on('users')->onDelete('restrict');
            
            $table->index(['purchase_order_id', 'revisi_no'], 'po_revision_history_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_revision_history');
    }
};
