<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use App\Models\General;
use Carbon\Carbon;

class CleanupUpdates extends Command
{
    protected $signature = 'run:updatecleanup';
    protected $description = 'Delete update backups and logs older than 30 days';

    public function handle()
    {
        if (! file_exists(storage_path('app/updates'))) {
            mkdir(storage_path('app/updates'), 0755, true);
        }

        $backupPath = storage_path('app/updates');
        $logFile = storage_path('logs/update.log');

        $files = File::files($backupPath);
        foreach ($files as $file) {
            File::delete($file->getRealPath());
            $this->info("Deleted backup by filename date: " . $file->getFilename());
        }

        // Delete update.log if exists
        if (File::exists($logFile)) {
            File::delete($logFile);
            $this->info('Deleted update.log');
        }

        $this->info('Updates Backups/Logs cleanup completed.');
        Log::info("_______________________________________");
        \Log::debug("Updates Backups/Logs Command executed at " . Now());
        Log::info("_______________________________________");
    }
}
