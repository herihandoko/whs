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
        Schema::create('master_data_lokasi', function (Blueprint $table) {
            $table->id();
            $table->string('lokasi_nama', 50);
            $table->string('lokasi_initial', 50);
            $table->string('lokasi_kota', 50);
            $table->string('country_supplier', 50);
            $table->string('city_supplier', 50);
            $table->string('province_supplier', 50);
            $table->string('kode_pos', 50);
            $table->text('lokasi_alamat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_data_lokasi');
    }
};
