<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                {{ __("Mail Queue") }}
            </div>
            <div class="card-body">
                <div class="row justify-content-center p-3">
                    <table id="exampleMailQueue" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($mailQueues) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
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
                            @if (count($mailQueues) > 0)
                                @foreach($mailQueues as $mailQueue)
                                    <tr>
                                        <td>{{ $mailQueue->id }}</td>
                                        <td>{{ $mailQueue->ticket_number }}</td>
                                        <td>{{ $mailQueue->status }}</td>
                                        <td>{{ $mailQueue->title }}</td>
                                        <td>{{ $mailQueue->customer }}</td>
                                        <td>{!! $mailQueue->user['name'] ?? ''!!}</td>
                                        <td class="text-center">
                                            <x-table.actions :model="$mailQueue" route="mailQueue" />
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