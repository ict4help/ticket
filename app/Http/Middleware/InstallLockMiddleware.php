<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\File;

class InstallLockMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $allowed = ['install.*', 'getLogo', 'getIcon',];

        $installed = File::exists(storage_path('installed.lock'));

        if (! $installed && ! collect($allowed)->contains(fn ($route) => $request->routeIs($route))) {
            return redirect()->route('install.welcome');
        }

        return $next($request);
    }
}
