<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! File::exists(storage_path('installed.lock'))) {
            return $next($request);
        }

        // Default to Disabled if table doesn't exist yet

        if (Schema::hasTable('settings')) {
            $appStatus = Setting::first()->appstatus ?? 'Inactive';
        }else{
            $appStatus = 'Inactive';
        }

        $exceptRoutes = ['login', 'logout', 'password/*'];

        // Skip maintenance for these routes
        foreach ($exceptRoutes as $route) {
            if ($request->is($route)) {
                return $next($request);
            }
        }

        if ($appStatus === 'Inactive') {

            // If user is logged in and NOT admin
            if (Auth::check() && Auth::user()->role !== 'Admin') {
                Auth::logout(); // log out immediately
                $request->session()->invalidate(); // clear session
                $request->session()->regenerateToken();
                return response()->view('maintenance'); 
            }

            // If not logged in, just show maintenance page
            if (!Auth::check()) {
                return response()->view('maintenance'); 
            }
        }

        return $next($request);
    }
}
