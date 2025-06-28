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
        Schema::table('permohonan_barang', function (Blueprint $table) {
            $table->enum('status', ['draft', 'submitted', 'approved', 'closed', 'cancelled'])->default('draft')->after('approved_at');
            $table->text('cancelled_reason')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan_barang', function (Blueprint $table) {
            $table->dropColumn(['status', 'cancelled_reason']);
        });
    }
};
