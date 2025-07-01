<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('master_sparepart', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_part', 50)->unique();
            $table->string('nama_part', 50);
            $table->string('ukuran_sparepart', 50)->nullable();
            $table->text('description_sparepart')->nullable();
            $table->unsignedBigInteger('merek_id');
            $table->unsignedBigInteger('jenis_id');
            $table->unsignedBigInteger('kelompok_id');
            $table->unsignedBigInteger('supplier_id');
            $table->integer('peringatan_stock');
            $table->unsignedBigInteger('satuan_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_sparepart');
    }
}; 