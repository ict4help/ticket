<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-0 fw-semibold">{{ __('My Owned Tickets') }}</h5>
                        <small class="text-muted">{{ __('Ticket overview') }}</small>
                    </div>

                    <i class="bi bi-ticket-perforated fs-3 text-secondary"></i>
                </div>

                <div class="row g-3">

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="text-muted small mb-2">
                                {{ __('Total Tickets') }}
                            </div>

                            <h2 class="fw-bold mb-0">
                                {{ $ticketsCount }}
                            </h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="text-muted small mb-2">
                                <i class="bi bi-circle-fill text-info me-1" style="font-size: .5rem;"></i>
                                {{ __('New') }}
                            </div>

                            <h2 class="fw-bold text-info mb-0">
                                {{ $ticketsNewCount }}
                            </h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="text-muted small mb-2">
                                <i class="bi bi-circle-fill text-primary me-1" style="font-size: .5rem;"></i>
                                {{ __('Open') }}
                            </div>

                            <h2 class="fw-bold text-primary mb-0">
                                {{ $ticketsOpenCount }}
                            </h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="text-muted small mb-2">
                                <i class="bi bi-circle-fill text-warning me-1" style="font-size: .5rem;"></i>
                                {{ __('Unresolved') }}
                            </div>

                            <h2 class="fw-bold text-warning mb-0">
                                {{ $ticketsUnresolvedCount }}
                            </h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="text-muted small mb-2">
                                <i class="bi bi-circle-fill text-success me-1" style="font-size: .5rem;"></i>
                                {{ __('Closed') }}
                            </div>

                            <h2 class="fw-bold text-success mb-0">
                                {{ $ticketsClosedCount }}
                            </h2>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="text-muted small mb-2">
                                <i class="bi bi-circle-fill text-danger me-1" style="font-size: .5rem;"></i>
                                {{ __('Junk') }}
                            </div>

                            <h2 class="fw-bold text-danger mb-0">
                                {{ $ticketsJunkCount }}
                            </h2>
                        </div>
                    </div>                    
                </div>
            </div>
        </div>
    </div>
</div>