<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Logout;
use App\Models\UserOnlineStatus;
use App\Models\UserAction;

class UserLoggedOut
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Logout $event): void
    {
        if (!$event->user) return;

        UserOnlineStatus::updateOrCreate(
            ['user_id' => $event->user->id],
            [
                'is_online' => false,
                'last_logout_at' => now(),
                'last_seen_at' => now(),
            ]
        );

        UserAction::create([
            'user_id' => $event->user->id,
            'action' => 'logged out',
            'app_table'  => 'users',
            'ip' => request()->ip(),
            'app_record_id'   => $event->user->id, // the app_record_id is the user ID in this case
            'changes' => null,
        ]);
    }
}
