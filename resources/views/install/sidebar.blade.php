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
            min-height: 300px;
            display: flex;
            align-items: top;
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

<body class="row py-2 justify-content-center">
	<div class="col-md-12 order-1 order-lg-2 p-2">
        <div class="logo-side">
            <x-application-logo />
        </div>
    </div>

    <div class="col-md-12 order-1 order-lg-2 p-2">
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
                    <a href="https://allinside.eu/ticket-system/ticket-system-installation-guide"
                       target="_blank"
                       class="link-danger fw-semibold ms-1">
                        Documentation →
                    </a>
                </li>

                <li>
                    <span class="timeline-dot"></span>

                    Watch video tutorials at
                    <a href="https://allinside.eu/ticket-system"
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
</body>