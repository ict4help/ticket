<x-app-layout>
    
    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
    @include('containers.mail_queue')
        @include('containers.tickets')
        @include('containers.ticket_new')        
        @include('containers.ticket_open')
        @include('containers.ticket_open_mine')
    @elseif(Auth::user()->role == 'User')
        @include('containers.ticket_mine')
    @else
    @endif

    <x-slot:right>  
        @include('containers.user_online')
    </x-slot:right>

</x-app-layout>