<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;
use ZipArchive;

class DatabaseBackupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Temporarily comment out role middleware for testing
        // $this->middleware('role:super-admin|admin');
    }

    /**
     * Display the backup/restore dashboard
     */
    public function index()
    {
        $backups = $this->getBackupFiles();
        $databaseInfo = $this->getDatabaseInfo();
        
        return view('database-backup.index', compact('backups', 'databaseInfo'));
    }

    /**
     * Create a new backup
     */
    public function createBackup(Request $request)
    {
        try {
            $type = $request->input('type', 'full'); // full, structure, data
            $description = $request->input('description', '');
            
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $filename = "wms_backup_{$type}_{$timestamp}.sql";
            
            $backupPath = storage_path('app/backups');
            if (!file_exists($backupPath)) {
                mkdir($backupPath, 0755, true);
            }
            
            $fullPath = $backupPath . '/' . $filename;
            
            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            $port = config('database.connections.mysql.port');
            
            // Build mysqldump command
            $command = "mysqldump";
            $command .= " --host={$host}";
            $command .= " --port={$port}";
            $command .= " --user={$username}";
            if ($password) {
                $command .= " --password={$password}";
            }
            
            // Add options based on backup type
            switch ($type) {
                case 'structure':
                    $command .= " --no-data";
                    break;
                case 'data':
                    $command .= " --no-create-info";
                    break;
                case 'full':
                default:
                    // Full backup - include everything
                    break;
            }
            
            $command .= " --single-transaction";
            $command .= " --routines";
            $command .= " --triggers";
            $command .= " --events";
            $command .= " {$database} > {$fullPath}";
            
            // Execute backup command
            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);
            
            if ($returnCode !== 0) {
                throw new \Exception('Backup failed: ' . implode("\n", $output));
            }
            
            // Create metadata file
            $metadata = [
                'filename' => $filename,
                'type' => $type,
                'description' => $description,
                'created_at' => Carbon::now()->toISOString(),
                'created_by' => auth()->id(),
                'database' => $database,
                'size' => filesize($fullPath),
                'tables' => $this->getTableList(),
            ];
            
            $metadataPath = $backupPath . '/' . str_replace('.sql', '.json', $filename);
            file_put_contents($metadataPath, json_encode($metadata, JSON_PRETTY_PRINT));
            
            // Log the backup
            activity()
                ->log("Database backup created: {$filename} ({$type})");
            
            $successMessage = "Backup created successfully: {$filename}";
            
            // Check if request wants JSON response (AJAX)
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'filename' => $filename,
                    'size' => $this->formatBytes(filesize($fullPath))
                ]);
            } else {
                // Regular form submission - redirect with flash message
                return redirect()->route('database-backup.index')
                    ->with('success', $successMessage);
            }
            
        } catch (\Exception $e) {
            $errorMessage = 'Backup failed: ' . $e->getMessage();
            
            // Check if request wants JSON response (AJAX)
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            } else {
                // Regular form submission - redirect with flash message
                return redirect()->route('database-backup.index')
                    ->with('error', $errorMessage);
            }
        }
    }

    /**
     * Download a backup file
     */
    public function downloadBackup($filename)
    {
        $backupPath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($backupPath)) {
            return redirect()->back()->with('error', 'Backup file not found.');
        }
        
        return response()->download($backupPath, $filename);
    }

    /**
     * Delete a backup file
     */
    public function deleteBackup($filename)
    {
        try {
            $backupPath = storage_path('app/backups/' . $filename);
            $metadataPath = storage_path('app/backups/' . str_replace('.sql', '.json', $filename));
            
            if (file_exists($backupPath)) {
                unlink($backupPath);
            }
            
            if (file_exists($metadataPath)) {
                unlink($metadataPath);
            }
            
            activity()
                ->log("Database backup deleted: {$filename}");
            
            return response()->json([
                'success' => true,
                'message' => 'Backup deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restore database from backup
     */
    public function restoreBackup(Request $request)
    {
        try {
            $filename = $request->input('filename');
            $backupPath = storage_path('app/backups/' . $filename);
            
            if (!file_exists($backupPath)) {
                throw new \Exception('Backup file not found.');
            }
            
            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            $port = config('database.connections.mysql.port');
            
            // Build mysql command
            $command = "mysql";
            $command .= " --host={$host}";
            $command .= " --port={$port}";
            $command .= " --user={$username}";
            if ($password) {
                $command .= " --password={$password}";
            }
            $command .= " {$database} < {$backupPath}";
            
            // Execute restore command
            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);
            
            if ($returnCode !== 0) {
                throw new \Exception('Restore failed: ' . implode("\n", $output));
            }
            
            // Clear application cache
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            
            activity()
                ->log("Database restored from backup: {$filename}");
            
            return response()->json([
                'success' => true,
                'message' => 'Database restored successfully from backup: ' . $filename
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Restore failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get list of backup files
     */
    private function getBackupFiles()
    {
        $backupPath = storage_path('app/backups');
        $files = [];
        
        if (file_exists($backupPath)) {
            $sqlFiles = glob($backupPath . '/*.sql');
            
            foreach ($sqlFiles as $file) {
                $filename = basename($file);
                $metadataPath = str_replace('.sql', '.json', $file);
                
                $fileInfo = [
                    'filename' => $filename,
                    'size' => filesize($file),
                    'size_formatted' => $this->formatBytes(filesize($file)),
                    'created_at' => filemtime($file),
                    'created_at_formatted' => Carbon::createFromTimestamp(filemtime($file))->format('Y-m-d H:i:s'),
                    'type' => 'full',
                    'description' => ''
                ];
                
                // Load metadata if exists
                if (file_exists($metadataPath)) {
                    $metadata = json_decode(file_get_contents($metadataPath), true);
                    if ($metadata) {
                        $fileInfo = array_merge($fileInfo, $metadata);
                    }
                }
                
                $files[] = $fileInfo;
            }
            
            // Sort by creation date (newest first)
            usort($files, function($a, $b) {
                $aTime = isset($a['created_at']) && is_numeric($a['created_at']) ? (int)$a['created_at'] : 0;
                $bTime = isset($b['created_at']) && is_numeric($b['created_at']) ? (int)$b['created_at'] : 0;
                return $bTime - $aTime;
            });
        }
        
        return $files;
    }

    /**
     * Get database information
     */
    private function getDatabaseInfo()
    {
        $database = config('database.connections.mysql.database');
        $tables = $this->getTableList();
        
        $totalSize = 0.0;
        $tableInfo = [];
        
        foreach ($tables as $table) {
            try {
                $size = DB::select("SELECT 
                    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb,
                    table_rows
                    FROM information_schema.tables 
                    WHERE table_schema = ? AND table_name = ?", 
                    [$database, $table]
                );
                
                if (!empty($size) && isset($size[0])) {
                    // Safely get size_mb value
                    $sizeMb = 0.0;
                    if (isset($size[0]->size_mb) && is_numeric($size[0]->size_mb)) {
                        $sizeMb = (float)$size[0]->size_mb;
                    }
                    
                    // Safely get table_rows value
                    $tableRows = 0;
                    if (isset($size[0]->table_rows) && is_numeric($size[0]->table_rows)) {
                        $tableRows = (int)$size[0]->table_rows;
                    }
                    
                    $tableInfo[$table] = [
                        'size_mb' => $sizeMb,
                        'rows' => $tableRows
                    ];
                    $totalSize += $sizeMb;
                } else {
                    $tableInfo[$table] = [
                        'size_mb' => 0.0,
                        'rows' => 0
                    ];
                }
            } catch (\Exception $e) {
                // If there's any error getting table info, set default values
                $tableInfo[$table] = [
                    'size_mb' => 0.0,
                    'rows' => 0
                ];
            }
        }
        
        return [
            'name' => $database,
            'tables' => count($tables),
            'total_size_mb' => round($totalSize, 2),
            'table_info' => $tableInfo
        ];
    }

    /**
     * Get list of tables
     */
    private function getTableList()
    {
        return Schema::getConnection()->getDoctrineSchemaManager()->listTableNames();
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
     * Export database structure only
     */
    public function exportStructure()
    {
        try {
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $filename = "wms_structure_{$timestamp}.sql";
            
            $backupPath = storage_path('app/backups');
            if (!file_exists($backupPath)) {
                mkdir($backupPath, 0755, true);
            }
            
            $fullPath = $backupPath . '/' . $filename;
            
            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            $port = config('database.connections.mysql.port');
            
            $command = "mysqldump";
            $command .= " --host={$host}";
            $command .= " --port={$port}";
            $command .= " --user={$username}";
            if ($password) {
                $command .= " --password={$password}";
            }
            $command .= " --no-data";
            $command .= " --single-transaction";
            $command .= " --routines";
            $command .= " --triggers";
            $command .= " --events";
            $command .= " {$database} > {$fullPath}";
            
            exec($command);
            
            return response()->download($fullPath, $filename);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Import database structure
     */
    public function importStructure(Request $request)
    {
        try {
            $request->validate([
                'sql_file' => 'required|file|mimes:sql|max:10240'
            ]);
            
            $file = $request->file('sql_file');
            $tempPath = $file->getRealPath();
            
            // Get database configuration
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');
            $port = config('database.connections.mysql.port');
            
            $command = "mysql";
            $command .= " --host={$host}";
            $command .= " --port={$port}";
            $command .= " --user={$username}";
            if ($password) {
                $command .= " --password={$password}";
            }
            $command .= " {$database} < {$tempPath}";
            
            exec($command);
            
            // Clear cache
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            
            return redirect()->back()->with('success', 'Database structure imported successfully');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}
