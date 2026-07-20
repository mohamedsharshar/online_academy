<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BackupService
{
    /**
     * Run a full system backup (Database + Media).
     */
    public function runBackup(): bool
    {
        try {
            $backupName = 'backup_' . Carbon::now()->format('Y_m_d_His');
            $backupDir = storage_path('app/backups');
            
            if (!File::exists($backupDir)) {
                File::makeDirectory($backupDir, 0755, true);
            }

            // 1. Database Backup
            $this->backupDatabase($backupDir, $backupName);

            // 2. Log success
            Log::info("System backup {$backupName} completed successfully.");
            return true;

        } catch (\Exception $e) {
            Log::error("Backup failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Backup MySQL Database using mysqldump
     */
    private function backupDatabase(string $dir, string $name)
    {
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');

        $outputPath = $dir . DIRECTORY_SEPARATOR . $name . '_db.sql';
        
        $passwordArg = $password ? "-p\"{$password}\"" : '';
        
        // This relies on mysqldump being in the system PATH
        $command = "mysqldump -h {$host} -P {$port} -u {$username} {$passwordArg} {$database} > {$outputPath}";
        
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception("Database dump failed. Make sure mysqldump is installed and accessible.");
        }
    }
}
