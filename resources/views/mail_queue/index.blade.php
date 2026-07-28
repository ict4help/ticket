<x-app-layout>

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @endif
    </x-slot:right>
    
    @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
        <div class="row justify-content-center py-2 p-2">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                        {{ __("Mail Queue") }}
                        <div>
                            <x-header-back />
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-center p-3">
                            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($mailQueues) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                                <thead>
                                    <tr class="text-bg-secondary">
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Ticket #') }}</th>
                                        <th>{{ __('Article ID') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Attempts') }}</th>
                                        <th>{{ __('Available At') }}</th>
                                        <th>{{ __('Sent At') }}</th>
                                        <th>{{ __('Error') }}</th>
                                        <th>{{ __('Customer') }}</th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{__('Options') }}</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if (count($mailQueues) > 0)
                                        @foreach($mailQueues as $mailqueue)
                                            <tr>
                                                <td>{{ $mailqueue->id }}</td>
                                                <td><a href="{{ route('ticket.show', [$mailqueue->article->ticket_id]) }}">{{ $mailqueue->article->ticket_number }}</a></td>
                                                <td>
                                                    <a href="{{ route('article.show', [$mailqueue->article_id]) }}"> {{ $mailqueue->article_id }}</a>
                                                </td>
                                                <td>{{ $mailqueue->status }}</td>
                                                <td>{{ $mailqueue->attempts }}</td>
                                                <td>{{ $mailqueue->available_at }}</td>
                                                <td>{{ $mailqueue->sent_at }}</td>
                                                <td>{{ $mailqueue->error }}</td>
                                                <td>{!! $mailqueue->article->ticket->customer ?? ''!!}</td>
                                                <td>{!! $mailqueue->createdBy['name'] ?? ''!!}</td>
                                                <td class="text-center">
                                                    <form method="POST" action="{{ route('mailqueue.sendArticle', [$mailqueue->article]) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-info">
                                                            Send
                                                        </button>
                                                    </form>
                                                    <x-table.group.delete :model="$mailqueue" route="mailqueue" />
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
    @else
    @endif

</x-app-layout>