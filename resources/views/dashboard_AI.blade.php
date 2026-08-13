<x-app-layout>
@push('styles')
<style>
    .tms-dashboard {
        --tms-primary: #3f4e5e;
        --tms-border: #e9ecef;
        --tms-muted: #6c757d;
        --tms-bg: #f6f8fa;
    }

    .tms-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .tms-page-header h2 {
        font-size: 1.45rem;
        font-weight: 700;
        margin: 0;
        color: #212529;
    }

    .tms-page-header p {
        margin: .3rem 0 0;
        color: var(--tms-muted);
        font-size: .88rem;
    }

    .tms-stat {
        background: #fff;
        border: 1px solid var(--tms-border);
        border-radius: 14px;
        padding: 1.1rem;
        height: 100%;
        transition: all .2s ease;
    }

    .tms-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,.06);
    }

    .tms-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: .85rem;
    }

    .tms-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f3f5;
        color: var(--tms-primary);
        font-size: 1.1rem;
    }

    .tms-stat-label {
        font-size: .78rem;
        font-weight: 600;
        color: var(--tms-muted);
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .tms-stat-value {
        font-size: 1.65rem;
        line-height: 1;
        font-weight: 700;
        color: #212529;
    }

    .tms-dashboard-card {
        background: #fff;
        border: 1px solid var(--tms-border);
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
    }

    .tms-dashboard-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.15rem;
        border-bottom: 1px solid var(--tms-border);
    }

    .tms-dashboard-card-title {
        font-weight: 700;
        font-size: .95rem;
        color: #212529;
        margin: 0;
    }

    .tms-dashboard-card-subtitle {
        color: var(--tms-muted);
        font-size: .76rem;
        margin-top: .2rem;
    }

    .tms-dashboard-card-body {
        padding: 1.15rem;
    }

    .tms-chart {
        position: relative;
        height: 300px;
    }

    .tms-chart-sm {
        position: relative;
        height: 285px;
    }

    @media (max-width: 991.98px) {
        .tms-page-header {
            align-items: flex-start;
            gap: 1rem;
        }

        .tms-stat-value {
            font-size: 1.4rem;
        }
    }

    @media (max-width: 575.98px) {
        .tms-page-header {
            flex-direction: column;
        }
    }
</style>
@endpush

