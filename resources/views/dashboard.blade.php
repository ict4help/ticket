<x-app-layout>

    <!-- <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div> -->

    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        @include('containers.ticket_chart_agent')        
    @else
        @include('containers.ticket_chart_user') 
    @endif    

    <x-slot:right>
        @include('containers.user_online')
    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        @include('containers.user_status_count')
        @include('containers.ticket_status_agent_count')
        @include('containers.ticket_recent_activity')
    @else
        @include('containers.ticket_status_user_count')
    @endif
    </x-slot:right>



</x-app-layout>

@if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
    @include('containers.dashboard_chart_agent')
@else
    @include('containers.dashboard_chart_user')
@endif 