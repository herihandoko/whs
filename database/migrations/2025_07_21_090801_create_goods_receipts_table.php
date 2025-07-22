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
        Schema::create('goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_gr', 50)->unique();
            $table->unsignedBigInteger('delivery_order_id');
            $table->unsignedBigInteger('purchase_order_id');
            $table->unsignedBigInteger('supplier_id');
            $table->string('supplier_name', 100);
            $table->string('supplier_address', 255)->nullable();
            $table->string('supplier_phone', 50)->nullable();
            $table->string('supplier_email', 100)->nullable();
            $table->date('tanggal_gr');
            $table->date('tanggal_penerimaan');
            $table->enum('status', [
                'draft', 
                'submitted', 
                'acknowledged', 
                'approved', 
                'rejected', 
                'inspected', 
                'received', 
                'closed', 
                'cancelled'
            ])->default('draft');
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->text('keterangan')->nullable();
            $table->text('remarks')->nullable();
            $table->text('inspection_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('currency', 10)->default('IDR');
            $table->unsignedBigInteger('lokasi_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('acknowledged_by')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->unsignedBigInteger('received_by')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign Keys
            $table->foreign('delivery_order_id')->references('id')->on('delivery_orders')->onDelete('restrict');
            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')->onDelete('restrict');
            $table->foreign('supplier_id')->references('id')->on('master_supplier')->onDelete('restrict');
            $table->foreign('lokasi_id')->references('id')->on('master_data_lokasi')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('acknowledged_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('rejected_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('received_by')->references('id')->on('users')->onDelete('set null');
            
            // Indexes
            $table->index(['status', 'lokasi_id']);
            $table->index(['supplier_id', 'lokasi_id']);
            $table->index(['tanggal_gr', 'lokasi_id']);
            $table->index(['priority', 'lokasi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goods_receipts');
    }
};
