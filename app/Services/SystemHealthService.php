<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Mail;

class SystemHealthService
{
    /**
     * Get an overview of all system health checks.
     */
    public function checkAll(): array
    {
        return [
            'database' => $this->checkDatabase(),
            'cache'    => $this->checkCache(),
            'storage'  => $this->checkStorage(),
            'queue'    => $this->checkQueue(),
            'mail'     => $this->checkMail(),
        ];
    }

    private function checkDatabase(): array
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'ok', 'message' => 'Connected successfully', 'latency' => $this->pingDatabase() . 'ms'];
        } catch (\Exception $e) {
            return ['status' => 'critical', 'message' => 'Connection failed'];
        }
    }

    private function checkCache(): array
    {
        try {
            Cache::put('health_check', 'ok', 1);
            if (Cache::get('health_check') === 'ok') {
                return ['status' => 'ok', 'message' => 'Cache is functioning normally'];
            }
            return ['status' => 'warning', 'message' => 'Cache write failed'];
        } catch (\Exception $e) {
            return ['status' => 'critical', 'message' => 'Cache connection failed'];
        }
    }

    private function checkStorage(): array
    {
        $diskPath = storage_path();
        $freeSpace = disk_free_space($diskPath);
        $totalSpace = disk_total_space($diskPath);
        $percentageUsed = ($totalSpace - $freeSpace) / $totalSpace * 100;

        $status = 'ok';
        if ($percentageUsed > 90) $status = 'critical';
        elseif ($percentageUsed > 80) $status = 'warning';

        return [
            'status' => $status,
            'message' => number_format($percentageUsed, 1) . '% used',
            'free_gb' => round($freeSpace / 1024 / 1024 / 1024, 2)
        ];
    }

    private function checkQueue(): array
    {
        try {
            $pendingJobs = DB::table('jobs')->count();
            $failedJobs = DB::table('failed_jobs')->count() ?? 0; // Assuming failed_jobs table exists
            
            $status = $failedJobs > 0 ? 'warning' : 'ok';
            if ($pendingJobs > 1000) $status = 'critical'; // Arbitrary threshold

            return [
                'status' => $status,
                'message' => "{$pendingJobs} pending, {$failedJobs} failed",
                'pending' => $pendingJobs,
                'failed' => $failedJobs
            ];
        } catch (\Exception $e) {
            return ['status' => 'warning', 'message' => 'Queue tables missing or inaccessible'];
        }
    }

    private function checkMail(): array
    {
        // Simple logic to check if mail is configured properly, pinging actual SMTP can be slow
        $configured = !empty(config('mail.mailers.smtp.host'));
        return [
            'status' => $configured ? 'ok' : 'warning',
            'message' => $configured ? 'SMTP configured' : 'Mailer not fully configured'
        ];
    }

    private function pingDatabase(): int
    {
        $start = microtime(true);
        DB::select('SELECT 1');
        return (int) ((microtime(true) - $start) * 1000);
    }
}
