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
        Schema::table('order_list', function (Blueprint $table) {
            // Revision tracking fields (only add if not exists)
            if (!Schema::hasColumn('order_list', 'revision_number')) {
                $table->unsignedInteger('revision_number')->default(0)->after('status');
            }
            if (!Schema::hasColumn('order_list', 'original_ol_id')) {
                $table->unsignedBigInteger('original_ol_id')->nullable()->after('revision_number');
            }
            if (!Schema::hasColumn('order_list', 'revised_by')) {
                $table->unsignedBigInteger('revised_by')->nullable()->after('original_ol_id');
            }
            if (!Schema::hasColumn('order_list', 'revised_at')) {
                $table->timestamp('revised_at')->nullable()->after('revised_by');
            }
            
            // Foreign key constraints
            if (!Schema::hasColumn('order_list', 'original_ol_id')) {
                $table->foreign('original_ol_id')->references('id')->on('order_list')->onDelete('set null');
            }
            if (!Schema::hasColumn('order_list', 'revised_by')) {
                $table->foreign('revised_by')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_list', function (Blueprint $table) {
            $table->dropForeign(['original_ol_id']);
            $table->dropForeign(['revised_by']);
            $table->dropColumn([
                'revision_number',
                'original_ol_id', 
                'revised_by',
                'revised_at',
                'revision_reason'
            ]);
        });
    }
};