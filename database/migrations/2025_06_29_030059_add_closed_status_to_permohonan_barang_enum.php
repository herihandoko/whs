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
        // Update enum to include 'closed' status
        DB::statement("ALTER TABLE permohonan_barang MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'approved', 'rejected', 'cancelled', 'closed')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'closed' from enum
        DB::statement("ALTER TABLE permohonan_barang MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'approved', 'rejected', 'cancelled')");
    }
};
