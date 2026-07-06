<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserOnlineStatus;

class OfflineUsersCommand extends Command
{
    protected $signature = 'users:offline';
    protected $description = 'Mark inactive users as offline';

    public function handle(): int
    {
        UserOnlineStatus::where('is_online', true)
            ->where('last_seen_at', '<', now()->subMinutes(5))
            ->update([
                'is_online'      => false,
                'last_logout_at' => now(),
            ]);

        return self::SUCCESS;
    }
}
