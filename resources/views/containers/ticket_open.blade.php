<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <div class="d-flex gap-2">
                    <a href="{{ route('tickets.list', ['status' => 'Open', 'owner' => 'me']) }}" class="text-white">My {{ __('Open') }}<span class="badge">({{ $myOpenTicketsCount }})</a>
                    <span class="text-white">|</span>
                    <a href="{{ route('tickets.list', ['status' => 'Unresolved', 'owner' => 'me']) }}" class="text-white">{{ __('Unresolved') }}<span class="badge">({{ $myUnresolvedTicketsCount }})</a>
                    <span class="text-white">|</span>
                    <a href="{{ route('tickets.list', ['status' => 'Closed', 'owner' => 'me']) }}" class="text-white">{{ __('Closed') }}<span class="badge">({{ $myClosedTicketsCount }})</a>
                    <span class="text-white">|</span>
                    <a href="{{ route('tickets.list', ['status' => 'Junk', 'owner' => 'me']) }}" class="text-white">{{ __('Junk') }}<span class="badge">({{ $myJunkTicketsCount }})</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row justify-content-center p-3">
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($myOpenTickets) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                        <thead>
                            <tr class="text-bg-secondary">
                                <th class="text-center"><input type="checkbox" id="select-all"></th>
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('T#') }}</th>
                                <th>{{ __('Department') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Owner') }}</th>
                                <th>{{ __('Articles') }}</th>
                                <th>{{ __('Created By') }}</th>
                                <th>{{__('Options') }}</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @if (count($myOpenTickets) > 0)
                                @foreach($myOpenTickets as $ticket)
                                    <tr>
                                        <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $ticket->id }}"></td>
                                        <td>{{ $ticket->id }}</td>
                                        <td>{{ $ticket->ticket_number }}</td>
                                        <td>{{ $ticket->department?->name }}</td>
                                        <td>{{ $ticket->status }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($ticket->title, 50, '…') }}</td>
                                        <td>{{ $ticket->customer }}</td>
                                        <td>{!! $ticket->assignedOwner['name'] ?? ''!!}</td>
                                        <td>{{ $ticket->articlesWithTrashed->count() }}</td>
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