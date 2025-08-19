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
        Schema::create('stock_opname_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stock_opname_id');
            $table->unsignedBigInteger('sparepart_id');
            $table->unsignedBigInteger('inventory_id');
            $table->decimal('system_quantity', 10, 2)->default(0); // Quantity di sistem
            $table->decimal('physical_quantity', 10, 2)->default(0); // Quantity fisik
            $table->decimal('variance', 10, 2)->default(0); // Selisih (physical - system)
            $table->decimal('adjusted_quantity', 10, 2)->nullable(); // Quantity setelah adjustment
            $table->string('unit');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'counted', 'adjusted', 'verified'])->default('pending');
            $table->unsignedBigInteger('counted_by')->nullable();
            $table->timestamp('counted_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->foreign('stock_opname_id')->references('id')->on('stock_opnames')->onDelete('cascade');
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('restrict');
            $table->foreign('inventory_id')->references('id')->on('inventory')->onDelete('restrict');
            $table->foreign('counted_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opname_details');
    }
};
