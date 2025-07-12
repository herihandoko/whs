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
        DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'pending_approval', 'approved', 'rejected', 'processed', 'closed', 'cancelled') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'acknowledged' from the status enum
        DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('draft', 'submitted', 'pending_approval', 'approved', 'rejected', 'processed', 'closed', 'cancelled') DEFAULT 'draft'");
    }
};
