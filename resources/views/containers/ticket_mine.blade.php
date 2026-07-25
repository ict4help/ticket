<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">                
                <div class="d-flex gap-2 flex-wrap">
                    {{ __("My Tickets") }}
                    <span class="text-white">|</span>
                    <a href="{{ route('tickets.list', ['status' => 'Open', 'createdBy' => 'me']) }}" class="text-white">{{ __('Open') }}<span class="badge">({{ $myOpenTicketsCount }})</a>
                    <span class="text-white">|</span>
                    <a href="{{ route('tickets.list', ['status' => 'Unresolved', 'createdBy' => 'me']) }}" class="text-white">{{ __('Unresolved') }}<span class="badge">({{ $myUnresolvedTicketsCount }})</a>
                    <span class="text-white">|</span>
                    <a href="{{ route('tickets.list', ['status' => 'Closed', 'createdBy' => 'me']) }}" class="text-white">{{ __('Closed') }}<span class="badge">({{ $myClosedTicketsCount }})</a>
                    <span class="text-white">|</span>
                    <a href="{{ route('tickets.list', ['status' => 'Junk', 'createdBy' => 'me']) }}" class="text-white">{{ __('Junk') }}<span class="badge">({{ $myJunkTicketsCount }})</a>                    
                </div>
                <a href="{{ route('ticket.create') }}" class="btn btn-sm btn-dark text-white">
                    <span class="badge">
                        <i class="bi bi-arrow-right-square"></i>
                    </span>
                    <b>{{ __('Create') }} {{ __('Ticket') }}</b>
                </a>                
            </div>
            <div class="card-body">
                <div class="row justify-content-center p-3">
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($tickets) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                        <thead>
                            <tr class="text-bg-secondary">
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Ticket #') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Priority') }}</th>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Owner') }}</th>
                                <th>{{ __('Created By') }}</th>
                                <th>{{__('Options') }}</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @if (count($tickets) > 0)
                                @foreach($tickets as $ticket)
                                    <tr>
                                        <td>{{ $ticket->id }}</td>
                                        <td>{{ $ticket->ticket_number }}</td>
                                        <td>{{ $ticket->status }}</td>
                                        <td>{{ $ticket->priority }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($ticket->title, 50, '…') }}</td>
                                        <td>{{ $ticket->customer }}</td>
                                        <td>{!! $ticket->assignedOwner['name'] ?? ''!!}</td>
                                        <td>{!! $ticket->createdBy['name'] ?? ''!!}</td>
                                        <td class="text-center">
                                            @if($ticket->created_by == auth()->id())
                                            <x-table.actions :model="$ticket" route="ticket" />
                                            @else
                                            <x-table.group.show :model="$ticket" route="ticket" />
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>