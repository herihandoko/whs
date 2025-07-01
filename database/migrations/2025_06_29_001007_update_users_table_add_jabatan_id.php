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
        Schema::table('users', function (Blueprint $table) {
            // Add jabatan_id column
            $table->unsignedBigInteger('jabatan_id')->nullable()->after('jabatan');
            
            // Add foreign key constraint
            $table->foreign('jabatan_id')->references('id')->on('master_jabatan')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop foreign key constraint
            $table->dropForeign(['jabatan_id']);
            
            // Drop jabatan_id column
            $table->dropColumn('jabatan_id');
        });
    }
};
