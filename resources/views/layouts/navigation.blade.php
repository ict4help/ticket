<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fs-6">
    <div class="container-fluid">

        <!-- Logo -->
        <a class="navbar-brand ms-2" href="{{ url('/') }}">
            <x-application-logo-a />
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

                @auth

                    <li class="nav-item">
                        <a href="{{ route('dashboard.index') }}" class="nav-link {{ request()->routeIs('dashboard.index') ? 'active fw-semibold' : '' }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('ticket.index') }}" class="nav-link {{ request()->routeIs('ticket.*') ? 'active fw-semibold' : '' }}">
                            {{ __('Tickets') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('article.index') }}" class="nav-link {{ request()->routeIs('article.*') ? 'active fw-semibold' : '' }}">
                            {{ __('Articles') }}
                        </a>
                    </li>

                    @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
                        <li>
                            <a class="nav-link {{ request()->routeIs('note.*') ? 'active fw-semibold' : '' }}" href="{{ route('note.index') }}">
                                {{ __('Note') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mailqueue.*') ? 'active fw-semibold' : '' }}" href="{{ route('mailqueue.index') }}">
                                 {{ __('Mail Queue') }}
                            
                            @if ($mailQueueCount > 0)
                                 <span class="badge text-bg-danger">{{ $mailQueueCount }}</span>
                             @else
                             @endif
                             </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mailflow.*') ? 'active fw-semibold' : '' }}" href="{{ route('mailflow.index') }}">
                                 {{ __('Mail Flow') }}
                             </a>
                        </li>                    

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-funnel"></i> {{ __('Filters') }}
                            </a>
                            <ul class="dropdown-menu">
                                <div class="d-flex justify-content-between align-items-center px-3 py-2">
                                    <li>
                                        <a class="nav-link {{ request()->routeIs('filterTicketMain.*') ? 'active fw-semibold' : '' }}" href="{{ route('filter.filterTicketMain') }}">
                                            {{ __('Ticket') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="nav-link {{ request()->routeIs('filterArticleMain.*') ? 'active fw-semibold' : '' }}" href="{{ route('filter.filterArticleMain') }}">
                                            {{ __('Article') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="nav-link {{ request()->routeIs('filterNoteMain.*') ? 'active fw-semibold' : '' }}" href="{{ route('filter.filterNoteMain') }}">
                                            {{ __('Note') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="nav-link {{ request()->routeIs('filterCompanyMain.*') ? 'active fw-semibold' : '' }}" href="{{ route('filter.filterCompanyMain') }}">
                                            {{ __('Company') }}
                                        </a>
                                    </li>
                                </div>
                            </ul>                       
                        </li>
                    @elseif(auth()->user()->isUser())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-funnel"></i> {{ __('Filters') }}
                            </a>
                            <ul class="dropdown-menu">
                                <div class="d-flex justify-content-between align-items-center px-3 py-2">
                                    <li>
                                        <a class="nav-link {{ request()->routeIs('filterTicketMain.*') ? 'active fw-semibold' : '' }}" href="{{ route('filter.filterTicketMain') }}">
                                            {{ __('Ticket') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a class="nav-link {{ request()->routeIs('filterArticleMain.*') ? 'active fw-semibold' : '' }}" href="{{ route('filter.filterArticleMain') }}">
                                            {{ __('Article') }}
                                        </a>
                                    </li>

                                </div>
                            </ul>                       
                        </li>
                    @else
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-funnel"></i> {{ __('Show Filters') }}
                        </a>

                        <ul class="dropdown-menu">
                            @forelse($filters as $filter)
                                <div class="d-flex justify-content-between align-items-center px-3 py-2">
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('filter.show', $filter) }}">
                                            {{ $filter->name }}
                                        </a>
                                    </li>
                                    <x-table.group.delete :model="$filter" route="filter" compact />
                                </div>
                            @empty
                                <li>
                                    <span class="dropdown-item-text text-muted">
                                        {{ __('No filters found') }}
                                    </span>
                                </li>
                            @endforelse
                        </ul>
                    </li>
                @endauth

            </ul>

            <!-- Right menu -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">

                    @auth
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
                                    {{ __('Profile') }}
                                </a>
                            </li>

                            @if(Auth::user()->role == 'Admin')
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('setting.index') }}">
                                        {{ __('Setting') }}
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('company.index') }}">
                                        {{ __('Company') }}
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('department.index') }}">
                                        {{ __('Department') }}
                                    </a>
                                </li>
                                

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('user.index') }}">
                                        {{ __('Users') }}
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('useraction.index') }}">
                                        {{ __('Action Logs') }}
                                    </a>
                                </li>

                                <li>
                                    <form action="{{ route('artisan.cleanup') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            {{ __('Apllication Cleanup') }}
                                        </button>
                                    </form>
                                </li>
                            @elseif(Auth::user()->role == 'Agent')
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('artisan.cleanup') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            {{ __('Apllication Cleanup') }}
                                        </button>
                                    </form>
                                </li>
                            @else
                            @endif

                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item"
                                   href="{{ url('documentation') }}">
                                    {{ __('Documentation') }}
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button type="submit" class="dropdown-item">
                                        {{ __('Log Out') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>