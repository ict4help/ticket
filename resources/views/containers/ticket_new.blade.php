<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <div class="float-start">
                    <div class="fs-5">
                        {{ __("Tickets New") }} <i class="bi bi-arrow-right-circle"></i>
                    </div>
                    @if(auth()->user()->isAdmin())
                        <div class="text-muted">
                             - As you logged as Admin we show only 100 records just for debugger
                         </div>
                    @else                        
                    @endif
                </div>
                <div class="float-end">
                    <div class="d-flex gap-2 align-items-center">
                        <form method="POST" action="{{ route('emails.fetchAll') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                Mail Fetch
                            </button>
                        </form>

                        <form method="POST" action="{{ route('emails.sendAll') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-info">
                                Mail Queue Send
                            </button>
                        </form>

                        <a href="{{ route('ticket.create') }}" class="btn btn-sm btn-dark text-white">
                            <span class="badge">
                                <i class="bi bi-arrow-right-square"></i>
                            </span>
                            <b>{{ __('Create') }} {{ __('Ticket') }}</b>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row justify-content-center p-3">
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($newTickets) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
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
                                <th>{{ __('Created By') }}</th>
                                <th>{{__('Options') }}</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @if (count($newTickets) > 0)
                                @foreach($newTickets as $ticket)
                                    <tr>
                                        <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $ticket->id }}"></td>
                                        <td>{{ $ticket->id }}</td>
                                        <td>{{ $ticket->ticket_number }}</td>
                                        <td>{{ $ticket->department?->name }}</td>
                                        <td>{{ $ticket->status }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($ticket->title, 50, '…') }}</td>
                                        <td>{{ $ticket->customer }}</td>
                                        <td>{!! $ticket->assignedOwner['name'] ?? ''!!}</td>
                                        <td>{!! $ticket->createdBy['name'] ?? ''!!}</td>
                                        <td class="text-center">
                                            @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
                                            <x-table.createuser :model="$ticket" route="ticket" />
                                            @endif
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