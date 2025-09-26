<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\SyncLog;

class BackupBeforeSyncCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:backup-before-sync
                            {--path= : Custom backup path}
                            {--compress : Compress backup file}
                            {--keep-days=7 : Keep backups for specified days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create database backup before synchronization';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $customPath = $this->option('path');
        $compress = $this->option('compress');
        $keepDays = $this->option('keep-days');

        $this->info('💾 Creating database backup before sync...');

        try {
            $backupPath = $this->createBackup($customPath, $compress);
            $this->info("✅ Backup created successfully: {$backupPath}");

            // Log backup creation
            $this->logBackupCreation($backupPath);

            // Clean old backups
            $this->cleanOldBackups($keepDays);

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Backup failed: {$e->getMessage()}");
            return 1;
        }
    }

    /**
     * Create database backup
     */
    protected function createBackup($customPath = null, $compress = false)
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $filename = "backup_before_sync_{$timestamp}.sql";

        if ($compress) {
            $filename .= '.gz';
        }

        $backupPath = $customPath ?: storage_path('backups');

        // Ensure backup directory exists
        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0755, true);
        }

        $fullPath = $backupPath . '/' . $filename;

        // Get database configuration
        $dbConfig = config('database.connections.' . config('database.default'));
        $host = $dbConfig['host'];
        $username = $dbConfig['username'];
        $password = $dbConfig['password'];
        $database = $dbConfig['database'];

        // Create mysqldump command
        $command = "mysqldump --host={$host} --user={$username} --password={$password} {$database}";

        if ($compress) {
            $command .= " | gzip > {$fullPath}";
        } else {
            $command .= " > {$fullPath}";
        }

        // Execute backup command
        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception("mysqldump failed with return code: {$returnCode}");
        }

        return $fullPath;
    }

    /**
     * Log backup creation
     */
    protected function logBackupCreation($backupPath)
    {
        SyncLog::create([
            'sync_type' => 'backup',
            'entity_type' => 'database',
            'entity_id' => 0,
            'action' => 'backup',
            'status' => 'success',
            'sync_direction' => 'local',
            'data_payload' => [
                'backup_path' => $backupPath,
                'backup_size' => filesize($backupPath),
                'created_at' => now()->toISOString()
            ],
            'sync_timestamp' => now()
        ]);
    }

    /**
     * Clean old backup files
     */
    protected function cleanOldBackups($keepDays)
    {
        $backupPath = storage_path('backups');
        $cutoffDate = now()->subDays($keepDays);

        if (!is_dir($backupPath)) {
            return;
        }

        $files = glob($backupPath . '/backup_before_sync_*.sql*');
        $deletedCount = 0;

        foreach ($files as $file) {
            if (filemtime($file) < $cutoffDate->timestamp) {
                unlink($file);
                $deletedCount++;
            }
        }

        if ($deletedCount > 0) {
            $this->info("🧹 Cleaned {$deletedCount} old backup files");
        }
    }
}
