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
        // Add 'pending_confirmation' to the status enum
        DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'pending_approval', 'approved', 'rejected', 'processed', 'pending_confirmation', 'closed', 'cancelled') DEFAULT 'draft'");
        
        // Add confirmation fields
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('confirmed_by')->nullable()->after('rejected_at');
            $table->timestamp('confirmed_at')->nullable()->after('confirmed_by');
            
            $table->foreign('confirmed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove confirmation fields
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropForeign(['confirmed_by']);
            $table->dropColumn(['confirmed_by', 'confirmed_at']);
        });
        
        // Remove 'pending_confirmation' from the status enum
        DB::statement("ALTER TABLE purchase_orders MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'pending_approval', 'approved', 'rejected', 'processed', 'closed', 'cancelled') DEFAULT 'draft'");
    }
}; 