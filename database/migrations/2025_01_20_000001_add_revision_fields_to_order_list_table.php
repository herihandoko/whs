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
        Schema::table('order_list', function (Blueprint $table) {
            $table->text('revision_reason')->nullable()->after('cancelled_reason');
        });

        // Update the status enum to include 'revision'
        DB::statement("ALTER TABLE order_list MODIFY COLUMN status ENUM('draft', 'submitted', 'revision', 'processed_to_po', 'processed_to_do', 'outstanding_po', 'completed', 'closed', 'cancelled') NOT NULL DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_list', function (Blueprint $table) {
            $table->dropColumn('revision_reason');
        });

        // Revert the status enum to exclude 'revision'
        DB::statement("ALTER TABLE order_list MODIFY COLUMN status ENUM('draft', 'submitted', 'processed_to_po', 'processed_to_do', 'outstanding_po', 'completed', 'closed', 'cancelled') NOT NULL DEFAULT 'draft'");
    }
};
