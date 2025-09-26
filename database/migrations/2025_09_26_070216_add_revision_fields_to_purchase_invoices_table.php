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
        Schema::table('purchase_invoices', function (Blueprint $table) {
            // Revision tracking fields
            $table->unsignedInteger('revisi_no')->default(0)->after('status');
            $table->unsignedBigInteger('original_pi_id')->nullable()->after('revisi_no');
            $table->unsignedBigInteger('revised_by')->nullable()->after('original_pi_id');
            $table->timestamp('revised_at')->nullable()->after('revised_by');
            $table->text('revision_reason')->nullable()->after('revised_at');

            // Foreign key constraints
            $table->foreign('original_pi_id')->references('id')->on('purchase_invoices')->onDelete('set null');
            $table->foreign('revised_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_invoices', function (Blueprint $table) {
            $table->dropForeign(['original_pi_id']);
            $table->dropForeign(['revised_by']);
            $table->dropColumn([
                'revisi_no',
                'original_pi_id',
                'revised_by',
                'revised_at',
                'revision_reason'
            ]);
        });
    }
};
