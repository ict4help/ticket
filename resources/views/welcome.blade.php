<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            @include('partials.stylesheets')
        @endif

        <!-- Bootstrap 5.3 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                background: #FDFDFC;
                min-height: 100vh;
            }

            .welcome-card {
                border: 1px solid rgba(0,0,0,.1);
                border-radius: .75rem;
                overflow: hidden;
            }

            .logo-side {
                background: #fff;
                min-height: 450px;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
            }

            .content-side {
                background: #fff;
                padding: 3rem;
            }

            .timeline {
                list-style: none;
                padding: 0;
                margin: 0;
            }

            .timeline li {
                position: relative;
                padding-left: 35px;
                padding-bottom: 20px;
            }

            .timeline li:not(:last-child)::before {
                content: "";
                position: absolute;
                left: 8px;
                top: 20px;
                bottom: 0;
                width: 2px;
                background: #ddd;
            }

            .timeline-dot {
                position: absolute;
                left: 0;
                top: 5px;
                width: 18px;
                height: 18px;
                border-radius: 50%;
                border: 1px solid #ddd;
                background: #fff;
            }

            .timeline-dot::after {
                content: "";
                width: 8px;
                height: 8px;
                background: #bbb;
                border-radius: 50%;
                position: absolute;
                top: 4px;
                left: 4px;
            }

            .btn-dark-custom {
                background: #1b1b18;
                color: white;
                border-color: #1b1b18;
            }

            .btn-dark-custom:hover {
                background: #000;
                border-color: #000;
                color: #fff;
            }

            @media (max-width: 991px) {
                .content-side {
                    padding: 2rem;
                }

                .logo-side {
                    min-height: 300px;
                }
            }
        </style>
    </head>

    <body class="d-flex flex-column">
        <div class="container py-2 justify-content-center">

            @if (Route::has('login'))
                <header class="mb-4">
                    <div class="d-flex justify-content-end gap-2">

                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-outline-dark">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-link text-dark text-decoration-none">
                                Log in
                            </a>

                            <!-- @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-dark">
                                    Register
                                </a>
                            @endif -->

                        @endauth
                    </div>
                </header>
            @endif

            <div class="row justify-content-center">
                <div class="col-xl-9">
                    <div class="row g-0 welcome-card shadow-sm">
                        <!-- Left -->
                        <div class="col-lg-6 order-2 order-lg-1">
                            <div class="content-side">
                                <h2 class="h4 mb-3">
                                    Let's get started
                                </h2>

                                <p class="text-secondary mb-4">
                                    With so many options available to you,
                                    we suggest you start with the following:
                                </p>

                                <ul class="timeline">
                                    <li>
                                        <span class="timeline-dot"></span>

                                        Read the
                                        <a href="https://tmsdemo.allinsidemarket.eu/documentation"
                                           target="_blank"
                                           class="link-danger fw-semibold ms-1">
                                            Documentation →
                                        </a>
                                    </li>

                                    <li>
                                        <span class="timeline-dot"></span>

                                        Read the
                                        <a href="https://allinside.eu/ticket-system/ticket-system-installation-guide"
                                           target="_blank"
                                           class="link-danger fw-semibold ms-1">
                                            Installation →
                                        </a>
                                    </li>

                                    <li>
                                        <span class="timeline-dot"></span>

                                        Watch video tutorials at
                                        <a href="https://youtu.be/gKHI0T6fxGQ"
                                           target="_blank"
                                           class="link-danger fw-semibold ms-1">
                                            TMS →
                                        </a>
                                    </li>
                                </ul>

                                <div class="mt-4">
                                    <a href="https://allinsidemarket.eu"
                                       target="_blank"
                                       class="btn btn-dark-custom">
                                        MARKETPLACE
                                    </a>
                                </div>

                                <p class="text-secondary mt-3 mb-0">

                                    v{{ config('app.version') }} - Application -

                                    <a href="https://allinside.eu/ticket-system"
                                       target="_blank"
                                       class="link-danger fw-semibold ms-2">

                                        View changelog →
                                    </a>
                                </p>

                                <p class="text-secondary mt-3 mb-0">

                                    v{{ app()->version() }} - Framework - 

                                    <a href="https://github.com/laravel/framework/blob/13.x/CHANGELOG.md"
                                       target="_blank"
                                       class="link-danger fw-semibold ms-2">

                                        View changelog →
                                    </a>
                                </p>
                            </div>
                        </div>

                        <!-- Right -->
                        <div class="col-lg-6 order-1 order-lg-2 p-2">
                            <div class="logo-side">
                                <x-application-logo />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>