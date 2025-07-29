<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseRestoreCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:restore 
                            {file? : Backup file to restore from (optional, will use latest if not specified)}
                            {--force : Force restore without confirmation}
                            {--dry-run : Show what would be restored without executing}
                            {--latest : Use latest backup file automatically}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore database from backup file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filename = $this->argument('file');
        $force = $this->option('force');
        $dryRun = $this->option('dry-run');
        $useLatest = $this->option('latest');

        // If no file specified or --latest flag used, find the latest backup
        if (!$filename || $useLatest) {
            $filename = $this->findLatestBackupFile();
            if (!$filename) {
                $this->error("❌ No backup files found in storage/backups/ directory");
                $this->info("💡 Available backup files:");
                $this->listBackupFiles();
                return 1;
            }
            $this->info("🔍 Using latest backup file: {$filename}");
        }

        // Check if file exists
        if (!file_exists($filename)) {
            $this->error("❌ Backup file not found: {$filename}");
            $this->info("💡 Available backup files:");
            $this->listBackupFiles();
            return 1;
        }

        // Get file info
        $fileSize = filesize($filename);
        $fileSizeFormatted = $this->formatBytes($fileSize);
        $fileModified = date('Y-m-d H:i:s', filemtime($filename));

        $this->info("📁 Backup file: {$filename}");
        $this->info("📊 File size: {$fileSizeFormatted}");
        $this->info("🕒 Modified: {$fileModified}");

        // Check if file is compressed
        $isCompressed = pathinfo($filename, PATHINFO_EXTENSION) === 'gz';
        if ($isCompressed) {
            $this->info("🗜️ Detected compressed backup file");
        }

        // Get database configuration
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        $this->info("🗄️ Target database: {$database}");

        // Safety confirmation
        if (!$force && !$dryRun) {
            $this->warn('⚠️ WARNING: This will overwrite the current database!');
            $this->warn('All existing data will be lost!');
            
            if (!$this->confirm('Are you sure you want to continue?')) {
                $this->info('Restore cancelled.');
                return 0;
            }

            if (!$this->confirm('Are you REALLY sure? This action cannot be undone!')) {
                $this->info('Restore cancelled.');
                return 0;
            }
        }

        // Build mysql command
        $mysql = "mysql";
        $options = [];

        // Add connection options
        if ($host) $options[] = "-h {$host}";
        if ($port) $options[] = "-P {$port}";
        $options[] = "-u {$username}";
        if ($password) $options[] = "-p{$password}";

        // Add database name
        $options[] = $database;

        // Build final command - suppress warnings and handle existing files
        if ($isCompressed) {
            $command = "gunzip -c {$filename} | grep -v 'Warning' | " . $mysql . ' ' . implode(' ', $options);
        } else {
            $command = "grep -v 'Warning' {$filename} | " . $mysql . ' ' . implode(' ', $options);
        }

        if ($dryRun) {
            $this->info("🔍 DRY RUN - Would execute: {$command}");
            $this->info("✅ Dry run completed. No changes made.");
            return 0;
        }

        // Execute restore
        $this->info("🔄 Starting database restore...");
        $this->info("Executing: {$command}");
        
        $startTime = microtime(true);
        $result = shell_exec($command . ' 2>&1');
        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);

        if ($result && strpos($result, 'ERROR') !== false) {
            $this->error("❌ Restore failed: {$result}");
            return 1;
        }

        $this->info("✅ Database restore completed successfully!");
        $this->info("⏱️ Duration: {$duration} seconds");

        // Verify restore
        $this->info("🔍 Verifying restore...");
        try {
            $tableCount = DB::select("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = '{$database}'")[0]->count;
            $this->info("📊 Tables restored: {$tableCount}");
        } catch (\Exception $e) {
            $this->warn("⚠️ Could not verify table count: {$e->getMessage()}");
        }

        return 0;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Find the latest backup file
     */
    private function findLatestBackupFile()
    {
        $backupDir = storage_path('backups');
        $rootDir = base_path();
        
        // Create backup directory if it doesn't exist
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        // Search in both backup directory and root directory
        $files = [];
        
        // Search in storage/backups
        $backupFiles = glob($backupDir . '/*.sql*');
        if ($backupFiles) {
            $files = array_merge($files, $backupFiles);
        }
        
        // Search in root directory
        $rootFiles = glob($rootDir . '/*.sql*');
        if ($rootFiles) {
            $files = array_merge($files, $rootFiles);
        }
        
        if (empty($files)) {
            return null;
        }

        // Sort files by modification time (newest first)
        usort($files, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        return $files[0];
    }

    /**
     * List available backup files
     */
    private function listBackupFiles()
    {
        $backupDir = storage_path('backups');
        $rootDir = base_path();
        
        $files = [];
        
        // Search in storage/backups
        if (is_dir($backupDir)) {
            $backupFiles = glob($backupDir . '/*.sql*');
            if ($backupFiles) {
                $files = array_merge($files, $backupFiles);
            }
        }
        
        // Search in root directory
        $rootFiles = glob($rootDir . '/*.sql*');
        if ($rootFiles) {
            $files = array_merge($files, $rootFiles);
        }
        
        if (empty($files)) {
            $this->warn("📁 No backup files found in {$backupDir} or {$rootDir}");
            return;
        }

        // Sort files by modification time (newest first)
        usort($files, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        $this->table(
            ['File', 'Size', 'Modified', 'Location'],
            array_map(function($file) use ($backupDir, $rootDir) {
                $filename = basename($file);
                $size = $this->formatBytes(filesize($file));
                $modified = date('Y-m-d H:i:s', filemtime($file));
                $location = strpos($file, $backupDir) === 0 ? 'storage/backups' : 'root';
                return [$filename, $size, $modified, $location];
            }, $files)
        );
    }
}
