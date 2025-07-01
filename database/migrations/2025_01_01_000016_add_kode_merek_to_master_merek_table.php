<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // Drop existing table if exists
        Schema::dropIfExists('master_merek');

        // Create new table with kode_merek column
        Schema::create('master_merek', function (Blueprint $table) {
            $table->id();
            $table->string('kode_merek', 50)->unique();
            $table->string('nama_merek', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('master_merek');
    }
};
