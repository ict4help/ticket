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
    /*public function handle(Request $request, Closure $next): Response
    {

        // $lockFilePath = base_path('install/installed.lock');
        $lockFilePath = storage_path('installed.lock');

        // If app is installed and NOT trying to view step3, redirect to home
        if (File::exists($lockFilePath)) {
            if (!session()->has('step') || session('step') !== '3') {
                return redirect('/');
            }
        }
        
        return $next($request);
    }*/

    public function handle(Request $request, Closure $next): Response
    {
        $installed = File::exists(storage_path('installed.lock'));

        if (! $installed && ! $request->is('install*')) {
            return redirect()->route('install.welcome');
        }

        if ($installed && $request->is('install*')) {
            return redirect('/');
        }

        return $next($request);
    }
}
