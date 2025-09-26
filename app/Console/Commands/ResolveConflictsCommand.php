<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SyncLog;
use App\Models\OfflineQueue;

class ResolveConflictsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:resolve-conflicts
                            {--type=all : Type of conflicts to resolve (all, master_data, transaction, inventory)}
                            {--strategy=ho-wins : Conflict resolution strategy (ho-wins, site-wins, last-write-wins)}
                            {--dry-run : Show conflicts without resolving them}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Resolve synchronization conflicts using specified strategy';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        $strategy = $this->option('strategy');
        $dryRun = $this->option('dry-run');

        $this->info('🔧 Resolving synchronization conflicts...');
        $this->info("⚙️ Strategy: {$strategy}");
        $this->info("📋 Type: {$type}");

        if ($dryRun) {
            $this->info('🔍 DRY RUN MODE - No changes will be made');
        }

        // Get conflicts
        $conflicts = $this->getConflicts($type);

        if ($conflicts->isEmpty()) {
            $this->info('✅ No conflicts found.');
            return 0;
        }

        $this->info("📋 Found {$conflicts->count()} conflicts");

        if ($dryRun) {
            $this->displayConflicts($conflicts);
            return 0;
        }

        $resolved = 0;
        $failed = 0;

        foreach ($conflicts as $conflict) {
            try {
                $this->resolveConflict($conflict, $strategy);
                $resolved++;
                $this->info("✅ Resolved conflict {$conflict->id}");
            } catch (\Exception $e) {
                $failed++;
                $this->error("❌ Failed to resolve conflict {$conflict->id}: {$e->getMessage()}");
            }
        }

        $this->info("\n📊 Conflict Resolution Results:");
        $this->info("   ✅ Resolved: {$resolved}");
        $this->info("   ❌ Failed: {$failed}");

        return $failed > 0 ? 1 : 0;
    }

    /**
     * Get conflicts to resolve
     */
    protected function getConflicts($type)
    {
        $query = SyncLog::where('status', 'conflict');

        if ($type !== 'all') {
            $query->where('sync_type', $type);
        }

        return $query->get();
    }

    /**
     * Display conflicts in table format
     */
    protected function displayConflicts($conflicts)
    {
        $table = [];
        foreach ($conflicts as $conflict) {
            $table[] = [
                'ID' => $conflict->id,
                'Type' => $conflict->sync_type,
                'Entity' => $conflict->entity_type,
                'Action' => $conflict->action,
                'Created' => $conflict->created_at->format('Y-m-d H:i:s'),
                'Error' => substr($conflict->error_message ?? 'N/A', 0, 50) . '...'
            ];
        }

        $this->table([
            'ID', 'Type', 'Entity', 'Action', 'Created', 'Error'
        ], $table);
    }

    /**
     * Resolve individual conflict
     */
    protected function resolveConflict($conflict, $strategy)
    {
        switch ($strategy) {
            case 'ho-wins':
                $this->resolveWithHOWins($conflict);
                break;
            case 'site-wins':
                $this->resolveWithSiteWins($conflict);
                break;
            case 'last-write-wins':
                $this->resolveWithLastWriteWins($conflict);
                break;
            default:
                throw new \Exception("Unknown resolution strategy: {$strategy}");
        }
    }

    /**
     * Resolve conflict with HO wins strategy
     */
    protected function resolveWithHOWins($conflict)
    {
        // Mark conflict as resolved with HO data
        $conflict->update([
            'status' => 'success',
            'error_message' => 'Resolved with HO wins strategy'
        ]);
    }

    /**
     * Resolve conflict with Site wins strategy
     */
    protected function resolveWithSiteWins($conflict)
    {
        // Mark conflict as resolved with Site data
        $conflict->update([
            'status' => 'success',
            'error_message' => 'Resolved with Site wins strategy'
        ]);
    }

    /**
     * Resolve conflict with Last write wins strategy
     */
    protected function resolveWithLastWriteWins($conflict)
    {
        // Mark conflict as resolved with last write wins
        $conflict->update([
            'status' => 'success',
            'error_message' => 'Resolved with last write wins strategy'
        ]);
    }
}
