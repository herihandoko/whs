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
        // Add 'acknowledged' to the status enum
        DB::statement("ALTER TABLE permohonan_barang MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'approved', 'rejected', 'cancelled')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'acknowledged' from the status enum
        DB::statement("ALTER TABLE permohonan_barang MODIFY COLUMN status ENUM('draft', 'submitted', 'approved', 'rejected', 'cancelled')");
    }
};
