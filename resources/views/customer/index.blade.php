<x-app-layout>
    
    <x-slot:right>
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
            @include('containers.customer_recent_activity')
        @elseif(auth()->user()->isUser())
            @include('containers.customer_recent_activity')
        @endif        
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <div class="text-left"><b>{{ __('Customer')}}</b>
                        <i class="bi bi-arrow-right-circle"></i>
                    </div>
                    <div>
                        <a class="btn btn-sm btn-dark text-white" data-bs-toggle="modal" data-bs-target="#customerCreateModal">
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
                            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($customers) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                                <thead>
                                    <tr class="text-bg-secondary">
                                        <th class="text-center"><input type="checkbox" id="select-all"></th>
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Company') }}</th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Updated By') }}</th>
                                        <th>{{__('Options') }}</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if (count($customers) > 0)
                                        @foreach($customers as $customer)
                                            <tr
                                                data-id="{{ $customer->id }}" 
                                                data-name="{{ $customer->name }}"
                                                data-email="{{ $customer->email }}"
                                                data-company="{{ $customer->company_id }}"
                                                data-update="{{ route('customer.update', $customer) }}"
                                                >
                                                <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $customer->id }}"></td>
                                                <td>{{ $customer->id }}</td>
                                                <td>{{ $customer->name }}</td>
                                                <td>{{ $customer->email }}</td>
                                                <td>{!! $customer->company['name'] ?? ''!!}</td>                                                
                                                <td>{!! $customer->createdBy['name'] ?? ''!!}</td>
                                                <td>{!! $customer->updatedBy['name'] ?? ''!!}</td>
                                                <td class="text-center">
                                                    <x-table.actions :model="$customer" route="customer" modal />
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
    @include('customer.create')
    @include('customer.edit')
    @include('customer.show')

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('customer.massDestroy') }}";
        </script>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Edit
                const editModal = document.getElementById('customerEditModal');

                if (editModal) {
                    editModal.addEventListener('show.bs.modal', function (event) {
                        const row = event.relatedTarget.closest('tr');
                        document.getElementById('customerEditName').value = row.dataset.name;
                        document.getElementById('customerEditEmail').value = row.dataset.email;
                        document.getElementById('customerEditCompany').value = row.dataset.company;
                        document.getElementById('customerEditForm').action = row.dataset.update;

                    });
                }

                // Show
                const showModal = document.getElementById('customerShowModal');

                if (showModal) {
                    showModal.addEventListener('show.bs.modal', function (event) {
                        const row = event.relatedTarget.closest('tr');
                        document.getElementById('customerShowName').value = row.dataset.name;
                        document.getElementById('customerShowEmail').value = row.dataset.email;
                        document.getElementById('customerShowCompany').value = row.dataset.company;

                    });
                }

            });
        </script>
    @endpush
</x-app-layout>

