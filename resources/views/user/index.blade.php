<x-app-layout>
    
    <x-slot:right>  
        @include('containers.user_online')
    </x-slot:right>

    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        <div class="row justify-content-center py-2 p-2">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header">
                        <div class="text-left fs-4"><b>{{ __('Users')}}</b>
                            <i class="bi bi-arrow-right-circle"></i>
                            <div class="float-end">
                                <a href="{{ route('user.create') }}" class="btn btn-sm btn-dark text-white">
                                    <span class="badge">
                                        <i class="bi bi-arrow-right-square"></i>
                                    </span>
                                    <b>{{ __('Create') }} {{ __('User') }}</b>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row bg-secondary p-2">
                            <div class="d-flex gap-2">
                                <a href="{{route('user.index')}}" class="text-white ms-2">{{ __('Active') }}</a>
                                <span class="text-white mx-4">|</span>
                                <a href="{{route('user.index')}}" class="text-white ms-2">{{ __('Inactive') }}</a>
                            </div>
                        </div>

                        <div class="p-4">
                            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($users) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                                <thead>
                                    <tr class="text-bg-secondary">
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Role') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Updated By') }}</th>
                                        <th>{{__('Options') }}</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if (count($users) > 0)
                                        @foreach($users as $user)
                                            <tr>
                                                <td>{{ $user->id }}</td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->status }}</td>
                                                <td>{{ $user->role }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{!! $user->createdBy['name'] ?? ''!!}</td>
                                                <td>{!! $user->updatedBy['name'] ?? ''!!}</td>
                                                <td class="text-center">
                                                    <x-table.actions :model="$user" route="user" />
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
    @else
    @endif

</x-app-layout>