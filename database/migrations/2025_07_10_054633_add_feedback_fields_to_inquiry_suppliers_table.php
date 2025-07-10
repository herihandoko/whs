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
        Schema::table('inquiry_suppliers', function (Blueprint $table) {
            $table->string('brand')->nullable()->after('lokasi_id');
            $table->decimal('price', 15, 2)->nullable()->after('brand');
            $table->integer('stock')->nullable()->after('price');
            $table->decimal('weight', 10, 2)->nullable()->after('stock');
            $table->string('location')->nullable()->after('weight');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiry_suppliers', function (Blueprint $table) {
            $table->dropColumn(['brand', 'price', 'stock', 'weight', 'location']);
        });
    }
};
