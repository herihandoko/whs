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
        // Drop foreign key constraints if they exist
        Schema::table('master_sparepart', function (Blueprint $table) {
            // Check and drop foreign keys only if they exist
            $foreignKeys = $this->getForeignKeys('master_sparepart');
            
            if (in_array('master_sparepart_merek_id_foreign', $foreignKeys)) {
                $table->dropForeign(['merek_id']);
            }
            if (in_array('master_sparepart_jenis_id_foreign', $foreignKeys)) {
                $table->dropForeign(['jenis_id']);
            }
            if (in_array('master_sparepart_kelompok_id_foreign', $foreignKeys)) {
                $table->dropForeign(['kelompok_id']);
            }
            if (in_array('master_sparepart_supplier_id_foreign', $foreignKeys)) {
                $table->dropForeign(['supplier_id']);
            }
            if (in_array('master_sparepart_satuan_id_foreign', $foreignKeys)) {
                $table->dropForeign(['satuan_id']);
            }
            if (in_array('master_sparepart_created_by_foreign', $foreignKeys)) {
                $table->dropForeign(['created_by']);
            }
            if (in_array('master_sparepart_updated_by_foreign', $foreignKeys)) {
                $table->dropForeign(['updated_by']);
            }
            if (in_array('master_sparepart_deleted_by_foreign', $foreignKeys)) {
                $table->dropForeign(['deleted_by']);
            }
        });

        // Recreate foreign key constraints
        Schema::table('master_sparepart', function (Blueprint $table) {
            $table->foreign('merek_id')->references('id')->on('master_merek');
            $table->foreign('jenis_id')->references('id')->on('master_jenis_barang');
            $table->foreign('kelompok_id')->references('id')->on('master_kelompok');
            $table->foreign('supplier_id')->references('id')->on('master_supplier');
            $table->foreign('satuan_id')->references('id')->on('master_satuan');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('deleted_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_sparepart', function (Blueprint $table) {
            $table->dropForeign(['merek_id']);
            $table->dropForeign(['jenis_id']);
            $table->dropForeign(['kelompok_id']);
            $table->dropForeign(['supplier_id']);
            $table->dropForeign(['satuan_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
            $table->dropForeign(['deleted_by']);
        });
    }

    /**
     * Get foreign key names for a table
     */
    private function getForeignKeys($tableName)
    {
        $foreignKeys = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.TABLE_CONSTRAINTS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = ? 
            AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ", [$tableName]);
        
        return array_column($foreignKeys, 'CONSTRAINT_NAME');
    }
};
