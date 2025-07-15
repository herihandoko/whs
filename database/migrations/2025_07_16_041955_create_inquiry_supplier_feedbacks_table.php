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
        Schema::create('inquiry_supplier_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inquiry_id');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('inquiry_detail_id'); // Reference to inquiry_details
            $table->string('brand')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->integer('stock')->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->string('location')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('inquiry_id')->references('id')->on('inquiries')->onDelete('cascade');
            $table->foreign('supplier_id')->references('id')->on('master_supplier')->onDelete('cascade');
            $table->foreign('inquiry_detail_id')->references('id')->on('inquiry_details')->onDelete('cascade');
            
            // Index untuk performa query
            $table->index(['inquiry_id', 'supplier_id', 'inquiry_detail_id'], 'inquiry_feedback_composite_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry_supplier_feedbacks');
    }
};
