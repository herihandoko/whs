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
        Schema::table('master_sparepart', function (Blueprint $table) {
            if (!Schema::hasColumn('master_sparepart', 'unit_price')) {
                $table->decimal('unit_price', 15, 2)->nullable()->after('description_sparepart');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_sparepart', function (Blueprint $table) {
            if (Schema::hasColumn('master_sparepart', 'unit_price')) {
                $table->dropColumn('unit_price');
            }
        });
    }
};
