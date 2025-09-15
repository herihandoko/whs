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
        Schema::create('order_list_revision_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_list_id');
            $table->unsignedInteger('revision_number');
            $table->unsignedBigInteger('sparepart_id');
            $table->string('nomor_part', 50);
            $table->string('nama_part', 255);
            $table->string('nama_merek', 100)->nullable();
            $table->integer('qty_requested_before');
            $table->integer('qty_requested_after');
            $table->text('revision_reason')->nullable();
            $table->unsignedBigInteger('revised_by');
            $table->timestamp('revised_at');
            $table->timestamps();
            
            $table->foreign('order_list_id')->references('id')->on('order_list')->onDelete('cascade');
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('restrict');
            $table->foreign('revised_by')->references('id')->on('users')->onDelete('restrict');
            
            $table->index(['order_list_id', 'revision_number'], 'ol_revision_history_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_list_revision_history');
    }
};