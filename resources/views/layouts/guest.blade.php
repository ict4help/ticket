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

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.stylesheets')
</head>
<body class="bg-body-tertiary">

    <div class="container min-vh-100 d-flex flex-column align-items-center py-5">

        <!-- Logo -->
        <div class="mb-4 text-center">
            <a href="{{ url('/') }}">
                <x-application-logo-a-sm />
            </a>
        </div>

        <!-- Card -->
        <div class="card shadow border-0" style="max-width: 420px; width:100%;">
            <div class="card-body p-4">
                {{ $slot }}
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.javascripts')

</body>
</html>