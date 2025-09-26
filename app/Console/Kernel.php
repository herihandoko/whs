<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();

        // Close expired order lists daily at 00:00
        $schedule->command('order-list:close-expired')->daily();

        // Close expired purchase orders daily at 00:00
        $schedule->command('po:close-expired')->daily();

        // ========================================
        // SYNC SCHEDULING (API-Based Sync)
        // ========================================

        // Backup Before Sync (Daily at 23:30)
        $schedule->command('sync:backup-before-sync')
            ->dailyAt('23:30')
            ->name('backup-before-sync')
            ->description('Backup before sync at 23:30')
            ->withoutOverlapping()
            ->runInBackground();

        // Midnight Sync (Full Sync) - Dynamic timing based on site
        $this->scheduleDynamicSync($schedule);

        // Master Data Sync (Every 6 hours)
        $schedule->command('sync:api-data', ['--type=master', '--direction=ho-to-site'])
            ->everySixHours()
            ->name('master-data-sync')
            ->description('Master data sync every 6 hours')
            ->withoutOverlapping()
            ->runInBackground();

        // Transaction Sync (Every 2 hours)
        $schedule->command('sync:api-data', ['--type=transaction', '--direction=bidirectional'])
            ->everyTwoHours()
            ->name('transaction-sync')
            ->description('Transaction sync every 2 hours')
            ->withoutOverlapping()
            ->runInBackground();

        // Inventory Sync (Every 30 minutes)
        $schedule->command('sync:api-data', ['--type=inventory', '--direction=bidirectional'])
            ->everyThirtyMinutes()
            ->name('inventory-sync')
            ->description('Inventory sync every 30 minutes')
            ->withoutOverlapping()
            ->runInBackground();

        // Connectivity Check (Every 5 minutes)
        $schedule->command('sync:check-connectivity')
            ->everyFiveMinutes()
            ->name('connectivity-check')
            ->description('Check connectivity every 5 minutes')
            ->withoutOverlapping()
            ->runInBackground();

        // Process Offline Queue (Every 10 minutes)
        $schedule->command('sync:process-queue')
            ->everyTenMinutes()
            ->name('process-offline-queue')
            ->description('Process offline queue every 10 minutes')
            ->withoutOverlapping()
            ->runInBackground();

        // Health Check (Every hour)
        $schedule->command('sync:health-check')
            ->hourly()
            ->name('health-check')
            ->description('Health check every hour')
            ->withoutOverlapping()
            ->runInBackground();
    }

    /**
     * Schedule dynamic sync based on site configuration
     */
    protected function scheduleDynamicSync(Schedule $schedule)
    {
        try {
            $siteId = config('sync.site_id', 'default');
            $syncTiming = \App\Models\SyncTiming::getSiteTiming($siteId);

            if ($syncTiming && $syncTiming->sync_enabled) {
                $syncTime = $syncTiming->getSyncTimeString();

                $schedule->command('sync:midnight-sync')
                    ->dailyAt($syncTime)
                    ->name('midnight-sync')
                    ->description("Full sync at {$syncTime} for site {$siteId}")
                    ->withoutOverlapping()
                    ->runInBackground();
            } else {
                // Fallback to default timing
                $schedule->command('sync:midnight-sync')
                    ->dailyAt('00:00')
                    ->name('midnight-sync')
                    ->description('Full sync at midnight (default)')
                    ->withoutOverlapping()
                    ->runInBackground();
            }
        } catch (\Exception $e) {
            // Fallback to default timing if database error
            $schedule->command('sync:midnight-sync')
                ->dailyAt('00:00')
                ->name('midnight-sync')
                ->description('Full sync at midnight (fallback)')
                ->withoutOverlapping()
                ->runInBackground();
        }
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
