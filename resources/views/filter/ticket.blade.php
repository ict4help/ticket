<x-app-layout>

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @elseif(auth()->user()->isUser())
            @include('containers.ticket_recent_activity')
        @endif
    </x-slot:right>

    <div class="container-fluid">

        {{-- Filters --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                {{ __('Ticket Filter') }}
                <div>
                    <x-header-back />
                </div>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('filter.filterTicketMain') }}" id="ticketFilterForm">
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
                            <label class="form-label">{{ __('Ticket Number') }}</label>
                            <input type="text" name="ticket_number" value="{{ request('ticket_number') }}" class="form-control">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('Department') }}</label>
                            <select name="department_id" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}"
                                        @selected(request('department_id') == $department->id)>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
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
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        @selected(request('owner') == $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Status') }}</label>
                            <select name="status" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                @foreach(['New','Open','Unresolved','Closed','Junk'] as $status)
                                    <option value="{{ $status }}"
                                        @selected(request('status') == $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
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

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Created By') }}</label>
                            <select name="created_by" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        @selected(request('created_by') == $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Updated By') }}</label>
                            <select name="updated_by" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        @selected(request('updated_by') == $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Deleted') }}</label>

                            <select name="deleted" class="form-select">
                                <option value="active" @selected(request('deleted', 'active') == 'active')>
                                    {{ __('Active') }}
                                </option>

                                <option value="with" @selected(request('deleted') == 'with')>
                                    {{ __('Active + Deleted') }}
                                </option>

                                <option value="only" @selected(request('deleted') == 'only')>
                                    {{ __('Only Deleted') }}
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary me-2">
                                <i class="fas fa-search"></i>
                                {{ __('Filter') }}
                            </button>

                            <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#saveFilterModal" data-model="ticket" data-form="ticketFilterForm">
                                <i class="bi bi-bookmark-plus"></i> {{ __('Save the Filter') }}
                            </button>

                            <a href="{{ route('filter.filterTicketMain') }}"
                               class="btn btn-secondary">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>@include('filter.filter_modal')
            </div>
        </div>

        {{-- Results --}}
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                {{ __('Filter Results') }} ({{ __('by default we show only the latest 50 records') }})
                <div>
                    <x-header-back />
                </div>
            </div>

            <div class="card-body">
                <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($ticketFilters) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                    <thead>
                        <tr>
                            <th class="text-center"><input type="checkbox" id="select-all"></th>
                            <th>{{ __('Ticket #') }}</th>
                            <th>{{ __('Department') }}</th>
                            <th>{{ __('Title') }}</th>                            
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Owner') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Priority') }}</th>
                            <th>{{ __('Articles') }}</th>
                            <th>{{ __('Created By') }}</th>
                            <th>{{ __('Created At') }}</th>
                            <th>{{ __('Deleted At') }}</th>
                            <th>{{__('Options') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (count($ticketFilters) > 0)
                            @foreach($ticketFilters as $ticket)
                                <tr>
                                    <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $ticket->id }}"></td>
                                    <td><a href="{{ route('ticket.show', $ticket->id) }}">{{ $ticket->ticket_number }}</a></td>
                                    <td>{{ $ticket->department?->name }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($ticket->title, 50) }}</td>
                                    <td>{{ $ticket->customer }}</td>
                                    <td>{{ $ticket->assignedOwner?->name }}</td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $ticket->status }}
                                        </span>
                                    </td>
                                    <td>{{ $ticket->priority }}</td>
                                    <td>{{ $ticket->articles_count }}</td>
                                    <td>{{ $ticket->createdBy?->name }}</td>
                                    <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                                    <td>{{ $ticket->deleted_at }}</td>
                                    <td class="text-center">
                                        @if($ticket->created_by == auth()->id())
                                        <x-table.actions :model="$ticket" route="ticket" />
                                        @else
                                        <x-table.group.show :model="$ticket" route="ticket" />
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

    @push('scripts')
        @include('partials.javascript_filter_modal')
    @endpush

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('ticket.massDestroy') }}";
        </script>
    @endpush

</x-app-layout>