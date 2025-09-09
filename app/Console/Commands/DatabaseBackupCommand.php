<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DatabaseBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup 
                            {--type=full : Type of backup (full, structure, data)}
                            {--filename= : Custom filename for backup}
                            {--compress : Compress backup file with gzip}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup database with various options';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting database backup...');

        // Get database configuration
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        // Create backup directory
        $backupDir = base_path('database_backups');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        // Generate filename
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $filename = $this->option('filename') ?: "backup_{$database}_{$timestamp}";
        $filename .= '.sql';
        $filename = $backupDir . '/' . $filename;

        // Build mysqldump command
        $mysqldump = "mysqldump";
        $options = [];

        // Add connection options
        if ($host) $options[] = "-h {$host}";
        if ($port) $options[] = "-P {$port}";
        $options[] = "-u {$username}";
        if ($password) $options[] = "-p{$password}";

        // Add database-specific options based on type
        $type = $this->option('type');
        switch ($type) {
            case 'structure':
                $options[] = '--no-data';
                $this->info('Backing up database structure only...');
                break;
            case 'data':
                $options[] = '--no-create-info';
                $this->info('Backing up database data only...');
                break;
            case 'full':
            default:
                $options[] = '--routines';
                $options[] = '--triggers';
                $options[] = '--events';
                $options[] = '--single-transaction';
                $options[] = '--add-drop-database';
                $options[] = '--create-options';
                $this->info('Backing up full database (structure + data + routines + triggers + events)...');
                break;
        }

        // Add database name
        $options[] = $database;

        // Build final command - suppress warnings
        $command = $mysqldump . ' ' . implode(' ', $options) . ' 2>/dev/null > ' . $filename;

        // Execute backup
        $this->info("Executing: {$command}");
        $result = shell_exec($command . ' 2>&1');

        // Check for actual errors (not warnings)
        if ($result && strpos($result, 'ERROR') !== false) {
            $this->error("Backup failed: {$result}");
            return 1;
        }

        // Check if file was created
        if (!file_exists($filename)) {
            $this->error('Backup file was not created!');
            return 1;
        }

        // Get file info
        $fileSize = filesize($filename);
        $fileSizeFormatted = $this->formatBytes($fileSize);

        $this->info("✅ Backup completed successfully!");
        $this->info("📁 File: {$filename}");
        $this->info("📊 Size: {$fileSizeFormatted}");
        $this->info("🕒 Timestamp: {$timestamp}");

        // Compress if requested
        if ($this->option('compress')) {
            $this->info('Compressing backup file...');
            $gzipCommand = "gzip {$filename}";
            shell_exec($gzipCommand);
            
            if (file_exists($filename . '.gz')) {
                $compressedSize = filesize($filename . '.gz');
                $compressedSizeFormatted = $this->formatBytes($compressedSize);
                $compressionRatio = round((1 - $compressedSize / $fileSize) * 100, 1);
                
                $this->info("✅ Compression completed!");
                $this->info("📁 Compressed file: {$filename}.gz");
                $this->info("📊 Compressed size: {$compressedSizeFormatted}");
                $this->info("🗜️ Compression ratio: {$compressionRatio}%");
            }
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
