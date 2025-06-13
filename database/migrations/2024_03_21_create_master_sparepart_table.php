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
            $table->foreignId('merek_id')->constrained('master_merek');
            $table->foreignId('jenis_id')->constrained('master_jenis_barang');
            $table->foreignId('kelompok_id')->constrained('master_kelompok');
            $table->foreignId('supplier_id')->constrained('master_supplier');
            $table->integer('peringatan_stock');
            $table->foreignId('satuan_id')->constrained('master_satuan');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_sparepart');
    }
}; 