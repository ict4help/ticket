<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-0 fw-semibold">{{ __('Ticket Recent Activity') }}</h5>
                        <small class="text-muted">{{ __('Users activity overview') }}</small>
                    </div>

                    <i class="bi bi-broadcast fs-3 text-success"></i>
                </div>
                @foreach($recentActivities as $ticket)
                    <div class="d-flex mb-3">
                        <div class="me-2">
                            @if($ticket->status == 'New')
                                <i class="bi bi-plus-circle text-primary"> {{ __('New') }}</i>
                            @elseif($ticket->status == 'Open')
                                <i class="bi bi-folder2-open text-info"> {{ __('Open') }}</i>
                            @elseif($ticket->status == 'Pending')
                                <i class="bi bi-folder2-open text-warning"> {{ __('Pending') }}</i>
                            @elseif($ticket->status == 'Resolved')
                                <i class="bi bi-check-circle text-success"> {{ __('Resolved') }}</i>
                            @elseif($ticket->status == 'Closed')
                                <i class="bi bi-x-circle text-secondary"> {{ __('Closed') }}</i>
                            @endif
                        </div>

                        <div>
                            <strong>T#{{ $ticket->id }} - </strong>{{ Str::limit($ticket->title, 30, '…') }}<br>
                            <small class="text-muted">
                                by {{ $ticket->assignedOwner?->name ?? 'Unassigned' }} - {{ $ticket->updated_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
                