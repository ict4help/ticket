<x-app-layout>

    <x-slot:right>  
        @include('containers.user_online')
        @include('containers.ticket_recent_activity')
    </x-slot:right>
    
    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        @include('containers.ticket_new')
        @include('containers.ticket_open_mine')
        @include('containers.article_draft_mine')
    @elseif(Auth::user()->role == 'User')
        @include('containers.ticket_mine')
    @else
    @endif

</x-app-layout>