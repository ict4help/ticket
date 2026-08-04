<x-app-layout>

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @elseif(auth()->user()->isUser())
            @include('containers.company_recent_activity')
        @endif        
    </x-slot:right>

    <div class="container-fluid">

        {{-- Filters --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                {{ __('Company Filter') }}
                <div>
                    <x-header-back />
                </div>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('filter.filterCompanyMain') }}" id="companyFilterForm">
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
                            <label class="form-label">{{ __('Name') }}</label>
                            <input type="text" name="name" value="{{ request('name') }}" class="form-control">
                        </div>

                        <div class="col-md-2">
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

                        <div class="col-md-2">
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

                        <div class="col-md-2">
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

                        <input type="text" hidden name="model" value="{{ ('company') }}">

                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary me-2">
                                <i class="fas fa-search"></i>
                                {{ __('Filter') }}
                            </button>

                            <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#saveFilterModal" data-model="company" data-form="companyFilterForm">
                                <i class="bi bi-bookmark-plus"></i> {{ __('Save the Filter') }}
                            </button>

                            <a href="{{ route('filter.filterCompanyMain') }}"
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
                <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($companyFilters) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                    <thead>
                        <tr class="text-bg-secondary">
                            <th class="text-center"><input type="checkbox" id="select-all"></th>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Created By') }}</th>
                            <th>{{ __('Updated By') }}</th>
                            <th>{{ __('Deleted At') }}</th>
                            <th>{{__('Options') }}</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        @if (count($companyFilters) > 0)
                            @foreach($companyFilters as $company)
                                <tr
                                    data-id="{{ $company->id }}" 
                                    data-name="{{ $company->name }}">
                                    <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $company->id }}"></td>
                                    <td>{{ $company->id }}</td>
                                    <td>{{ $company->name }}</td>
                                    <td>{{ $company->createdBy?->name }}</td>
                                    <td>{{ $company->updatedBy?->name }}</td>
                                    <td>{{ $company->deleted_at }}</td>
                                    <td class="text-center">
                                        <x-table.actions :model="$company" route="company" modal/>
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
    @include('company.show')

    @push('scripts')
        @include('partials.javascript_filter_modal')
    @endpush

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('company.massDestroy') }}";
        </script>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Show
                const showModal = document.getElementById('companyShowModal');

                if (showModal) {
                    showModal.addEventListener('show.bs.modal', function (event) {
                        const row = event.relatedTarget.closest('tr');
                        document.getElementById('companyShowName').value = row.dataset.name;
                    });
                }
            });
        </script>
    @endpush

</x-app-layout>