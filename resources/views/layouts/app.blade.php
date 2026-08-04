<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Ticket Management System (TMS) on Allinsidemarket platform is a sophisticated solution designed to streamline and automate the process of tracking tickets for customers.">
        <meta name="author" content="Allinside" />
        <meta name="contact" content="contact@allinsidemarket.eu" />
        <meta name="copyright" content="AllinsideMarket" />
        <meta name="keywords" content="ticket, helpdesk, support, allinside, web, codes, script, market, games, software, programs, laravel, php, javascript, blog, miscelaneous" />
        <link rel="canonical" href="https://tms.allinsidemarket.eu">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TMS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @include('partials.stylesheets')

        <!-- Page-specific CSS -->
        @stack('styles')
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <div class="sticky-top border-bottom shadow-lg">
                @if(isset($appStatus) && $appStatus === 'Inactive' && Auth::check() && Auth::user()->role === 'Admin')
                    <div class="alert alert-warning d-flex justify-content-between align-items-center mb-0" style="border-radius:0;">
                        <span>
                            ⚠️ The site is currently in Maintenance Mode. Only Admin can access the site.
                        </span>
                        <form method="POST" action="{{ route('admin.maintenance.toggle') }}" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-{{ $appStatus === 'Inactive' ? 'danger' : 'success' }}">
                                {{ $appStatus === 'Inactive' ? 'Desactivate Maintenance Mode' : 'Activate Maintenance Mode' }}
                            </button>
                        </form>
                    </div>
                @endif
                @if ($isInstalled)
                    @include('layouts.navigation')
                @endif
            </div>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="container-xl py-3">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @include('partials.messagess')
                <div class="row justify-content-center py-2 p-2">
                    <div class="col-md-9 mb-4 py-2">                
                        {{ $slot }}
                    </div>
                    <div class="col-md-3 mb-4 py-2">                
                        {{ $right ?? '' }}
                    </div>
                </div>
            </main>
            <footer class="px-4 py-2 fixed-bottom" style="background:#3F4E5E;">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center menu-text">

                    <div class="text-center text-md-start">
                        <a href="https://allinside.eu" target="_blank" style="color:#9eaaba;">Powered by Allinside</a>
                        <a href="{{ url('/home') }}" style="color:#9eaaba;"> - Copyright &copy; {{ date('Y') }}</a>
                        <span class="d-block d-md-inline" style="color:#9eaaba;"> - {{ $appSetting->appname ?? '' }} - v{{ $appSetting->appversion ?? '2.1.0' }}</span>
                    </div>

                    <div class="mt-2 mt-md-0 text-center text-md-end" style="color:#9eaaba;">
                        {{ $appSetting->timezone ?? '' }} | <span id="weekday"></span> <span id="live-clock"></span>
                    </div>

                </div>
            </footer>
        </div>
        <!-- Page-specific JS -->
        @stack('scripts')

        @include('partials.javascripts')        
    </body>
</html>
