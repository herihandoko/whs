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
        Schema::table('delivery_order_details', function (Blueprint $table) {
            $table->unsignedBigInteger('order_list_detail_id')->nullable()->after('delivery_order_id');
            $table->foreign('order_list_detail_id')->references('id')->on('order_list_detail')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_order_details', function (Blueprint $table) {
            $table->dropForeign(['order_list_detail_id']);
            $table->dropColumn('order_list_detail_id');
        });
    }
};
