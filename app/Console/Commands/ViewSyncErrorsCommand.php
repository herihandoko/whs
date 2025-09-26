<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OfflineQueue;
use App\Models\SyncLog;

class ViewSyncErrorsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:view-errors
                            {--type=all : Type of sync to view (all, master_data, transaction, inventory)}
                            {--days=7 : Number of days to look back}
                            {--limit=20 : Number of errors to display}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'View synchronization errors and failed items';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        $days = $this->option('days');
        $limit = $this->option('limit');

        $this->info('🔍 Viewing synchronization errors...');

        // Get failed offline queue items
        $query = OfflineQueue::failed()
            ->where('created_at', '>=', now()->subDays($days));

        if ($type !== 'all') {
            $query->where('entity_type', $type);
        }

        $failedItems = $query->orderBy('created_at', 'desc')->limit($limit)->get();

        if ($failedItems->isEmpty()) {
            $this->info('✅ No errors found.');
            return 0;
        }

        $this->info("📋 Found {$failedItems->count()} failed items:");

        $table = [];
        foreach ($failedItems as $item) {
            $table[] = [
                'ID' => $item->id,
                'Entity' => $item->entity_type,
                'Entity ID' => $item->entity_id,
                'Action' => $item->action,
                'Priority' => $item->priority,
                'Retry Count' => $item->retry_count,
                'Created' => $item->created_at->format('Y-m-d H:i:s'),
                'Error' => substr($item->error_message ?? 'N/A', 0, 50) . '...'
            ];
        }

        $this->table([
            'ID', 'Entity', 'Entity ID', 'Action', 'Priority', 'Retry Count', 'Created', 'Error'
        ], $table);

        // Get sync log errors
        $logQuery = SyncLog::where('status', 'failed')
            ->where('created_at', '>=', now()->subDays($days));

        if ($type !== 'all') {
            $logQuery->where('sync_type', $type);
        }

        $logErrors = $logQuery->orderBy('created_at', 'desc')->limit($limit)->get();

        if ($logErrors->isNotEmpty()) {
            $this->info("\n📋 Found {$logErrors->count()} sync log errors:");

            $logTable = [];
            foreach ($logErrors as $log) {
                $logTable[] = [
                    'ID' => $log->id,
                    'Type' => $log->sync_type,
                    'Entity' => $log->entity_type,
                    'Action' => $log->action,
                    'Status' => $log->status,
                    'Created' => $log->created_at->format('Y-m-d H:i:s'),
                    'Error' => substr($log->error_message ?? 'N/A', 0, 50) . '...'
                ];
            }

            $this->table([
                'ID', 'Type', 'Entity', 'Action', 'Status', 'Created', 'Error'
            ], $logTable);
        }

        return 0;
    }
}
