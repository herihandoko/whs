<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SyncTiming;

class ManageSyncTimingCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:timing
                            {action : Action to perform (list, set, enable, disable, reset)}
                            {--site= : Site ID}
                            {--hour=0 : Sync hour (0-23)}
                            {--minute=0 : Sync minute (0-59)}
                            {--duration=30 : Sync duration in minutes}
                            {--description= : Description for the timing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage sync timing for different sites';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'list':
                $this->listSyncTimings();
                break;
            case 'set':
                $this->setSyncTiming();
                break;
            case 'enable':
                $this->enableSyncTiming();
                break;
            case 'disable':
                $this->disableSyncTiming();
                break;
            case 'reset':
                $this->resetSyncTimings();
                break;
            default:
                $this->error("Unknown action: {$action}");
                return 1;
        }

        return 0;
    }

    /**
     * List all sync timings
     */
    protected function listSyncTimings()
    {
        $this->info('📋 Sync Timing Configuration:');
        $this->newLine();

        $timings = SyncTiming::all();

        if ($timings->isEmpty()) {
            $this->warn('No sync timings configured.');
            return;
        }

        $table = [];
        foreach ($timings as $timing) {
            $table[] = [
                'Site ID' => $timing->site_id,
                'Sync Time' => $timing->getSyncTimeString(),
                'Duration' => $timing->sync_duration_minutes . ' min',
                'Status' => $timing->sync_enabled ? '✅ Enabled' : '❌ Disabled',
                'Description' => $timing->description ?? 'N/A'
            ];
        }

        $this->table([
            'Site ID', 'Sync Time', 'Duration', 'Status', 'Description'
        ], $table);
    }

    /**
     * Set sync timing for a site
     */
    protected function setSyncTiming()
    {
        $siteId = $this->option('site');
        $hour = $this->option('hour');
        $minute = $this->option('minute');
        $duration = $this->option('duration');
        $description = $this->option('description');

        if (!$siteId) {
            $this->error('Site ID is required. Use --site=site-id');
            return;
        }

        // Validate inputs
        if ($hour < 0 || $hour > 23) {
            $this->error('Hour must be between 0-23');
            return;
        }

        if ($minute < 0 || $minute > 59) {
            $this->error('Minute must be between 0-59');
            return;
        }

        if ($duration < 1 || $duration > 1440) {
            $this->error('Duration must be between 1-1440 minutes');
            return;
        }

        $timing = SyncTiming::updateOrCreate(
            ['site_id' => $siteId],
            [
                'sync_start_hour' => $hour,
                'sync_start_minute' => $minute,
                'sync_duration_minutes' => $duration,
                'sync_enabled' => true,
                'description' => $description
            ]
        );

        $this->info("✅ Sync timing set for site {$siteId}:");
        $this->info("   Time: {$timing->getSyncTimeString()}");
        $this->info("   Duration: {$duration} minutes");
        $this->info("   Status: Enabled");
    }

    /**
     * Enable sync timing for a site
     */
    protected function enableSyncTiming()
    {
        $siteId = $this->option('site');

        if (!$siteId) {
            $this->error('Site ID is required. Use --site=site-id');
            return;
        }

        $timing = SyncTiming::where('site_id', $siteId)->first();

        if (!$timing) {
            $this->error("No sync timing found for site: {$siteId}");
            return;
        }

        $timing->update(['sync_enabled' => true]);
        $this->info("✅ Sync timing enabled for site: {$siteId}");
    }

    /**
     * Disable sync timing for a site
     */
    protected function disableSyncTiming()
    {
        $siteId = $this->option('site');

        if (!$siteId) {
            $this->error('Site ID is required. Use --site=site-id');
            return;
        }

        $timing = SyncTiming::where('site_id', $siteId)->first();

        if (!$timing) {
            $this->error("No sync timing found for site: {$siteId}");
            return;
        }

        $timing->update(['sync_enabled' => false]);
        $this->info("✅ Sync timing disabled for site: {$siteId}");
    }

    /**
     * Reset all sync timings to default
     */
    protected function resetSyncTimings()
    {
        if (!$this->confirm('Are you sure you want to reset all sync timings?')) {
            $this->info('Operation cancelled.');
            return;
        }

        SyncTiming::truncate();
        $this->info('✅ All sync timings have been reset.');
    }
}
