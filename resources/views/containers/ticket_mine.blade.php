<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                {{ __("My Tickets") }}
            </div>
            <div class="card-body">
                <div class="row justify-content-center p-3">
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($myTickets) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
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
                            @if (count($myTickets) > 0)
                                @foreach($myTickets as $ticket)
                                    <tr>
                                        <td>{{ $ticket->id }}</td>
                                        <td>{{ $ticket->ticket_number }}</td>
                                        <td>{{ $ticket->status }}</td>
                                        <td>{{ $ticket->priority }}</td>
                                        <td>{{ $ticket->title }}</td>
                                        <td>{{ $ticket->customer }}</td>
                                        <td>{!! $ticket->assignedOwner['name'] ?? ''!!}</td>
                                        <td>{!! $ticket->createdBy['name'] ?? ''!!}</td>
                                        <td class="text-center">
                                            <x-table.actions :model="$ticket" route="ticket" />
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