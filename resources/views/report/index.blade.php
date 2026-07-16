<x-app-layout>

    <x-slot:right>  
        @include('containers.user_online')
    </x-slot:right>

    <div class="container-fluid">

        {{-- Filters --}}
        <div class="card shadow-sm mb-3">

            <div class="card-header bg-secondary text-white">
                <i class="fas fa-filter"></i> {{ __('Ticket Report') }}
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('report.index') }}">
                    <div class="row g-3">

                        <div class="col-md-2">
                            <label class="form-label">{{ __('Date From') }}</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('Date To') }}</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('Ticket') }}</label>
                            <input type="text" name="ticket_number" value="{{ request('ticket_number') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Title') }}</label>
                            <input type="text" name="title" value="{{ request('title') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Customer') }}</label>
                            <input type="text" name="customer" value="{{ request('customer') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Owner') }}</label>
                            <select name="owner" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}"
                                        @selected(request('owner') == $owner->id)>
                                        {{ $owner->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('Status') }}</label>
                            <select name="status" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                @foreach(['New','Open','Pending','Resolved','Closed','Junk'] as $status)
                                    <option value="{{ $status }}"
                                        @selected(request('status') == $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('Priority') }}</label>
                            <select name="priority" class="form-select">
                                <option value="">All</option>
                                @foreach(['Low','Normal','High','Critical'] as $priority)
                                    <option value="{{ $priority }}"
                                        @selected(request('priority') == $priority)>
                                        {{ $priority }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-5 d-flex align-items-end">
                            <button class="btn btn-primary me-2">
                                <i class="fas fa-search"></i>
                                {{ __('Search') }}
                            </button>

                            <a href="{{ route('report.index') }}"
                               class="btn btn-secondary">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Results --}}
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white">
                {{ __('Report Results') }}
            </div>

            <div class="card-body">
                <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($reports) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                    <thead>
                        <tr>
                            <th>{{ __('Ticket') }}</th>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Owner') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Priority') }}</th>
                            <th>{{ __('Articles') }}</th>
                            <th>{{ __('Created') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($reports as $ticket)
                            <tr>
                                <td>{{ $ticket->ticket_number }}</td>
                                <td>{{ Str::limit($ticket->title,60) }}</td>
                                <td>{{ $ticket->customer }}</td>
                                <td>{{ $ticket->assignedOwner?->name }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $ticket->status }}
                                    </span>
                                </td>
                                <td>{{ $ticket->priority }}</td>
                                <td>{{ $ticket->articles->count() }}</td>
                                <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-app-layout>