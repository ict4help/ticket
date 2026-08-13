{{-- Dashboard Header --}}
<div class="row justify-content-center py-2 p-2 g-3">
    <div class="col-12 col-xl">
        <div class="tms-page-header stat-primary p-3 rounded">
            <div>
                <h2>{{ __('Dashboard') }}</h2>
                <p>{{ __('Welcome back. Here is an overview of your support activity.') }}</p>
            </div>

            <a href="{{ route('ticket.create') }}" class="btn btn-dark">
                <i class="bi bi-plus-lg me-1"></i>
                {{ __('New Ticket') }}
            </a>
        </div>
    </div>
</div>

<div class="row justify-content-center py-2 p-2 g-3 mb-3">

    <div class="col-6 col-xl">
        <div class="tms-stat stat-primary p-3">
            <div class="tms-stat-top">
                <div class="tms-stat-icon">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
            </div>
            <div class="tms-stat-label">{{ __('Total Tickets') }}</div>
            <div class="tms-stat-value mt-2">{{ $ticketsCount ?? 0 }}</div>
        </div>
    </div>

    <div class="col-6 col-xl">
        <div class="tms-stat stat-secondary p-3">
            <div class="tms-stat-top">
                <div class="tms-stat-icon">
                    <i class="bi bi-plus-circle"></i>
                </div>
            </div>
            <div class="tms-stat-label">{{ __('New') }}</div>
            <div class="tms-stat-value mt-2">{{ $ticketsNewCount ?? 0 }}
                <div class="tms-stat-value text-secondary float-end">
                    {{ $ticketsCount > 0 ? round(($ticketsNewCount / $ticketsCount) * 100, 2) : 0 }}%
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl">
        <div class="tms-stat stat-info p-3">
            <div class="tms-stat-top">
                <div class="tms-stat-icon">
                    <i class="bi bi-folder2-open"></i>
                </div>
            </div>
            <div class="tms-stat-label">{{ __('Open') }}</div>
            <div class="tms-stat-value mt-2">{{ $ticketsOpenCount ?? 0 }}
                <div class="tms-stat-value text-info float-end">
                    {{ $ticketsCount > 0 ? round(($ticketsOpenCount / $ticketsCount) * 100, 2) : 0 }}%
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl">
        <div class="tms-stat stat-warning p-3">
            <div class="tms-stat-top">
                <div class="tms-stat-icon">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
            </div>
            <div class="tms-stat-label">{{ __('Unresolved') }}</div>
            <div class="tms-stat-value mt-2">{{ $ticketsUnresolvedCount ?? 0 }}
                <div class="tms-stat-value text-warning float-end">
                    {{ $ticketsCount > 0 ? round(($ticketsUnresolvedCount / $ticketsCount) * 100, 2) : 0 }}%
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl">
        <div class="tms-stat stat-success p-3">
            <div class="tms-stat-top">
                <div class="tms-stat-icon">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
            <div class="tms-stat-label">{{ __('Closed') }}</div>
            <div class="tms-stat-value mt-2">{{ $ticketsClosedCount ?? 0 }}
                <div class="tms-stat-value text-success float-end">
                    {{ $ticketsCount > 0 ? round(($ticketsClosedCount / $ticketsCount) * 100, 2) : 0 }}%
                </div>
            </div>
        </div>
    </div>
</div>