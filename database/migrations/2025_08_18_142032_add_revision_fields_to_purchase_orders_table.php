<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            // Revision tracking fields
            $table->unsignedInteger('revision_number')->default(0)->after('status');
            $table->unsignedBigInteger('original_po_id')->nullable()->after('revision_number');
            $table->unsignedBigInteger('revised_by')->nullable()->after('original_po_id');
            $table->timestamp('revised_at')->nullable()->after('revised_by');
            $table->text('revision_reason')->nullable()->after('revised_at');
            
            // Foreign key constraints
            $table->foreign('original_po_id')->references('id')->on('purchase_orders')->onDelete('set null');
            $table->foreign('revised_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropForeign(['original_po_id']);
            $table->dropForeign(['revised_by']);
            $table->dropColumn([
                'revision_number',
                'original_po_id', 
                'revised_by',
                'revised_at',
                'revision_reason'
            ]);
        });
    }
};
