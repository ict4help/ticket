<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                {{ __("My Draft Articles") }}
            </div>
            <div class="card-body">
                <div class="row justify-content-center p-3">
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($myDraftArticles) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                        <thead>
                            <tr class="text-bg-secondary">
                                <th class="text-center"><input type="checkbox" id="select-all"></th>
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Ticket #') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Subject') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Owner') }}</th>
                                <th>{{ __('Created By') }}</th>
                                <th>{{ __('Deleted At') }}</th>
                                <th>{{__('Options') }}</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @if (count($myDraftArticles) > 0)
                                @foreach($myDraftArticles as $article)
                                    <tr>
                                        <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $article->id }}"></td>
                                        <td>{{ $article->id }}</td>
                                        <td><a href="{{ route('ticket.show', $article->ticket_id) }}">{{ $article->ticket_number }}</a></td><
                                        <td>{{ $article->status }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($article->a_subject, 50, '…') }}</td>
                                        <td>{{ $article->a_to }}</td>
                                        <td>{!! $article->ticket->assignedOwner['name'] ?? ''!!}</td>
                                        <td>{!! $article->createdBy['name'] ?? ''!!}</td>
                                        <td>{{ $article->deleted_at }}</td>
                                        <td class="text-center">
                                            <x-table.actions :model="$article" route="article" />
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