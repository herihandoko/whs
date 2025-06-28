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
            $table->string('closed_by')->nullable()->after('approved_at');
            $table->timestamp('closed_at')->nullable()->after('closed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan_barang', function (Blueprint $table) {
            $table->dropColumn(['closed_by', 'closed_at']);
        });
    }
};
