<x-app-layout>
    
    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
            @include('containers.company_recent_activity')
        @endif
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <div class="text-left"><b>{{ __('Company')}}</b>
                        <i class="bi bi-arrow-right-circle"></i>
                    </div>
                    <div>
                        <a class="btn btn-sm btn-dark text-white" data-bs-toggle="modal" data-bs-target="#companyCreateModal">
                            <span class="badge">
                                <i class="bi bi-arrow-right-square"></i>
                            </span>
                            <b>{{ __('Create') }}</b>
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="p-4">
                        <div class="row justify-content-center p-3">
                            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($companies) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                                <thead>
                                    <tr class="text-bg-secondary">
                                        <th class="text-center"><input type="checkbox" id="select-all"></th>
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Updated By') }}</th>
                                        <th>{{__('Options') }}</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if (count($companies) > 0)
                                        @foreach($companies as $company)
                                            <tr
                                                data-id="{{ $company->id }}" 
                                                data-name="{{ $company->name }}"
                                                data-update="{{ route('company.update', $company) }}"
                                                >
                                                <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $company->id }}"></td>
                                                <td>{{ $company->id }}</td>
                                                <td>{{ $company->name }}</td>
                                                <td>{!! $company->createdBy['name'] ?? ''!!}</td>
                                                <td>{!! $company->updatedBy['name'] ?? ''!!}</td>
                                                <td class="text-center">
                                                    <x-table.actions :model="$company" route="company" modal />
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
    </div>
    @include('company.create')
    @include('company.edit')
    @include('company.show')

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('company.massDestroy') }}";
        </script>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Edit
                const editModal = document.getElementById('companyEditModal');

                if (editModal) {
                    editModal.addEventListener('show.bs.modal', function (event) {
                        const row = event.relatedTarget.closest('tr');
                        document.getElementById('companyEditName').value = row.dataset.name;
                        document.getElementById('companyEditForm').action = row.dataset.update;
                    });
                }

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

