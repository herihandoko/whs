<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterStatusOrderList;

class MasterStatusOrderListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statusOrderListData = [
            [
                'status_name' => 'DRAFT',
                'description' => 'Status draft untuk order list yang masih dalam penyusunan',
                'created_by' => 1
            ],
            [
                'status_name' => 'SUBMITTED',
                'description' => 'Status submitted untuk order list yang sudah diajukan',
                'created_by' => 1
            ],
            [
                'status_name' => 'PROCESSED TO PO',
                'description' => 'Status processed to PO untuk order list yang sudah diproses menjadi PO',
                'created_by' => 1
            ],
            [
                'status_name' => 'OUTSTANDING PO',
                'description' => 'Status outstanding PO untuk order list yang masih dalam proses PO',
                'created_by' => 1
            ],
            [
                'status_name' => 'CLOSED',
                'description' => 'Status closed untuk order list yang sudah selesai',
                'created_by' => 1
            ],
        ];

        foreach ($statusOrderListData as $status) {
            MasterStatusOrderList::firstOrCreate(
                ['status_name' => $status['status_name']],
                $status
            );
        }

        $this->command->info('Master Status Order List seeded successfully!');
    }
} 