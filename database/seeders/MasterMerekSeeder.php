<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterMerek;

class MasterMerekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $merekData = [
            [
                'kode_merek' => 'KOM',
                'nama_merek' => 'KOMATSU',
                'created_by' => 1
            ],
            [
                'kode_merek' => 'CAT',
                'nama_merek' => 'CATERPILLAR',
                'created_by' => 1
            ],
            [
                'kode_merek' => 'HIT',
                'nama_merek' => 'HITACHI',
                'created_by' => 1
            ],
            [
                'kode_merek' => 'VOL',
                'nama_merek' => 'VOLVO',
                'created_by' => 1
            ],
            [
                'kode_merek' => 'LIE',
                'nama_merek' => 'LIEBHERR',
                'created_by' => 1
            ],
        ];

        foreach ($merekData as $merek) {
            MasterMerek::firstOrCreate(
                ['kode_merek' => $merek['kode_merek']],
                $merek
            );
        }

        $this->command->info('Master Merek seeded successfully!');
    }
} 