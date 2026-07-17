<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use App\Listeners\UserLoggedIn;
use App\Listeners\UserLoggedOut;
use App\Models\Setting;
use App\Models\User;
use App\Models\MailQueue;
use App\Models\TicketFilter;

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

        // We use Composer for ticketFilters because AppServiceProvider::boot() is executed before the auth middleware authenticates the user
        // For this reason we can use auth() only inside the Composer
        // View::composer('*', function ($view) {
        View::composer('layouts.navigation', function ($view) { //This way the query is only executed for navigation.blade.php, not for each view in the application.

            $ticketFilters = collect();

            if (Schema::hasTable('ticket_filters') && Auth::check()) {
                $ticketFilters = TicketFilter::where('created_by', Auth::id())
                    ->orderBy('name')
                    ->get();
            }

            $view->with('ticketFilters', $ticketFilters);
        });

        View::share('settings', $settings);
        View::share('usersOnlineStatus', $usersOnlineStatus);
        View::share('mailQueues', $mailQueues);
        View::share('mailQueueCount', $mailQueueCount);
    }
}
