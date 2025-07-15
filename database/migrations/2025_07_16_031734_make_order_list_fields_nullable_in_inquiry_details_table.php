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
        Schema::table('inquiry_details', function (Blueprint $table) {
            $table->unsignedBigInteger('order_list_id')->nullable()->change();
            $table->unsignedBigInteger('order_list_detail_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiry_details', function (Blueprint $table) {
            $table->unsignedBigInteger('order_list_id')->nullable(false)->change();
            $table->unsignedBigInteger('order_list_detail_id')->nullable(false)->change();
        });
    }
};
