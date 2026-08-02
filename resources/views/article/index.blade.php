<x-app-layout>

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
            @include('containers.article_recent_activity')
        @elseif(auth()->user()->isUser())
            @include('containers.article_recent_activity')
        @endif        
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">        
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white">
                    @if(auth()->user()->isAdmin())
                        {{ __("Articles") }} - As you logged as Admin we show only 100 records just for debugger
                    @else
                        {{ __("My Articles") }}
                    @endif
                </div>
                <div class="card-body">
                    <div class="row justify-content-center p-3">
                        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($articles) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                            <thead>
                                <tr class="text-bg-secondary">
                                    <th class="text-center"><input type="checkbox" id="select-all"></th>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Ticket #') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Subject') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Direction') }}</th>
                                    <th>{{ __('Owner') }}</th>
                                    <th>{{ __('Created By') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                    <th>{{ __('Deleted At') }}</th>
                                    <th>{{__('Options') }}</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @if (count($articles) > 0)
                                    @foreach($articles as $article)
                                        <tr>
                                            <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $article->id }}"></td>
                                            <td>{{ $article->id }}</td>
                                            <td><a href="{{ route('ticket.show', $article->ticket_id) }}">{{ $article->ticket_number }}</a></td>
                                            <td>{{ $article->status }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($article->a_subject, 50) }}</td>
                                            <td>{{ $article->a_from }}</td>                                            
                                            <td>{{ $article->direction }}</td>
                                            <td>{{ $article->ticket?->assignedOwner?->name }}</td>                                        
                                            <td>{!! $article->createdBy['name'] ?? ''!!}</td>
                                            <td>{{ $article->created_at }}</td>
                                            <td>{{ $article->deleted_at }}</td>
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