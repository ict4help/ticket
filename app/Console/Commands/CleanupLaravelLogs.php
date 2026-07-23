<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use App\Models\General;
use Carbon\Carbon;

class CleanupLaravelLogs extends Command
{
    protected $signature = 'run:laravellogscleanup';
    protected $description = 'Delete laravel logs';

    public function handle()
    {
        $laravelLogs = storage_path('logs/laravel.log');

        // Delete laravel.log if exists
        if (File::exists($laravelLogs)) {
            File::delete($laravelLogs);
            $this->info('Deleted laravel.log');
        }

        $this->info('Laravel Logs cleanup completed.');
        Log::info("_______________________________________");
        \Log::debug("Laravel Logs Commands executed at " . Now());
        Log::info("_______________________________________");
    }
}
