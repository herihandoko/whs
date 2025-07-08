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
        Schema::create('item_group_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_group_id');
            $table->unsignedBigInteger('sparepart_id');
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->foreign('item_group_id')->references('id')->on('item_groups')->onDelete('cascade');
            $table->foreign('sparepart_id')->references('id')->on('master_sparepart')->onDelete('cascade');
            $table->unique(['item_group_id', 'sparepart_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_group_items');
    }
};
