<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">                
                <div class="d-flex gap-2 flex-wrap">
                    {{ __("My Tickets") }}           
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
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($userTickets) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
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
                                <th>{{ __('Deleted At') }}</th>
                                <th>{{__('Options') }}</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @if (count($userTickets) > 0)
                                @foreach($userTickets as $ticket)
                                    <tr>
                                        <td>{{ $ticket->id }}</td>
                                        <td>{{ $ticket->ticket_number }}</td>
                                        <td>{{ $ticket->status }}</td>
                                        <td>{{ $ticket->priority }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($ticket->title, 50, '…') }}</td>
                                        <td>{{ $ticket->customer }}</td>
                                        <td>{!! $ticket->assignedOwner['name'] ?? ''!!}</td>
                                        <td>{!! $ticket->createdBy['name'] ?? ''!!}</td>
                                        <td>{{ $ticket->deleted_at }}</td>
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