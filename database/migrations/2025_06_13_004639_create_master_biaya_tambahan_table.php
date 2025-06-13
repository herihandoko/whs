<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('master_biaya_tambahan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_biaya', 150);
            $table->string('kode_biaya', 50)->unique();
            $table->text('deskripsi')->nullable();
            $table->decimal('nominal', 15, 2)->default(0.00);
            $table->string('satuan', 50)->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('master_biaya_tambahan');
    }
};
