<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container-fluid">

        <!-- Logo -->
        <a class="navbar-brand ms-2" href="{{ route('dashboard.index') }}">
            <x-application-logo-xs />
        </a>

        <!-- Hamburger -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Left menu -->
            <ul class="navbar-nav me-auto mb-2 ms-2 mb-lg-0 gap-3">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard.index') ? 'active fw-semibold' : '' }}"
                       href="{{ route('dashboard.index') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('ticket.*') ? 'active fw-semibold' : '' }}"
                       href="{{ route('ticket.index') }}">
                        Tickets
                    </a>
                </li>

                @if(Auth::user()->role == 'Admin')
                    <li class="nav-item">
                        <form action="{{ route('artisan.cleanup') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link text-decoration-none">
                                Artisan Cleanup
                            </button>
                        </form>
                    </li>
                @endif

            </ul>

            <!-- Right menu -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        {{ Auth::user()->name }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('profile.edit') }}">
                                Profile
                            </a>
                        </li>

                        @if(Auth::user()->role == 'Admin')

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('user.index') }}">
                                    Users
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('useraction.index') }}">
                                    Logs
                                </a>
                            </li>

                            <li>
                                <form action="{{ route('artisan.cleanup') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        Artisan Cleanup
                                    </button>
                                </form>
                            </li>

                        @endif

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="dropdown-item">
                                    Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>