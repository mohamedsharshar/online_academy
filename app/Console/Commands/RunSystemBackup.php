<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BackupService;

class RunSystemBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run a full system backup including Database and Media files';

    /**
     * Execute the console command.
     */
    public function handle(BackupService $backupService)
    {
        $this->info('Starting system backup...');

        $success = $backupService->runBackup();

        if ($success) {
            $this->info('System backup completed successfully.');
            return Command::SUCCESS;
        }

        $this->error('System backup failed. Check the logs for details.');
        return Command::FAILURE;
    }
}
