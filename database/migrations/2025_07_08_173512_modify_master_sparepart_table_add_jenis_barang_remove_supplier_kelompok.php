<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, check if the columns exist before trying to drop them
        $columns = DB::select("SHOW COLUMNS FROM master_sparepart");
        $columnNames = array_column($columns, 'Field');

        Schema::table('master_sparepart', function (Blueprint $table) use ($columnNames) {
            // Drop foreign key constraints if they exist
            if (in_array('supplier_id', $columnNames)) {
                try {
                    $table->dropForeign(['supplier_id']);
                } catch (\Exception $e) {
                    // Foreign key might not exist, continue
                }
            }

            if (in_array('kelompok_id', $columnNames)) {
                try {
                    $table->dropForeign(['kelompok_id']);
                } catch (\Exception $e) {
                    // Foreign key might not exist, continue
                }
            }

            // Drop the columns if they exist
            if (in_array('supplier_id', $columnNames)) {
                $table->dropColumn('supplier_id');
            }

            if (in_array('kelompok_id', $columnNames)) {
                $table->dropColumn('kelompok_id');
            }

            // Add jenis_barang_id column if it doesn't exist
            if (!in_array('jenis_barang_id', $columnNames)) {
                $table->unsignedBigInteger('jenis_barang_id')->nullable()->after('description_sparepart');
                $table->foreign('jenis_barang_id')->references('id')->on('master_jenis_barang');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = DB::select("SHOW COLUMNS FROM master_sparepart");
        $columnNames = array_column($columns, 'Field');

        Schema::table('master_sparepart', function (Blueprint $table) use ($columnNames) {
            // Drop jenis_barang_id if it exists
            if (in_array('jenis_barang_id', $columnNames)) {
                try {
                    $table->dropForeign(['jenis_barang_id']);
                } catch (\Exception $e) {
                    // Foreign key might not exist, continue
                }
                $table->dropColumn('jenis_barang_id');
            }

            // Add back supplier_id and kelompok_id if they don't exist
            if (!in_array('supplier_id', $columnNames)) {
                $table->unsignedBigInteger('supplier_id')->nullable()->after('description_sparepart');
                $table->foreign('supplier_id')->references('id')->on('master_supplier');
            }

            if (!in_array('kelompok_id', $columnNames)) {
                $table->unsignedBigInteger('kelompok_id')->nullable()->after('supplier_id');
                $table->foreign('kelompok_id')->references('id')->on('master_kelompok');
            }
        });
    }
};
