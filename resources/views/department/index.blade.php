<x-app-layout>
    
    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
            @include('containers.department_recent_activity')
        @endif
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <div class="text-left"><b>{{ __('Department')}}</b>
                        <i class="bi bi-arrow-right-circle"></i>
                    </div>
                    <div>
                        <a class="btn btn-sm btn-dark text-white" data-bs-toggle="modal" data-bs-target="#departmentCreateModal">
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
                            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($departments) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                                <thead>
                                    <tr class="text-bg-secondary">
                                        <th class="text-center"><input type="checkbox" id="select-all"></th>
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Updated By') }}</th>
                                        <th>{{__('Options') }}</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if (count($departments) > 0)
                                        @foreach($departments as $department)
                                            <tr
                                                data-id="{{ $department->id }}" 
                                                data-name="{{ $department->name }}"
                                                data-email="{{ $department->email }}"
                                                data-update="{{ route('department.update', $department) }}"
                                                >
                                                <td class="text-center"><input type="checkbox" class="row-checkbox" value="{{ $department->id }}"></td>
                                                <td>{{ $department->id }}</td>
                                                <td>{{ $department->name }}</td>
                                                <td>{{ $department->email }}</td>
                                                <td>{!! $department->createdBy['name'] ?? ''!!}</td>
                                                <td>{!! $department->updatedBy['name'] ?? ''!!}</td>
                                                <td class="text-center">
                                                    <x-table.actions :model="$department" route="department" modal />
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
    @include('department.create')
    @include('department.edit')
    @include('department.show')

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('department.massDestroy') }}";
        </script>
    @endpush

    @push('scripts')
        <script>
            ['departmentCreateEmail'].forEach(function(id) {
                document.getElementById(id).addEventListener('keypress', function(e) {
                    if (e.key === ' ') {
                        e.preventDefault();
                    }
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Edit
                const editModal = document.getElementById('departmentEditModal');

                if (editModal) {
                    editModal.addEventListener('show.bs.modal', function (event) {
                        const row = event.relatedTarget.closest('tr');
                        document.getElementById('departmentEditName').value = row.dataset.name;
                        document.getElementById('departmentEditEmail').value = row.dataset.email;
                        document.getElementById('departmentEditForm').action = row.dataset.update;
                    });
                }

                // Show
                const showModal = document.getElementById('departmentShowModal');

                if (showModal) {
                    showModal.addEventListener('show.bs.modal', function (event) {
                        const row = event.relatedTarget.closest('tr');
                        document.getElementById('departmentShowName').value = row.dataset.name;
                        document.getElementById('departmentShowEmail').value = row.dataset.email;
                    });
                }
            });
        </script>
    @endpush

</x-app-layout>

