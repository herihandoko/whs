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
        // Update status enum to remove acknowledged status
        DB::statement("ALTER TABLE permohonan_barang MODIFY COLUMN status ENUM('draft', 'submitted', 'approved', 'rejected', 'cancelled') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert status enum to include acknowledged status
        DB::statement("ALTER TABLE permohonan_barang MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'approved', 'rejected', 'cancelled') DEFAULT 'draft'");
    }
};
