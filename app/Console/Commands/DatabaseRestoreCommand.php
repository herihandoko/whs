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
                            {file : Backup file to restore from}
                            {--force : Force restore without confirmation}
                            {--dry-run : Show what would be restored without executing}';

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

        // Check if file exists
        if (!file_exists($filename)) {
            $this->error("❌ Backup file not found: {$filename}");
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

        // Build final command
        if ($isCompressed) {
            $command = "gunzip -c {$filename} | " . $mysql . ' ' . implode(' ', $options);
        } else {
            $command = $mysql . ' ' . implode(' ', $options) . ' < ' . $filename;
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
}
