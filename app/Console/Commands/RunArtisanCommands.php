<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\General;

class RunArtisanCommands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:artisancommands';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run Artisan Commands for View, Language, Config, Cache, Dump-Autoload, Route clear';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        \Artisan::call('cache:clear');
        \Artisan::call('cache:forget available_locales');
        \Artisan::call('config:clear');
        \Artisan::call('view:clear');
        \Artisan::call('route:clear');
        shell_exec('composer dump-autoload');
        \Artisan::call('optimize:clear');
        // \Artisan::call('key:generate');

        $this->info('Artisan Commands executed.');
        Log::info("_______________________________________");
        \Log::debug("Artisan Commands executed at " . Now());
        Log::info("_______________________________________");
    }
}
