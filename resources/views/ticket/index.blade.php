<x-app-layout>
    
    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        @include('containers.ticket_new')
        @include('containers.ticket_open_mine')
        @include('containers.article_draft_mine')
    @elseif(Auth::user()->role == 'User')
        @include('containers.ticket_mine')
    @else
    @endif

    <x-slot:right>  
        @include('containers.user_online')
    </x-slot:right>

</x-app-layout>