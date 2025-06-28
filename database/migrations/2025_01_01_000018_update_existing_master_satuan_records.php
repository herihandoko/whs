<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // Update existing records with default kode_satuan
        $records = DB::table('master_satuan')->whereNull('kode_satuan')->get();
        foreach ($records as $record) {
            DB::table('master_satuan')
                ->where('id', $record->id)
                ->update([
                    'kode_satuan' => 'SAT' . str_pad($record->id, 4, '0', STR_PAD_LEFT)
                ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // No need to revert as this is just data update
    }
};
