<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use App\Listeners\UserLoggedIn;
use App\Listeners\UserLoggedOut;
use App\Models\Setting;
use App\Models\User;
use App\Models\MailQueue;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Event::listen(Login::class, UserLoggedIn::class);
        Event::listen(Logout::class, UserLoggedOut::class);

        if (Schema::hasTable('settings')) {
            $settings = Setting::orderBy('id', 'desc')->first();
        }else{
            $settings = null;
        }

        if (Schema::hasTable('users')) {
            $usersOnlineStatus = User::with('onlineStatus')->whereHas('onlineStatus', function ($q) {$q->where('is_online', true);})->get();
        }else {
            $usersOnlineStatus = null;
        }

        if (Schema::hasTable('mail_queues')) {
            $mailQueues = MailQueue::with(['article.ticket'])->where('status', 'Pending')->get();
            $mailQueueCount = $mailQueues->count();
        }else{
            $settings = null;
            $mailQueues = null;
            $mailQueueCount = null;
        }

        View::share('settings', $settings);
        View::share('usersOnlineStatus', $usersOnlineStatus);
        View::share('mailQueues', $mailQueues);
        View::share('mailQueueCount', $mailQueueCount);
    }
}
