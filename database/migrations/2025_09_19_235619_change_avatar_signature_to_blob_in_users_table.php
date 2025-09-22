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
            // Change avatar and signature to LONGBLOB for storing binary data
            $table->longText('avatar')->nullable()->change();
            $table->longText('signature')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert back to string fields
            $table->string('avatar')->nullable()->change();
            $table->string('signature')->nullable()->change();
        });
    }
};
