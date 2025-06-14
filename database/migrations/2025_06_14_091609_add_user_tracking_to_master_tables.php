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
        // Master Biaya Tambahan
        Schema::table('master_biaya_tambahan', function (Blueprint $table) {
            if (!Schema::hasColumn('master_biaya_tambahan', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable();
            }
            if (!Schema::hasColumn('master_biaya_tambahan', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable();
            }
            if (!Schema::hasColumn('master_biaya_tambahan', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable();
            }
        });

        // Master Lokasi
        Schema::table('master_data_lokasi', function (Blueprint $table) {
            if (!Schema::hasColumn('master_data_lokasi', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable();
            }
            if (!Schema::hasColumn('master_data_lokasi', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable();
            }
            if (!Schema::hasColumn('master_data_lokasi', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable();
            }
        });

        // Master Jenis Barang
        Schema::table('master_jenis_barang', function (Blueprint $table) {
            if (!Schema::hasColumn('master_jenis_barang', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable();
            }
            if (!Schema::hasColumn('master_jenis_barang', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable();
            }
            if (!Schema::hasColumn('master_jenis_barang', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable();
            }
        });

        // Master Merek
        Schema::table('master_merek', function (Blueprint $table) {
            if (!Schema::hasColumn('master_merek', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable();
            }
            if (!Schema::hasColumn('master_merek', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable();
            }
            if (!Schema::hasColumn('master_merek', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable();
            }
        });

        // Master Jenis Unit
        Schema::table('master_jenis_unit', function (Blueprint $table) {
            if (!Schema::hasColumn('master_jenis_unit', 'deleted_by')) {
                $table->unsignedBigInteger('deleted_by')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Master Biaya Tambahan
        Schema::table('master_biaya_tambahan', function (Blueprint $table) {
            if (Schema::hasColumn('master_biaya_tambahan', 'created_by')) {
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('master_biaya_tambahan', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('master_biaya_tambahan', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
        });

        // Master Lokasi
        Schema::table('master_data_lokasi', function (Blueprint $table) {
            if (Schema::hasColumn('master_data_lokasi', 'created_by')) {
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('master_data_lokasi', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('master_data_lokasi', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
        });

        // Master Jenis Barang
        Schema::table('master_jenis_barang', function (Blueprint $table) {
            if (Schema::hasColumn('master_jenis_barang', 'created_by')) {
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('master_jenis_barang', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('master_jenis_barang', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
        });

        // Master Merek
        Schema::table('master_merek', function (Blueprint $table) {
            if (Schema::hasColumn('master_merek', 'created_by')) {
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('master_merek', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('master_merek', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
        });

        // Master Jenis Unit
        Schema::table('master_jenis_unit', function (Blueprint $table) {
            if (Schema::hasColumn('master_jenis_unit', 'deleted_by')) {
                $table->dropColumn('deleted_by');
            }
        });
    }
};
