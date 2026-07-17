<x-app-layout>

    <x-slot:right>  
        <!-- @include('containers.user_online') -->
        @include('containers.ticket_details')
        @include('containers.note_recent_activity')
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    {{ __("Ticket:") }} T# {{ $ticket->ticket_number }} | {{ __("Articles") }}
                    <div>
                        @if($ticket->status == 'New' OR $ticket->status == 'Closed')
                        <a href="{{ route('ticket.lock', [$ticket->id]) }}" class="btn btn-sm btn-success border">Lock Ticket</a>
                        @elseif($ticket->status == 'Open' AND $ticket->owner == auth()->id())
                        <a href="{{ route('ticket.unlock', [$ticket->id]) }}" class="btn btn-sm btn-warning border">Unlock Ticket</a>
                        <a href="{{ route('ticket.close', [$ticket->id]) }}" class="btn btn-sm btn-danger border">Close Ticket</a>
                        @else
                        @endif
                        <x-header-back />
                    </div>
	            </div>
                <div class="card-body">
                    <div class="row justify-content-center p-3">
                        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($ticketArticles) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                            <thead>
                                <tr class="text-bg-secondary">
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Action') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Direction') }}</th>
                                    <th>{{ __('Subject') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Owner') }}</th>                                    
                                    <th>{{ __('Created By') }}</th>
                                    <th>{{ __('Updated By') }}</th>
                                    <th>{{__('Options') }}</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @if (count($ticketArticles) > 0)
                                    @foreach($ticketArticles as $ticketArticle)
                                        <tr>
                                            <td>{{ $ticketArticle->id }}</td>
                                            @if($ticketArticle->direction === 'Incoming' && $ticketArticle->ticket->owner === Auth::id())
                                            <td>
                                                <a href="{{ route('articles.reply', $ticketArticle->id) }}" class="btn btn-sm btn-dark text-white">
                                                    <span class="badge">
                                                        <i class="bi bi-arrow-right-square"></i>
                                                    </span>
                                                    <b>{{ __('Reply') }}</b>
                                                </a>
                                            </td>
                                            @else
                                            <td>
                                                <b>{{ __('N/A') }}</b>
                                            </td>
                                            @endif
                                            <td>{{ $ticketArticle->status }}</td>
                                            <td>{{ $ticketArticle->direction }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($ticketArticle->a_subject, 50) }}</td>
                                            <td>{{ $ticketArticle->a_from }}</td>
                                            <td>{!! $ticketArticle->ticket->assignedOwner['name'] ?? ''!!}</td>
                                            <td>{!! $ticketArticle->createdBy['name'] ?? ''!!}</td>
                                            <td>{!! $ticketArticle->updatedBy['name'] ?? ''!!}</td>
                                            <td class="text-center">
                                                <x-table.actions :model="$ticketArticle" route="article" />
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

</x-app-layout>