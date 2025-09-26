<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OfflineQueue;
use App\Services\ApiSyncService;
use App\Services\ConnectivityService;

class ProcessOfflineQueueCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:process-queue
                            {--limit=10 : Number of items to process}
                            {--priority=normal : Priority level to process}
                            {--force : Force process even if connectivity is poor}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process offline queue items for synchronization';

    protected $apiSyncService;
    protected $connectivityService;

    public function __construct(ApiSyncService $apiSyncService, ConnectivityService $connectivityService)
    {
        parent::__construct();
        $this->apiSyncService = $apiSyncService;
        $this->connectivityService = $connectivityService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = $this->option('limit');
        $priority = $this->option('priority');
        $force = $this->option('force');

        $this->info('🔄 Processing offline queue...');

        // Check connectivity first
        if (!$force && !$this->connectivityService->checkHOServerConnectivity()) {
            $this->warn('⚠️ HO server is not reachable. Use --force to process anyway.');
            return 1;
        }

        // Get items to process
        $query = OfflineQueue::pending()
            ->where('priority', $priority)
            ->orderBy('created_at', 'asc')
            ->limit($limit);

        $items = $query->get();

        if ($items->isEmpty()) {
            $this->info('✅ No items to process in offline queue.');
            return 0;
        }

        $this->info("📋 Found {$items->count()} items to process");

        $processed = 0;
        $failed = 0;

        foreach ($items as $item) {
            $this->info("Processing item {$item->id}: {$item->entity_type} #{$item->entity_id}");

            try {
                $item->markAsProcessing();

                $result = $this->processItem($item);

                if ($result) {
                    $item->markAsCompleted();
                    $processed++;
                    $this->info("✅ Successfully processed item {$item->id}");
                } else {
                    $item->markAsFailed('Processing failed');
                    $failed++;
                    $this->error("❌ Failed to process item {$item->id}");
                }

            } catch (\Exception $e) {
                $item->markAsFailed($e->getMessage());
                $failed++;
                $this->error("❌ Error processing item {$item->id}: {$e->getMessage()}");
            }
        }

        $this->info("📊 Processing complete:");
        $this->info("   ✅ Processed: {$processed}");
        $this->info("   ❌ Failed: {$failed}");

        return 0;
    }

    /**
     * Process individual queue item
     */
    protected function processItem(OfflineQueue $item)
    {
        switch ($item->action) {
            case OfflineQueue::ACTION_CREATE:
                return $this->apiSyncService->createEntity($item->entity_type, $item->payload);

            case OfflineQueue::ACTION_UPDATE:
                return $this->apiSyncService->updateEntity($item->entity_type, $item->entity_id, $item->payload);

            case OfflineQueue::ACTION_DELETE:
                return $this->apiSyncService->deleteEntity($item->entity_type, $item->entity_id);

            default:
                throw new \Exception("Unknown action: {$item->action}");
        }
    }
}
