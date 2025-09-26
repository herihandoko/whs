<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SyncLog;
use App\Services\SyncService;

class ResolveSyncConflictsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:resolve-conflicts
                            {--auto : Auto-resolve conflicts using HO data}
                            {--interactive : Interactive conflict resolution}
                            {--sync-id= : Resolve specific sync log ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Resolve synchronization conflicts';

    protected $syncService;

    public function __construct(SyncService $syncService)
    {
        parent::__construct();
        $this->syncService = $syncService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $auto = $this->option('auto');
        $interactive = $this->option('interactive');
        $syncId = $this->option('sync-id');

        if ($syncId) {
            return $this->resolveSpecificConflict($syncId);
        }

        $conflicts = SyncLog::where('status', SyncLog::STATUS_CONFLICT)->get();

        if ($conflicts->isEmpty()) {
            $this->info('✅ No conflicts found!');
            return 0;
        }

        $this->info("🔍 Found {$conflicts->count()} conflicts");

        if ($auto) {
            return $this->autoResolveConflicts($conflicts);
        }

        if ($interactive) {
            return $this->interactiveResolveConflicts($conflicts);
        }

        // Show conflicts table
        $this->showConflictsTable($conflicts);
        $this->info('Use --auto to auto-resolve or --interactive for manual resolution');

        return 0;
    }

    /**
     * Resolve specific conflict by ID
     */
    protected function resolveSpecificConflict($syncId)
    {
        $syncLog = SyncLog::find($syncId);

        if (!$syncLog) {
            $this->error("❌ Sync log not found: {$syncId}");
            return 1;
        }

        if ($syncLog->status !== SyncLog::STATUS_CONFLICT) {
            $this->error("❌ Sync log is not in conflict status");
            return 1;
        }

        $this->showConflictDetails($syncLog);

        if ($this->confirm('Do you want to resolve this conflict using HO data?')) {
            $conflictData = $syncLog->data_payload;
            $resolutionData = $conflictData['remote_data'] ?? $conflictData;

            try {
                $this->syncService->resolveConflict($syncId, $resolutionData);
                $this->info('✅ Conflict resolved successfully!');
                return 0;
            } catch (\Exception $e) {
                $this->error("❌ Failed to resolve conflict: {$e->getMessage()}");
                return 1;
            }
        }

        $this->info('Conflict resolution cancelled.');
        return 0;
    }

    /**
     * Auto-resolve conflicts using HO data
     */
    protected function autoResolveConflicts($conflicts)
    {
        $this->info('🤖 Auto-resolving conflicts using HO data...');
        $resolved = 0;
        $failed = 0;

        foreach ($conflicts as $conflict) {
            try {
                $conflictData = $conflict->data_payload;
                $resolutionData = $conflictData['remote_data'] ?? $conflictData;

                $this->syncService->resolveConflict($conflict->id, $resolutionData);
                $resolved++;
            } catch (\Exception $e) {
                $this->error("❌ Failed to resolve conflict {$conflict->id}: {$e->getMessage()}");
                $failed++;
            }
        }

        $this->info("✅ Auto-resolution completed:");
        $this->info("   Resolved: {$resolved}");
        $this->info("   Failed: {$failed}");

        return $failed > 0 ? 1 : 0;
    }

    /**
     * Interactive conflict resolution
     */
    protected function interactiveResolveConflicts($conflicts)
    {
        $this->info('🎯 Interactive conflict resolution');
        $resolved = 0;

        foreach ($conflicts as $conflict) {
            $this->newLine();
            $this->showConflictDetails($conflict);

            $choice = $this->choice(
                'How do you want to resolve this conflict?',
                ['Use HO data', 'Use Site data', 'Skip', 'Exit'],
                'Use HO data'
            );

            switch ($choice) {
                case 'Use HO data':
                    $this->resolveConflictWithData($conflict, 'remote');
                    $resolved++;
                    break;
                case 'Use Site data':
                    $this->resolveConflictWithData($conflict, 'local');
                    $resolved++;
                    break;
                case 'Skip':
                    $this->info('Skipped this conflict');
                    break;
                case 'Exit':
                    $this->info('Exiting conflict resolution');
                    return 0;
            }
        }

        $this->info("✅ Interactive resolution completed. Resolved: {$resolved}");
        return 0;
    }

    /**
     * Resolve conflict with specific data
     */
    protected function resolveConflictWithData($conflict, $dataType)
    {
        try {
            $conflictData = $conflict->data_payload;
            $resolutionData = $dataType === 'remote'
                ? ($conflictData['remote_data'] ?? $conflictData)
                : $conflictData['local_data'];

            $this->syncService->resolveConflict($conflict->id, $resolutionData);
            $this->info("✅ Conflict resolved using {$dataType} data");
        } catch (\Exception $e) {
            $this->error("❌ Failed to resolve conflict: {$e->getMessage()}");
        }
    }

    /**
     * Show conflicts table
     */
    protected function showConflictsTable($conflicts)
    {
        $this->table(
            ['ID', 'Entity', 'Action', 'Site', 'Created'],
            $conflicts->map(function($conflict) {
                return [
                    $conflict->id,
                    "{$conflict->entity_type}:{$conflict->entity_id}",
                    $conflict->action,
                    $conflict->site_id,
                    $conflict->created_at->format('Y-m-d H:i:s')
                ];
            })->toArray()
        );
    }

    /**
     * Show detailed conflict information
     */
    protected function showConflictDetails($conflict)
    {
        $this->info("🔍 Conflict Details:");
        $this->info("   ID: {$conflict->id}");
        $this->info("   Entity: {$conflict->entity_type}:{$conflict->entity_id}");
        $this->info("   Action: {$conflict->action}");
        $this->info("   Site: {$conflict->site_id}");
        $this->info("   Created: {$conflict->created_at}");

        $conflictData = $conflict->data_payload;

        if (isset($conflictData['conflict_fields'])) {
            $this->newLine();
            $this->info("⚠️ Conflicting Fields:");

            foreach ($conflictData['conflict_fields'] as $field => $values) {
                $this->info("   {$field}:");
                $this->info("     Local:  {$values['local']}");
                $this->info("     Remote: {$values['remote']}");
            }
        }
    }
}
