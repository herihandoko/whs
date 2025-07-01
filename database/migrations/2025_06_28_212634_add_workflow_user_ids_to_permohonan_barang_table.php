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
            $table->unsignedBigInteger('requested_by_user_id')->nullable()->after('requested_by');
            $table->unsignedBigInteger('acknowledged_by_user_id')->nullable()->after('acknowledged_by');
            $table->unsignedBigInteger('approved_by_user_id')->nullable()->after('approved_by');
            
            $table->foreign('requested_by_user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('acknowledged_by_user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan_barang', function (Blueprint $table) {
            $table->dropForeign(['requested_by_user_id']);
            $table->dropForeign(['acknowledged_by_user_id']);
            $table->dropForeign(['approved_by_user_id']);
            
            $table->dropColumn(['requested_by_user_id', 'acknowledged_by_user_id', 'approved_by_user_id']);
        });
    }
};
