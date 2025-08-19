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
        // Update existing status values to 'submitted' for non-draft statuses
        DB::statement("UPDATE goods_receipts SET status = 'submitted' WHERE status NOT IN ('draft', 'submitted')");
        
        // Update status enum to only include draft and submitted
        DB::statement("ALTER TABLE goods_receipts MODIFY COLUMN status ENUM('draft', 'submitted') DEFAULT 'draft'");

        // Update goods_receipt_details table
        Schema::table('goods_receipt_details', function (Blueprint $table) {
            // Remove inspection and rejection related fields
            $table->dropColumn([
                'qty_inspected',
                'qty_accepted',
                'qty_rejected',
                'inspection_status',
                'inspection_notes'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add fields to goods_receipts table
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('acknowledged_by')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->unsignedBigInteger('received_by')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->text('inspection_notes')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('acknowledged_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('rejected_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('received_by')->references('id')->on('users')->onDelete('set null');
        });

        // Restore original status enum
        DB::statement("ALTER TABLE goods_receipts MODIFY COLUMN status ENUM('draft', 'submitted', 'acknowledged', 'approved', 'rejected', 'inspected', 'received', 'closed', 'cancelled') DEFAULT 'draft'");

        // Re-add fields to goods_receipt_details table
        Schema::table('goods_receipt_details', function (Blueprint $table) {
            $table->integer('qty_inspected')->default(0);
            $table->integer('qty_accepted')->default(0);
            $table->integer('qty_rejected')->default(0);
            $table->enum('inspection_status', ['pending', 'passed', 'failed', 'partial'])->default('pending');
            $table->text('inspection_notes')->nullable();
        });
    }
};
