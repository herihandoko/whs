<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateLokasiIdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update permohonan_barang with lokasi_id based on created_by user's location
        DB::statement("
            UPDATE permohonan_barang 
            SET lokasi_id = (
                SELECT id_lokasi 
                FROM users 
                WHERE users.id = permohonan_barang.created_by
            )
            WHERE created_by IS NOT NULL
        ");

        // Update order_list with lokasi_id based on created_by user's location
        DB::statement("
            UPDATE order_list 
            SET lokasi_id = (
                SELECT id_lokasi 
                FROM users 
                WHERE users.id = order_list.created_by
            )
            WHERE created_by IS NOT NULL
        ");

        // Update purchase_orders with lokasi_id based on created_by user's location
        DB::statement("
            UPDATE purchase_orders 
            SET lokasi_id = (
                SELECT id_lokasi 
                FROM users 
                WHERE users.id = purchase_orders.created_by
            )
            WHERE created_by IS NOT NULL
        ");

        // Update master_sparepart with lokasi_id based on created_by user's location
        DB::statement("
            UPDATE master_sparepart 
            SET lokasi_id = (
                SELECT id_lokasi 
                FROM users 
                WHERE users.id = master_sparepart.created_by
            )
            WHERE created_by IS NOT NULL
        ");

        // Update activity_log with lokasi_id based on causer_id user's location
        DB::statement("
            UPDATE activity_log 
            SET lokasi_id = (
                SELECT id_lokasi 
                FROM users 
                WHERE users.id = activity_log.causer_id
            )
            WHERE causer_id IS NOT NULL
        ");

        // Update notifications with lokasi_id based on notifiable_id user's location
        DB::statement("
            UPDATE notifications 
            SET lokasi_id = (
                SELECT id_lokasi 
                FROM users 
                WHERE users.id = notifications.notifiable_id
            )
            WHERE notifiable_id IS NOT NULL
        ");

        $this->command->info('Lokasi ID updated for all operational tables!');
    }
} 