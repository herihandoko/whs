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
        // Update collation for kode_unit field in master_unit table
        DB::statement('ALTER TABLE master_unit MODIFY kode_unit VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');
        
        // Also update nama_unit field to be consistent
        DB::statement('ALTER TABLE master_unit MODIFY nama_unit VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');
        
        // Update serial_number field as well
        DB::statement('ALTER TABLE master_unit MODIFY serial_number VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to utf8mb4_unicode_ci if needed
        DB::statement('ALTER TABLE master_unit MODIFY kode_unit VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        DB::statement('ALTER TABLE master_unit MODIFY nama_unit VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        DB::statement('ALTER TABLE master_unit MODIFY serial_number VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }
};
