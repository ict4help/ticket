<x-app-layout>

    <x-slot:right>  
        @if(auth()->user()->isAdmin() || auth()->user()->isAgent()) 
            @include('containers.user_online')
            @include('containers.ticket_recent_activity')
        @elseif(auth()->user()->isUser())
            @include('containers.ticket_recent_activity')
        @endif
    </x-slot:right>
    
    @if(auth()->user()->isAdmin() || auth()->user()->isAgent())
        @include('containers.ticket_new')
        @include('containers.ticket_agent')
    @elseif(Auth::user()->role == 'User')
        @include('containers.ticket_user')
    @else
    @endif

    @push('scripts')
        <script>
            window.route_mass_crud_entries_destroy = "{{ route('ticket.massDestroy') }}";
        </script>
    @endpush

</x-app-layout>