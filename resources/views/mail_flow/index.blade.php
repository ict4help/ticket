<x-app-layout>

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @endif
    </x-slot:right>
    
    @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
        <div class="row justify-content-center py-2 p-2">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                        {{ __("Mail Flow") }}
                        <div>
                            <x-header-back />
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-center p-3">
                            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($mailFlows) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                                <thead>
                                    <tr class="text-bg-secondary">
                                        <th>{{ __('ID') }}</th>
                                        <th>{{ __('Article ID') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Sent At') }}</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @if (count($mailFlows) > 0)
                                        @foreach($mailFlows as $mailFlow)
                                            <tr>
                                                <td>{{ $mailFlow->id }}</td>
                                                <td>
                                                    <a href="{{ route('article.show', [$mailFlow->article_id]) }}"> {{ $mailFlow->article_id }}</a>
                                                </td>
                                                <td>{{ $mailFlow->status }}</td>
                                                <td>{{ $mailFlow->created_at }}</td>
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