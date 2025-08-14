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
        Schema::table('order_list_detail', function (Blueprint $table) {
            $table->boolean('is_non_inventory')->default(false)->after('keterangan');
            $table->string('manual_nomor_part', 50)->nullable()->after('is_non_inventory');
            $table->string('manual_nama_part', 255)->nullable()->after('manual_nomor_part');
            $table->string('manual_nama_merek', 100)->nullable()->after('manual_nama_part');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_list_detail', function (Blueprint $table) {
            $table->dropColumn([
                'is_non_inventory',
                'manual_nomor_part',
                'manual_nama_part',
                'manual_nama_merek'
            ]);
        });
    }
};
