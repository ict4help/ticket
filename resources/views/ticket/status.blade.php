<x-app-layout> 

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
        @endif
    </x-slot:right>

    @include('containers.ticket_by_status')

</x-app-layout>