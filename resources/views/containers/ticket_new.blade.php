<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <div class="text-left fs-4"><b>{{ __('Ticket New')}}</b>
                    <i class="bi bi-arrow-right-circle"></i>
                    <div class="float-end">
                        <div class="d-flex gap-2 align-items-center">
                            <form method="POST" action="{{ route('emails.fetch') }}" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    Mail Fetch
                                </button>
                            </form>

                            <form method="POST" action="{{ route('emails.send') }}" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-info">
                                    Mail Queue Resend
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
                    <div class="row justify-content-center p-3">
                        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($newTickets) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                            <thead>
                                <tr class="text-bg-secondary">
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Ticket Number') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Title') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Owner') }}</th>
                                    <th>{{__('Options') }}</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @if (count($newTickets) > 0)
                                    @foreach($newTickets as $ticket)
                                        <tr>
                                            <td>{{ $ticket->id }}</td>
                                            <td>{{ $ticket->ticket_number }}</td>
                                            <td>{{ $ticket->status }}</td>
                                            <td>{{ $ticket->title }}</td>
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
</div>