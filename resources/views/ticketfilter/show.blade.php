<x-app-layout>

    <x-slot:right>
        @include('containers.ticket_details')
        @include('containers.note_recent_activity')
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    {{ __("Ticket:") }} T# {{ $ticket->ticket_number }}
                    <x-header-back />
	            </div>
                <div class="card-body">
                    <div class="row justify-content-center p-3">
                        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($tickets) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                            <thead>
                                <tr class="text-bg-secondary">
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('T#') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Title') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Owner') }}</th>
                                    <th>{{ __('Created By') }}</th>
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
                                            <td>{{ $ticket->title }}</td>
                                            <td>{{ $ticket->customer }}</td>
                                            <td>{!! $ticket->assignedOwner['name'] ?? ''!!}</td>
                                            <td>{!! $ticket->createdBy['name'] ?? ''!!}</td>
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

</x-app-layout>