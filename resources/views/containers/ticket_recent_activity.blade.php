<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-0 fw-semibold">{{ __('Ticket Recent Activity') }}</h5>
                        <small class="text-muted">{{ __('Users activity overview') }}</small>
                    </div>

                    <i class="bi bi-ticket-detailed fs-3 text-success"></i>
                </div>
                @foreach($ticketRecentActivities as $ticket)
                    <div class="d-flex mb-3">
                        <div class="me-3" style="width:25%;">
                            @if($ticket->status == 'New')
                                <a href="{{ route('ticket.show', $ticket->id) }}"><i class="bi bi-plus-circle text-primary"> {{ __('New') }}</i></a>
                            @elseif($ticket->status == 'Open')
                                <a href="{{ route('ticket.show', $ticket->id) }}"><i class="bi bi-folder2-open text-info"> {{ __('Open') }}</i></a>
                            @elseif($ticket->status == 'Unresolved')
                                <a href="{{ route('ticket.show', $ticket->id) }}"><i class="bi bi-x-circle text-success"> {{ __('Unresolved') }}</i></a>
                            @elseif($ticket->status == 'Closed')
                                <a href="{{ route('ticket.show', $ticket->id) }}"><i class="bi bi-x-circle text-success"> {{ __('Closed') }}</i></a>
                            @elseif($ticket->status == 'Junk')
                                <a href="{{ route('ticket.show', $ticket->id) }}"><i class="bi bi-x-circle text-danger"> {{ __('Junk') }}</i></a>
                            @endif
                        </div>

                        <div style="width:75%;">
                            <strong>T#{{ $ticket->id }}</strong> - <small class="text-muted">{{ $ticket->updated_at->diffForHumans() }}</small><br>
                            <small class="text-muted">
                                Created by - {{ $ticket->createdBy?->name ?? 'Unknown' }}<br> 
                                Owned by - {{ $ticket->assignedOwner?->name ?? 'Unassigned' }} 
                            </small>
                            <br>{{ \Illuminate\Support\Str::limit($ticket->title, 50, '…') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
                