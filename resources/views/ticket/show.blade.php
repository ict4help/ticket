<x-app-layout>

    <x-slot:right>
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
            @include('containers.ticket_details')
            @include('containers.ticket_attachments')
            @include('containers.article_recent_activity')
        @elseif(auth()->user()->isUser())
            @include('containers.ticket_details')
            @include('containers.ticket_attachments')
            @include('containers.article_recent_activity')
        @endif                 
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        {{ __("Articles") }}
                        <a href="{{ route('ticket.show', $ticket->id) }}" class="text-warning"> - [{{ __('Ticket:') }} T# {{ $ticket->ticket_number }}]</a>
                    </div>
                    <div class="">
                        <div class="d-inline">
                            @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
                                @if($ticket->status == 'New' OR $ticket->status == 'Closed')
                                <a href="{{ route('ticket.lock', [$ticket->id]) }}" class="btn btn-sm btn-success border">Lock</a>
                                @elseif($ticket->status == 'Open' AND $ticket->owner == auth()->id())
                                <a href="{{ route('ticket.unlock', [$ticket->id]) }}" class="btn btn-sm btn-info">Unlock</a>
                                <a href="{{ route('ticket.unresolve', [$ticket->id]) }}" class="btn btn-sm btn-warning">Unresolve</a>
                                <a href="{{ route('ticket.close', [$ticket->id]) }}" class="btn btn-sm btn-success border">Close</a>
                                @elseif($ticket->status == 'Unresolved' AND $ticket->owner == auth()->id())
                                <a href="{{ route('ticket.close', [$ticket->id]) }}" class="btn btn-sm btn-success border">Close</a>
                                @else
                                @endif
                            @endif
                        </div>
                        <x-header-back />
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row justify-content-center p-3">
                        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($articles) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                            <thead>
                                <tr class="text-bg-secondary">
                                    <th class="text-center"><input type="checkbox" id="select-all"></th>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Action') }}</th>
                                    <th>{{ __('Ticket #') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Subject') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Direction') }}</th>
                                    <th>{{ __('Owner') }}</th>
                                    <th>{{ __('Created By') }}</th>
                                    <th>{{ __('Updated By') }}</th>
                                    <th>{{__('Options') }}</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @if (count($articles) > 0)
                                    @foreach($articles as $article)
                                        <tr>
                                            <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $article->id }}"></td>
                                            <td>{{ $article->id }}</td>
                                            @if(!in_array($article->direction, ['Outgoing', 'Internal']) && !in_array($article->ticket->status, ['Closed', 'Junk']) && !$article->trashed() && !$article->ticket->trashed() && $article->created_by != Auth::id() && $article->ticket->owner == Auth::id())
                                            <td>
                                                <a href="{{ route('articles.reply', $article->id) }}" class="btn btn-sm btn-dark text-white">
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
                                            <td>{{ $article->ticket_number }}</td>
                                            <td>{{ $article->status }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($article->a_subject, 50) }}</td>
                                            <td>{{ $article->ticket->customer }}</td>
                                            <td>{{ $article->direction }}</td>                                            
                                            <td>{!! $article->ticket->assignedOwner['name'] ?? ''!!}</td>
                                            <td>{!! $article->createdBy['name'] ?? ''!!}</td>
                                            <td>{!! $article->updatedBy['name'] ?? ''!!}</td>
                                            <td class="text-center">
                                                @if($article->created_by == auth()->id())
                                                <x-table.actions :model="$article" route="article" />
                                                @else
                                                <x-table.group.show :model="$article" route="article" />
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

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('article.massDestroy') }}";
        </script>
    @endpush

</x-app-layout>