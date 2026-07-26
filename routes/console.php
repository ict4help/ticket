<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Setting;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

if (Schema::hasTable('settings')) {
    $cronEnabled = Setting::first()?->cronjobstatus === 'Disabled';
}else{
    $cronEnabled = 'Disabled';
}

//withoutOverlapping() uses Laravel cache to create a lock
//If tickets:fetch-emails encounters a fatal error or the process gets stuck, the lock may remain active until it expires in 10 minutes.
Schedule::command('tickets:fetch-emails')->everyMinute()->withoutOverlapping(10)->when(fn () => $cronEnabled);
Schedule::command('mail:process-queue')->everyMinute()->withoutOverlapping(10)->when(fn () => $cronEnabled);
Schedule::command('users:offline')->everyMinute()->when(fn () => $cronEnabled);
