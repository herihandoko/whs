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
        // Add 'processed_to_do' to the status ENUM
        DB::statement("ALTER TABLE order_list MODIFY COLUMN status ENUM('draft', 'submitted', 'processed_to_po', 'processed_to_do', 'outstanding_po', 'closed', 'cancelled') NOT NULL DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'processed_to_do' from the status ENUM
        DB::statement("ALTER TABLE order_list MODIFY COLUMN status ENUM('draft', 'submitted', 'processed_to_po', 'outstanding_po', 'closed', 'cancelled') NOT NULL DEFAULT 'draft'");
    }
};
