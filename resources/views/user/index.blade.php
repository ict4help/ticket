<x-app-layout>
    
    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        @include('containers.users')
    @else
    @endif

    <x-slot:right>  
        @include('containers.user_online')
    </x-slot:right>

</x-app-layout>