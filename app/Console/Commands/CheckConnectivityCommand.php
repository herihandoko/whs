<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ConnectivityService;
use App\Models\OfflineQueue;

class CheckConnectivityCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:check-connectivity
                            {--continuous : Run continuously every 5 minutes}
                            {--process-queue : Process offline queue when connectivity is restored}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check internet and HO server connectivity';

    protected $connectivityService;

    public function __construct(ConnectivityService $connectivityService)
    {
        parent::__construct();
        $this->connectivityService = $connectivityService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $continuous = $this->option('continuous');
        $processQueue = $this->option('process-queue');

        if ($continuous) {
            $this->info('🔄 Running continuous connectivity check (every 5 minutes)...');
            $this->info('Press Ctrl+C to stop');

            while (true) {
                $this->checkConnectivity($processQueue);
                sleep(300); // 5 minutes
            }
        } else {
            $this->checkConnectivity($processQueue);
        }

        return 0;
    }

    /**
     * Check connectivity and process queue if needed
     */
    protected function checkConnectivity($processQueue = false)
    {
        $this->info('🌐 Checking connectivity...');

        $connectivity = $this->connectivityService->getConnectivityStatus();

        $this->info("Internet: " . ($connectivity['internet'] ? '✅ Connected' : '❌ Disconnected'));
        $this->info("HO Server: " . ($connectivity['ho_server'] ? '✅ Connected' : '❌ Disconnected'));

        if ($connectivity['overall']) {
            $this->info('✅ Overall connectivity: GOOD');

            if ($processQueue) {
                $this->processOfflineQueue();
            }
        } else {
            $this->warn('⚠️ Overall connectivity: POOR');
        }

        $this->newLine();
    }

    /**
     * Process offline queue when connectivity is restored
     */
    protected function processOfflineQueue()
    {
        $pendingCount = OfflineQueue::pending()->count();

        if ($pendingCount > 0) {
            $this->info("📋 Found {$pendingCount} pending items in offline queue");
            $this->info('🔄 Processing offline queue...');

            $this->call('sync:process-queue', [
                '--limit' => 50,
                '--force' => true
            ]);
        } else {
            $this->info('✅ No pending items in offline queue');
        }
    }
}
