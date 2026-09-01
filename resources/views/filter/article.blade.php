<x-app-layout>

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @elseif(auth()->user()->isUser())
            @include('containers.article_recent_activity')
        @endif        
    </x-slot:right>

    <div class="container-fluid">

        {{-- Filters --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                {{ __('Article Filter') }}
                <div>
                    <x-header-back />
                </div>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('filter.filterArticleMain') }}" id="articleFilterForm">
                    <div class="row g-3">

                        <div class="col-md-2">
                            <label class="form-label">{{ __('Date From') }}</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('Date To') }}</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                        </div>

                        <div class="col-md-1">
                            <label class="form-label">{{ __('Article ID') }}</label>
                            <input type="text" name="id" value="{{ request('id') }}" class="form-control">
                        </div>

                        <div class="col-md-1">
                            <label class="form-label">{{ __('Ticket No. #') }}</label>
                            <input type="text" name="ticket_number" value="{{ request('ticket_number') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('From') }}</label>
                            <input type="text" name="a_from" value="{{ request('a_from') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('To') }}</label>
                            <input type="text" name="a_to" value="{{ request('a_to') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('CC') }}</label>
                            <input type="text" name="a_cc" value="{{ request('a_cc') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('BCC') }}</label>
                            <input type="text" name="a_bcc" value="{{ request('a_bcc') }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('Subject') }}</label>
                            <input type="text" name="a_subject" value="{{ request('a_subject') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Body') }}</label>
                            <input type="text" name="a_body" value="{{ request('a_body') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Direction') }}</label>
                            <select name="direction" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                @foreach(['Incoming', 'Outgoing', 'Internal'] as $direction)
                                    <option value="{{ $direction }}"
                                        @selected(request('direction') == $direction)>
                                        {{ $direction }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Mail Date') }}</label>
                            <input type="date" name="mail_date" value="{{ request('mail_date') }}" class="form-control">
                        </div>                        

                        <div class="col-md-3">
                            <label class="form-label">{{ __('Status') }}</label>
                            <select name="status" class="form-select">
                                <option value="">{{ __('All') }}</option>
                                @foreach(['Received', 'Draft', 'Send'] as $status)
                                    <option value="{{ $status }}"
                                        @selected(request('status') == $status)>
                                        {{ $status }}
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

                        <input type="text" hidden name="model" value="{{ ('article') }}">

                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary me-2">
                                <i class="fas fa-search"></i>
                                {{ __('Filter') }}
                            </button>

                            <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#saveFilterModal" data-model="article" data-form="articleFilterForm">
                                <i class="bi bi-bookmark-plus"></i> {{ __('Save the Filter') }}
                            </button>

                            <a href="{{ route('filter.filterArticleMain') }}"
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
                <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($articleFilters) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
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
                        @if (count($articleFilters) > 0)
                            @foreach($articleFilters as $article)
                                <tr>
                                    <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $article->id }}"></td>
                                    <td>{{ $article->id }}</td>
                                    <td><a href="{{ route('ticket.show', $article->ticket_id) }}">{{ $article->ticket_number }}</a></td>
                                    <td>{{ $article->status }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($article->a_subject, 50) }}</td>
                                    <td>{{ $article->a_from }}</td>                                    
                                    <td>{{ $article->direction }}</td>                                    
                                    <td>{{ $article->ticket?->assignedOwner?->name }}</td> 
                                    <td>{{ $article->createdBy?->name }}</td>                                   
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

    @push('scripts')
        @include('partials.javascript_filter_modal')
    @endpush

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('article.massDestroy') }}";
        </script>
    @endpush

</x-app-layout>