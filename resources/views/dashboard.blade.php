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
    
    @push('styles')
        @include('partials.stylesheet_dashboard_header')
    @endpush

    {{-- Sidedar --}}
    <x-slot:right>
        @if(auth()->user()->isAdmin()) 
            @include('containers.user_online')
            @include('containers.user_status_count')
            @include('containers.ticket_status_admin_count')
            @include('containers.ticket_recent_activity')
        @elseif(auth()->user()->isAgent())
            @include('containers.user_online')
            @include('containers.ticket_status_agent_count')
            @include('containers.ticket_recent_activity')
        @elseif(auth()->user()->isUser())
            @include('containers.ticket_status_user_count')
            @include('containers.ticket_recent_activity')
        @else
        @endif
    </x-slot:right>

    {{-- Main --}}
    @if(auth()->user()->isAdmin())
        @include('containers.dashboard_header')
        @include('containers.ticket_chart_admin')        
    @elseif(auth()->user()->isAgent())
        @include('containers.dashboard_header')
        @include('containers.ticket_chart_agent') 
    @elseif(auth()->user()->isUser())
        @include('containers.ticket_chart_user') 
    @endif    

    {{-- Javascript --}}
    @if(auth()->user()->isAdmin())
        @include('containers.dashboard_chart_admin')
    @elseif(auth()->user()->isAgent())
        @include('containers.dashboard_chart_agent')
    @elseif(auth()->user()->isUser())
        @include('containers.dashboard_chart_user')
    @else
@endif 

</x-app-layout>