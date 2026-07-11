<x-app-layout> 

    <x-slot:right>  
        @include('containers.user_online')
    </x-slot:right>

    @include('containers.ticket_by_status')

</x-app-layout>