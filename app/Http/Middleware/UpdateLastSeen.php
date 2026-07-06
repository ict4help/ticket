<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class UpdateLastSeen
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {

            Auth::user()
                ->onlineStatus()
                ->update([
                    'last_seen_at' => now(),
                    'is_online'    => true,
                ]);
        }

        return $next($request);
    }
}
