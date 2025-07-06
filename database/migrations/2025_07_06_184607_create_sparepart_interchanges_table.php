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
        Schema::create('sparepart_interchanges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sparepart_id'); // sparepart utama
            $table->unsignedBigInteger('interchange_id'); // sparepart pengganti
            $table->timestamps();

            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('cascade');
            $table->foreign('interchange_id')->references('id')->on('master_sparepart')->onDelete('cascade');
            $table->unique(['sparepart_id', 'interchange_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sparepart_interchanges');
    }
};
