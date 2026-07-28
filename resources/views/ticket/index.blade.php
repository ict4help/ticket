<x-app-layout>

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @endif
        @include('containers.ticket_recent_activity')
    </x-slot:right>
    
    @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
        @include('containers.ticket_new')
        @include('containers.ticket_open_mine')
    @elseif(Auth::user()->role == 'User')
        @include('containers.ticket_mine')
    @else
    @endif

</x-app-layout>