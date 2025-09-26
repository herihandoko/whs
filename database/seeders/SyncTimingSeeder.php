<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SyncTiming;

class SyncTimingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $syncTimings = [
            [
                'site_id' => 'site-001',
                'sync_start_hour' => 0,
                'sync_start_minute' => 0,
                'sync_duration_minutes' => 30,
                'sync_enabled' => true,
                'description' => 'Site Jakarta - Sync at midnight'
            ],
            [
                'site_id' => 'site-002',
                'sync_start_hour' => 0,
                'sync_start_minute' => 15,
                'sync_duration_minutes' => 30,
                'sync_enabled' => true,
                'description' => 'Site Surabaya - Sync at 00:15'
            ],
            [
                'site_id' => 'site-003',
                'sync_start_hour' => 0,
                'sync_start_minute' => 30,
                'sync_duration_minutes' => 30,
                'sync_enabled' => true,
                'description' => 'Site Bandung - Sync at 00:30'
            ],
            [
                'site_id' => 'site-004',
                'sync_start_hour' => 0,
                'sync_start_minute' => 45,
                'sync_duration_minutes' => 30,
                'sync_enabled' => true,
                'description' => 'Site Medan - Sync at 00:45'
            ],
            [
                'site_id' => 'site-005',
                'sync_start_hour' => 1,
                'sync_start_minute' => 0,
                'sync_duration_minutes' => 30,
                'sync_enabled' => true,
                'description' => 'Site Makassar - Sync at 01:00'
            ]
        ];

        foreach ($syncTimings as $timing) {
            SyncTiming::updateOrCreate(
                ['site_id' => $timing['site_id']],
                $timing
            );
        }

        $this->command->info('✅ Sync timings seeded successfully!');
    }
}
