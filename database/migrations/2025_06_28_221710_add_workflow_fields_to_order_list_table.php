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
        // Update status enum to remove workflow statuses
        DB::statement("ALTER TABLE order_list MODIFY COLUMN status ENUM('draft', 'processed_to_po', 'outstanding_po', 'closed', 'cancelled') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert status enum to include workflow statuses
        DB::statement("ALTER TABLE order_list MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'processed_to_po', 'outstanding_po', 'closed', 'cancelled') DEFAULT 'draft'");
    }
};
