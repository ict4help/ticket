<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <div class="text-left fs-4"><b>{{ __('Ticket')}}</b>
                    <i class="bi bi-arrow-right-circle"></i>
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
            </div>

            <div class="card-body">
                <div class="row bg-secondary p-2">
                    <div class="d-flex gap-2">
                        <a href="{{route('useraction.index')}}" class="text-white ms-2">{{ __('New') }}</a>
                        <span class="text-white mx-4">|</span>
                        <a href="{{route('useraction.index')}}" class="text-white ms-2">{{ __('Open') }}</a>
                        <span class="text-white mx-4">|</span>
                        <a href="{{route('useraction.index')}}" class="text-white ms-2">{{ __('Pending') }}</a>
                        <span class="text-white mx-4">|</span>
                        <a href="{{route('useraction.index')}}" class="text-white ms-2">{{ __('Resolved') }}</a>
                        <span class="text-white mx-4">|</span>
                        <a href="{{route('useraction.index')}}" class="text-white ms-2">{{ __('Closed') }}</a>
                    </div>
                </div>

                <div class="p-4">
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($tickets) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                        <thead>
                            <tr class="text-bg-secondary">
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Ticket #') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Owner') }}</th>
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
                                        <td>{{ \Illuminate\Support\Str::limit($ticket->title, 50, '…') }}</td>
                                        <td>{{ $ticket->customer }}</td>
                                        <td>{!! $ticket->assignedOwner['name'] ?? ''!!}</td>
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