<div class="tms-dashboard">

    {{-- Header --}}
    <div class="tms-page-header">
        <div>
            <h2>{{ __('Dashboard') }}</h2>
            <p>{{ __('Welcome back. Here is an overview of your support activity.') }}</p>
        </div>

        <a href="{{ route('ticket.create') }}" class="btn btn-dark">
            <i class="bi bi-plus-lg me-1"></i>
            {{ __('New Ticket') }}
        </a>
    </div>

    @if(auth()->user()->isAdmin())

        {{-- Main dashboard --}}
        <div class="row g-3 mb-3">

            <div class="col-6 col-xl">
                <div class="tms-stat">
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
                <div class="tms-stat">
                    <div class="tms-stat-top">
                        <div class="tms-stat-icon">
                            <i class="bi bi-plus-circle"></i>
                        </div>
                    </div>
                    <div class="tms-stat-label">{{ __('New') }}</div>
                    <div class="tms-stat-value mt-2">{{ $ticketsNewCount ?? 0 }}</div>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="tms-stat">
                    <div class="tms-stat-top">
                        <div class="tms-stat-icon">
                            <i class="bi bi-folder2-open"></i>
                        </div>
                    </div>
                    <div class="tms-stat-label">{{ __('Open') }}</div>
                    <div class="tms-stat-value mt-2">{{ $ticketsOpenCount ?? 0 }}</div>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="tms-stat">
                    <div class="tms-stat-top">
                        <div class="tms-stat-icon">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                    </div>
                    <div class="tms-stat-label">{{ __('Unresolved') }}</div>
                    <div class="tms-stat-value mt-2">{{ $ticketsUnresolvedCount ?? 0 }}</div>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="tms-stat">
                    <div class="tms-stat-top">
                        <div class="tms-stat-icon">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                    <div class="tms-stat-label">{{ __('Closed') }}</div>
                    <div class="tms-stat-value mt-2">{{ $ticketsClosedCount ?? 0 }}</div>
                </div>
            </div>

        </div>

        {{-- Charts --}}
        <div class="row g-3 mb-3">

            <div class="col-xl-7">
                <div class="tms-dashboard-card">
                    <div class="tms-dashboard-card-header">
                        <div>
                            <div class="tms-dashboard-card-title">
                                {{ __('Tickets by Status') }}
                            </div>
                            <div class="tms-dashboard-card-subtitle">
                                {{ __('Current ticket distribution') }}
                            </div>
                        </div>

                        <i class="bi bi-bar-chart-line text-muted"></i>
                    </div>

                    <div class="tms-dashboard-card-body">
                        <div class="tms-chart">
                            <canvas id="ticketsStatusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="tms-dashboard-card">
                    <div class="tms-dashboard-card-header">
                        <div>
                            <div class="tms-dashboard-card-title">
                                {{ __('Tickets by Priority') }}
                            </div>
                            <div class="tms-dashboard-card-subtitle">
                                {{ __('Priority distribution') }}
                            </div>
                        </div>

                        <i class="bi bi-pie-chart text-muted"></i>
                    </div>

                    <div class="tms-dashboard-card-body">
                        <div class="tms-chart-sm">
                            <canvas id="ticketsPriorityChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Activity --}}
        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="tms-dashboard-card">
                    <div class="tms-dashboard-card-header">
                        <div>
                            <div class="tms-dashboard-card-title">
                                {{ __('Ticket Activity') }}
                            </div>
                            <div class="tms-dashboard-card-subtitle">
                                {{ __('Tickets created throughout the day') }}
                            </div>
                        </div>

                        <i class="bi bi-activity text-muted"></i>
                    </div>

                    <div class="tms-dashboard-card-body">
                        <div class="tms-chart">
                            <canvas id="ticketsHourChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent activity --}}
        <div class="row g-3">

            <div class="col-xl-7">
                <div class="tms-dashboard-card">
                    <div class="tms-dashboard-card-header">
                        <div>
                            <div class="tms-dashboard-card-title">
                                {{ __('Recent Tickets') }}
                            </div>
                            <div class="tms-dashboard-card-subtitle">
                                {{ __('Latest ticket activity') }}
                            </div>
                        </div>

                        <a href="{{ route('ticket.index') }}"
                           class="small text-decoration-none">
                            {{ __('View all') }}
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="tms-dashboard-card-body">
                        @foreach($ticketRecentActivities ?? [] as $ticket)
                            <div class="d-flex align-items-center py-3
                                @unless($loop->last) border-bottom @endunless">

                                <div class="me-3">
                                    @if($ticket->status == 'New')
                                        <span class="badge rounded-pill text-bg-primary">
                                            {{ __('New') }}
                                        </span>
                                    @elseif($ticket->status == 'Open')
                                        <span class="badge rounded-pill text-bg-info">
                                            {{ __('Open') }}
                                        </span>
                                    @elseif($ticket->status == 'Unresolved')
                                        <span class="badge rounded-pill text-bg-warning">
                                            {{ __('Unresolved') }}
                                        </span>
                                    @elseif($ticket->status == 'Closed')
                                        <span class="badge rounded-pill text-bg-success">
                                            {{ __('Closed') }}
                                        </span>
                                    @elseif($ticket->status == 'Junk')
                                        <span class="badge rounded-pill text-bg-danger">
                                            {{ __('Junk') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="flex-grow-1 min-width-0">
                                    <a href="{{ route('ticket.show', $ticket->id) }}"
                                       class="fw-semibold text-decoration-none text-dark">
                                        T#{{ $ticket->ticket_number ?? $ticket->id }}
                                    </a>

                                    <div class="text-truncate small mt-1">
                                        {{ \Illuminate\Support\Str::limit($ticket->title, 70, '…') }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $ticket->createdBy?->name ?? __('Unknown') }}
                                        →
                                        {{ $ticket->assignedOwner?->name ?? __('Unassigned') }}
                                    </small>
                                </div>

                                <small class="text-muted ms-3 text-nowrap">
                                    {{ $ticket->updated_at->diffForHumans() }}
                                </small>

                            </div>
                        @endforeach

                        @if(empty($ticketRecentActivities) || count($ticketRecentActivities) === 0)
                            <div class="text-center py-4 text-muted">
                                {{ __('No recent ticket activity.') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="tms-dashboard-card">
                    <div class="tms-dashboard-card-header">
                        <div>
                            <div class="tms-dashboard-card-title">
                                {{ __('Ticket Overview') }}
                            </div>
                            <div class="tms-dashboard-card-subtitle">
                                {{ __('Current ticket status') }}
                            </div>
                        </div>

                        <i class="bi bi-ticket-detailed text-muted"></i>
                    </div>

                    <div class="tms-dashboard-card-body">
                        <div class="row g-3">

                            <div class="col-6">
                                <div class="small text-muted">{{ __('New') }}</div>
                                <div class="fs-4 fw-bold">
                                    {{ $ticketsNewCount ?? 0 }}
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="small text-muted">{{ __('Open') }}</div>
                                <div class="fs-4 fw-bold">
                                    {{ $ticketsOpenCount ?? 0 }}
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="small text-muted">{{ __('Unresolved') }}</div>
                                <div class="fs-4 fw-bold">
                                    {{ $ticketsUnresolvedCount ?? 0 }}
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="small text-muted">{{ __('Closed') }}</div>
                                <div class="fs-4 fw-bold">
                                    {{ $ticketsClosedCount ?? 0 }}
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="small text-muted">{{ __('Junk') }}</div>
                                <div class="fs-4 fw-bold">
                                    {{ $ticketsJunkCount ?? 0 }}
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="small text-muted">{{ __('Users') }}</div>
                                <div class="fs-4 fw-bold">
                                    {{ $usersCount ?? 0 }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

    @elseif(auth()->user()->isAgent())

        @include('containers.ticket_chart_agent')

    @elseif(auth()->user()->isUser())

        @include('containers.ticket_chart_user')

    @endif

</div>

<x-slot:right>

    @if(auth()->user()->isAdmin())

        @include('containers.user_online')
        @include('containers.user_status_count')
        @include('containers.ticket_status_admin_count')
        @include('containers.ticket_recent_activity')

    @elseif(auth()->user()->isAgent())

        @include('containers.user_online')
        @include('containers.ticket_status_agent_count')
        @include('containers.ticket_recent_activity')

    @elseif(auth()->user()->isUser())

        @include('containers.ticket_status_user_count')
        @include('containers.ticket_recent_activity')

    @endif

</x-slot>
</x-app-layout>