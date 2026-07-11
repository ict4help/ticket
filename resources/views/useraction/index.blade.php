<x-app-layout>

    <x-slot:right>  
        @include('containers.user_online')
    </x-slot:right>

    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        <div class="row justify-content-center py-2 p-2">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        {{ __("User Action") }}
                        <i class="bi bi-arrow-right-circle"></i>
                        <a href="{{ route('useraction.DeleteAll') }}" class="btn btn-sm btn-danger ms-2" onclick="return confirm('{{__('Delete Confirm')}}');">{{__('Delete All')}}</a>
                    </div><hr>

                    <div class="card-body">
                        <div class="row justify-content-center p-3">
                            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($useractions) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                                <thead>
                                    <tr>
                                        <!-- <th style="text-align:center;"><input type="checkbox" id="select-all" /></th> -->
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('User') }}</th>
                                        <th>{{ __('Action') }}</th>
                                        <th>{{ __('App Table') }}</th>
                                        <th>{{ __('Table Rec ID') }}</th>
                                        <th>{{ __('Record IP') }}</th>
                                        <th>{{ __('Created_at') }}</th>
                                        <th>{{ __('Options') }}</th>
                                    </tr>
                                </thead>
                                    
                                <tbody>
                                    @if (count($useractions) > 0)
                                        @foreach ($useractions as $useraction)
                                            <tr data-entry-id="{{ $useraction->id }}">
                                                <td>{{ $useraction->id }}</td>
                                                <td>{!! $useraction->user['name'] ?? ''!!}</td>
                                                <td>{{ $useraction->action }}</td>
                                                <td>{{ $useraction->app_table }}</td>
                                                <td>{{ $useraction->app_record_id }}</td>
                                                <td>{{ $useraction->ip }}</td>
                                                <td>{{ $useraction->created_at }}</td>
                                                <td>
                                                    <div class="input-group">
                                                        <form method="POST" action="{{ route('useraction.destroy',[$useraction->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete Confirm')}}');">
                                                        @csrf
                                                        @method ('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('Delete')}}"><i class="bi bi-trash3-fill"></i></button>
                                                        </form>
                                                    </div>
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