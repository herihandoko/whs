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
        // First, check if the column exists before trying to modify it
        $columns = DB::select("SHOW COLUMNS FROM master_unit");
        $columnNames = array_column($columns, 'Field');

        Schema::table('master_unit', function (Blueprint $table) use ($columnNames) {
            // Drop foreign key constraint if it exists
            if (in_array('kode_merek', $columnNames)) {
                try {
                    $table->dropForeign(['kode_merek']);
                } catch (\Exception $e) {
                    // Foreign key might not exist, continue
                }

                // Drop the kode_merek column
                $table->dropColumn('kode_merek');
            }

            // Add brand_id column if it doesn't exist
            if (!in_array('brand_id', $columnNames)) {
                $table->unsignedBigInteger('brand_id')->nullable()->after('nama_unit');
                $table->foreign('brand_id')->references('id')->on('brands');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = DB::select("SHOW COLUMNS FROM master_unit");
        $columnNames = array_column($columns, 'Field');

        Schema::table('master_unit', function (Blueprint $table) use ($columnNames) {
            // Drop brand_id if it exists
            if (in_array('brand_id', $columnNames)) {
                try {
                    $table->dropForeign(['brand_id']);
                } catch (\Exception $e) {
                    // Foreign key might not exist, continue
                }
                $table->dropColumn('brand_id');
            }

            // Add back kode_merek if it doesn't exist
            if (!in_array('kode_merek', $columnNames)) {
                $table->string('kode_merek', 20)->nullable()->after('nama_unit');
                $table->foreign('kode_merek')->references('kode_merek')->on('master_merek');
            }
        });
    }
};
