<x-app-layout>
    
    <x-slot:right>  
        @include('containers.user_online')
    </x-slot:right>

    <div class="row justify-content-center py-2 p-2">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <div class="text-left"><b>{{ __('Company | Create')}}</b>
                        <i class="bi bi-arrow-right-circle"></i>
                    </div>
                    <div>
                        <a href="{{ route('company.create') }}" class="btn btn-sm btn-dark text-white">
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
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{__('Options') }}</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if (count($companies) > 0)
                                        @foreach($companies as $company)
                                            <tr>
                                                <td>{{ $company->id }}</td>
                                                <td>{{ $company->name }}</td>
                                                <td>{!! $company->createdBy['name'] ?? ''!!}</td>
                                                <td class="text-center">
                                                    <x-table.actions :model="$company" route="company" />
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

</x-app-layout>